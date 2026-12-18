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
        $joursAvant = Dates::ecartJours(
            $dateAnnulation,
            $arrivee
        );

        // 2. Déterminer si la date d'arrivée est en haute saison
        $hauteSaison = Saison::coefficient($arrivee) === 150;

        // 3. Déterminer le pourcentage de pénalité
        if ($hauteSaison) {

            // R14 : seuils doublés en haute saison
            if ($joursAvant >= 28) {
                $pourcentage = 0;
            } elseif ($joursAvant >= 14) {
                $pourcentage = 30;
            } elseif ($joursAvant >= 4) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }

        } else {

            // R13 : seuils normaux hors haute saison
            if ($joursAvant >= 14) {
                $pourcentage = 0;
            } elseif ($joursAvant >= 7) {
                $pourcentage = 30;
            } elseif ($joursAvant >= 2) {
                $pourcentage = 70;
            } else {
                $pourcentage = 100;
            }
        }

        // 4. Calculer la pénalité avec un arrondi à l'ariary
        return (int) floor(($net * $pourcentage / 100) + 0.5);
    }

    public static function calculerMontants(
        int $verse,
        int $penalite
    ): array {

        // Calculer le remboursement
        $remboursement = max(0, $verse - $penalite);

        // Calculer le reste dû
        $resteDu = max(0, $penalite - $verse);

        return [
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
}