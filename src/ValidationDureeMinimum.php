<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDureeMinimum
{
    public static function valider(string $arrivee, string $depart): array
    {
        $erreurs = [];

        $dateNuit = new \DateTimeImmutable($arrivee);
        $dateDepart = new \DateTimeImmutable($depart);

        $nbNuits = Dates::ecartJours($arrivee, $depart);

        $minimum = 1;

        while ($dateNuit < $dateDepart) {

            $date = $dateNuit->format('Y-m-d');

            // Période spéciale : du 24 décembre au 1er janvier.
            $moisJour = $dateNuit->format('m-d');

            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                $minimum = 5;
                break;
            }

            // Haute saison : minimum de 3 nuits.
            if (Saison::coefficient($date) === 150) {
                $minimum = 3;
            }

            $dateNuit = $dateNuit->modify('+1 day');
        }

        if ($nbNuits < $minimum) {
            $erreurs[] = "La durée minimale du séjour est de $minimum nuit(s) pour cette période.";
        }

        return $erreurs;
    }
}