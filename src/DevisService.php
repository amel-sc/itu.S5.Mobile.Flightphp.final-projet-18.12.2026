<?php
declare(strict_types=1);

namespace Bungalows;
use Bungalows\Dates;
use Bungalows\Base;

final class DevisService
{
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
    public function getRemise($datearrivee, $datedepart, $sousTotal)
    {
        $remise = 0;

        // récupérer le nombre de jour
        $nbJours = Dates::ecartJours($datearrivee, $datedepart);

        if ($nbJours >= 14) {
            $remise = 15;
        } else if ($nbJours >= 7) {
            $remise = 10;
        }

        return $remise;
    }
}
