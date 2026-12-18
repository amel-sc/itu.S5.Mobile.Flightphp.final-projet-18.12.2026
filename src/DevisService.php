<?php
declare(strict_types=1);

namespace Bungalows;
use Bungalows\Dates;
use Bungalows\Base;

final class DevisService
{
    // fonction pour calculer le sous total d'une reservation
    public function getSousTotal($datedebut, $datefin, $idBungalow) {
        $sousTotal = 0;

        // récupérer le nombre de jour
        $nbJours = Dates::ecartJours($datefin, $datedebut);

        // Récupérer le prix de base du bungalow
        $db = Base::ouvrir();

        $stmt = $db->prepare(
            "SELECT prix_base FROM bungalow WHERE id = :id"
        );

        $stmt->execute([
            ':id' => $idBungalow
        ]);

        $prixBase = $stmt->fetchColumn();

        $sousTotal = $prixBase * $nbJours;

        return (int) $sousTotal;
    }

    // fonction pour calculer le remise selon les nuits
    public function getRemise($datedebut, $datefin, $sousTotal) {
        $remise = 0;

        // récupérer le nombre de jour
        $nbJours = Dates::ecartJours($datefin, $datedebut);

        if ($nbJours >= 14) {
            $remise = $sousTotal * (1-15);
        }

        else if ($nbJours >= 7) {
            $remise = $sousTotal * (1-10);
        }

        return $remise;
    }
} 
