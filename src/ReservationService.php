<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Exception;

final class ReservationService
{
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