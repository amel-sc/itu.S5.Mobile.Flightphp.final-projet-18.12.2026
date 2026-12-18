<?php
declare(strict_types=1);

namespace Bungalows;
use Bungalows\Dates;
use Bungalows\Base;

final class DevisService
{
    // function pour calculer le nombre de sejours terminés par client
    public function getNombreSejoursTermines(string $email, $date): int
    {
        $db = Base::ouvrir();

        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email_client)) = LOWER(TRIM(:email))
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
    public function getSousTotal($datearrivee, $datedepart, $idBungalow) {
        $sousTotal = 0;

        // récupérer le nombre de jour
        $nbJours = Dates::ecartJours($datearrivee, $datedepart);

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
    public function getRemise($datearrivee, $datedepart, $sousTotal) {
        $remise = 0;

        // récupérer le nombre de jour
        $nbJours = Dates::ecartJours($datearrivee, $datedepart);

        if ($nbJours >= 14) {
            $remise = 15;
        }

        else if ($nbJours >= 7) {
            $remise = 10;
        }

        return $remise;
    }
} 
