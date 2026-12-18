<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Exception;
use Throwable;
use DateTimeImmutable;

final class ReservationService
{
    // fonction pour reserver
    public function reserver(
        PDO $db,
        array $demande,
        string $jour
    ): array {

        try {

            // 1. Commencer la transaction SQLite.
            $db->exec('BEGIN IMMEDIATE');

            // 2. Vérifier l'existence du bungalow.
            $stmt = $db->prepare("
                SELECT capacite, prix_base
                FROM bungalow
                WHERE id = :id
            ");

            $stmt->execute([
                ':id' => $demande['id_bungalow']
            ]);

            $bungalow = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$bungalow) {
                throw new \RuntimeException(
                    "Le bungalow sélectionné n'existe pas."
                );
            }

            // 3. Vérifier les dates.
            $erreurs = ValidationDates::valider(
                $demande['arrivee'],
                $demande['depart'],
                $jour
            );

            if (!empty($erreurs)) {
                throw new \RuntimeException(implode(' ', $erreurs));
            }

            // 4. Vérifier la capacité.
            $erreurs = ValidationCapacite::valider(
                $demande['adultes'],
                $demande['enfants'],
                (int) $bungalow['capacite']
            );

            if (!empty($erreurs)) {
                throw new \RuntimeException(implode(' ', $erreurs));
            }

            // 5. Vérifier les conditions du séjour.
            $erreurs = ValidationSejour::valider(
                $demande['arrivee'],
                $demande['depart'],
                $demande['adultes']
            );

            if (!empty($erreurs)) {
                throw new \RuntimeException(implode(' ', $erreurs));
            }

            // 6. Vérifier la durée minimale.
            $erreurs = ValidationDureeMinimum::valider(
                $demande['arrivee'],
                $demande['depart']
            );

            if (!empty($erreurs)) {
                throw new \RuntimeException(implode(' ', $erreurs));
            }

            // 7. Vérifier à nouveau la disponibilité.
            $disponibilite = new DisponibiliteService();

            if (!$disponibilite->estDisponible(
                $demande['id_bungalow'],
                $demande['arrivee'],
                $demande['depart']
            )) {
                throw new \RuntimeException(
                    "Le bungalow n'est plus disponible."
                );
            }

            // 8. Calculer le nombre de nuits.
            $nbNuits = Dates::ecartJours(
                $demande['arrivee'],
                $demande['depart']
            );

            // 9. Calculer les remises.
            $devis = new DevisService();

            $remiseNuit = $devis->getRemiseNuit(
                $demande['arrivee'],
                $demande['depart']
            );

            $remiseFidelite = $devis->getRemiseFidelite(
                $demande['email'],
                $demande['arrivee'],
                $demande['depart'],
                $jour
            );

            $remise = $devis->getRemisePlusHaute(
                $remiseNuit,
                $remiseFidelite
            );

            // 10. Calculer le sous-total avec les tarifs saisonniers.
            $sousTotal = 0;

            $dateNuit = new DateTimeImmutable($demande['arrivee']);
            $dateDepart = new DateTimeImmutable($demande['depart']);

            while ($dateNuit < $dateDepart) {

                $date = $dateNuit->format('Y-m-d');

                $prixNuit = TarificationService::prixNuit(
                    (int) $bungalow['prix_base'],
                    $date
                );

                $sousTotal += $prixNuit;

                $dateNuit = $dateNuit->modify('+1 day');
            }

            // 11. Calculer le net.
            $remiseAr = $devis->getRemiseAr(
                $remise,
                $sousTotal
            );

            $net = $sousTotal - $remiseAr;

            // 12. Calculer la taxe de séjour.
            $taxe = $devis->getTaxeSejour(
                $demande['adultes'],
                $nbNuits
            );

            // 13. Calculer l'acompte.
            $verse = $devis->getAcompte(
                $net,
                $demande['arrivee'],
                $jour
            );

            // 14. Enregistrer la réservation.
            $stmt = $db->prepare("
                INSERT INTO reservation (
                    id_bungalow,
                    nom_client,
                    email,
                    arrivee,
                    depart,
                    adultes,
                    enfants,
                    statut,
                    net,
                    taxe,
                    verse,
                    cree_le
                ) VALUES (
                    :id_bungalow,
                    :nom_client,
                    :email,
                    :arrivee,
                    :depart,
                    :adultes,
                    :enfants,
                    'CONFIRMEE',
                    :net,
                    :taxe,
                    :verse,
                    :cree_le
                )
            ");

            $stmt->execute([
                ':id_bungalow' => $demande['id_bungalow'],
                ':nom_client' => $demande['nom_client'],
                ':email' => $demande['email'],
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => $demande['adultes'],
                ':enfants' => $demande['enfants'],
                ':net' => $net,
                ':taxe' => $taxe,
                ':verse' => $verse,
                ':cree_le' => $jour
            ]);

            // 15. Valider la transaction.
            $db->exec('COMMIT');

            return [
                'type' => 'ok',
                'texte' => 'Réservation enregistrée avec succès.'
            ];

        } catch (Throwable $e) {

            // Annuler toutes les opérations en cas d'erreur.
            try {
                if ($db->inTransaction()) {
                    $db->rollBack();
                } else {
                    $db->exec('ROLLBACK');
                }
            } catch (Throwable $ignored) {
                // La transaction est peut-être déjà terminée.
            }

            return [
                'type' => 'erreur',
                'texte' => $e->getMessage()
            ];
        }
    }

    public function annuler(PDO $db, int $id, string $jour): array
    {
        try {
            // 1. Commencer une transaction
            $db->beginTransaction();

            // 2. Rechercher la réservation
            $requete = $db->prepare(
                "SELECT * FROM reservation WHERE id = :id"
            );

            $requete->execute(['id' => $id]);
            $reservation = $requete->fetch();

            // 3. Vérifier si la réservation existe
            if ($reservation === false) {
                throw new Exception("Réservation inconnue.");
            }

            // 4. Vérifier si elle est déjà annulée
            if ($reservation['statut'] === 'ANNULEE') {
                throw new Exception("Cette réservation est déjà annulée.");
            }

            // 5. Vérifier les dates
            if (Dates::lire($jour) === null) {
                throw new Exception("La date d'annulation est invalide.");
            }

            if ($jour >= $reservation['depart']) {
                throw new Exception("L'annulation doit avoir lieu avant la date de départ.");
            }

            // 6. Calculer la pénalité
            $penalite = AnnulationService::calculerPenalite(
                $reservation['arrivee'],
                $jour,
                (int) $reservation['net']
            );

            // 7. Calculer le remboursement et le reste dû
            $montants = AnnulationService::calculerMontants(
                (int) $reservation['verse'],
                $penalite
            );

            // 8. Enregistrer l'annulation
            $miseAJour = $db->prepare(
                "UPDATE reservation
                 SET statut = 'ANNULEE',
                     penalite = :penalite,
                     remboursement = :remboursement,
                     annulee_le = :jour
                 WHERE id = :id"
            );

            $miseAJour->execute([
                'penalite' => $penalite,
                'remboursement' => $montants['remboursement'],
                'jour' => $jour,
                'id' => $id
            ]);

            // 9. Valider la transaction
            $db->commit();

            return [
                'succes' => true,
                'penalite' => $penalite,
                'remboursement' => $montants['remboursement'],
                'reste_du' => $montants['reste_du']
            ];

        } catch (Exception $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            return [
                'succes' => false,
                'erreur' => $e->getMessage()
            ];
        }
    }
}