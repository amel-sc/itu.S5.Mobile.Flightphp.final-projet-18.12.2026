<?php
declare(strict_types=1);

namespace Bungalows;

final class AnnulationService
{
    public static function calculerPenalite(
        string $arrivee,
        string $dateAnnulation,
        int $net
    ): int {

        // 1. Calculer le nombre de jours avant l'arrivée
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);

        // 2. Déterminer le pourcentage de pénalité
        if ($joursAvant >= 14) {
            $pourcentage = 0;
        } elseif ($joursAvant >= 7) {
            $pourcentage = 30;
        } elseif ($joursAvant >= 2) {
            $pourcentage = 70;
        } else {
            $pourcentage = 100;
        }

        // 3. Calculer la pénalité avec un arrondi à l'ariary
        return (int) floor(($net * $pourcentage / 100) + 0.5);
    }
    public static function calculerMontants(
        int $verse,
        int $penalite
    ): array {

        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
}