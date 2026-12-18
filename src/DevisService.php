<?php
declare(strict_types=1);

namespace Bungalows;
use Bungalows\Dates;
use Bungalows\Base;

final class DevisService
{
    // fonction pour calculer la remise de fidélite
    public function getRemiseFidelite(
        string $email,
        string $arrivee,
        string $depart,
        string $jour
    ): int {

        // Vérifier la haute saison
        if ($this->contientHauteSaison($arrivee, $depart)) {
            return 0;
        }

        // Compter les séjours terminés
        $nombreSejours = $this->getNombreSejoursTermines($email, $jour);

        if ($nombreSejours >= 5) {
            return 8;
        }

        if ($nombreSejours >= 2) {
            return 5;
        }

        return 0;
    }

    // fonction pour vérifier si un sejour contient une hautesaison
    public function contientHauteSaison(string $arrivee, string $depart): bool
    {
        $nuits = Dates::nuits($arrivee, $depart);

        foreach ($nuits as $nuit) {
            if (Saison::coefficient($nuit) === 150) {
                return true;
            }
        }

        return false;
    }

    // fonction pour calculer le nombre de sejours terminés par client
    public function getNombreSejoursTermines(string $email, string $date): int
    {
        $db = Base::ouvrir();

        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
            AND statut = 'CONFIRMEE'
            AND depart <= :jour
        ");

        $stmt->execute([
            ':email' => $email,
            ':jour' => $date
        ]);

        return (int) $stmt->fetchColumn();
    }

    // fonction pour calculer le sous total d'une reservation
    public function getSousTotal(
        string $datearrivee,
        string $datedepart,
        int $idBungalow
    ): int {

        // 1. Récupérer le prix de base du bungalow.
        $db = Base::ouvrir();

        $stmt = $db->prepare(
            "SELECT prix_base FROM bungalow WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $idBungalow
        ]);

        $prixBase = $stmt->fetchColumn();

        // 2. Initialiser le sous-total.
        $sousTotal = 0;

        // 3. Récupérer toutes les nuits du séjour.
        $listeNuits = Dates::nuits($datearrivee, $datedepart);

        // 4. Calculer le prix de chaque nuit.
        foreach ($listeNuits as $date) {

            $prixNuit = TarificationService::prixNuit(
                (int) $prixBase,
                $date
            );

            $sousTotal += $prixNuit;
        }

        // 5. Retourner le sous-total.
        return $sousTotal;
    }

    // fonction pour calculer le remise selon les nuits
    public function getRemiseNuit($datearrivee, $datedepart) {
        $remise = 0;

        // récupérer le nombre de nuit
        $nbJours = Dates::ecartJours($datearrivee, $datedepart);

        if ($nbJours >= 14) {
            $remise = 15;
        } else if ($nbJours >= 7) {
            $remise = 10;
        }

        return $remise;
    }
}
