<?php
declare(strict_types=1);

namespace Bungalows;

final class Saison
{
    public static function coefficient(string $date): int
    {
        $moisJour = substr($date, 5, 5);

        // Haute saison : 15 juillet au 15 septembre
        if ($moisJour >= '07-15' && $moisJour <= '09-15') {
            return 150;
        }

        // Haute saison : 15 décembre au 5 janvier
        if ($moisJour >= '12-15' || $moisJour <= '01-05') {
            return 150;
        }

        // Moyenne saison : 1er mai au 14 juillet
        if ($moisJour >= '05-01' && $moisJour <= '07-14') {
            return 120;
        }

        // Moyenne saison : 16 septembre au 30 novembre
        if ($moisJour >= '09-16' && $moisJour <= '11-30') {
            return 120;
        }

        // Basse saison : le reste
        return 100;
    }
}