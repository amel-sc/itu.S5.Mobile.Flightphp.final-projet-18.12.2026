<?php
declare(strict_types=1);

namespace Bungalows;

final class TarificationService
{
    public static function prixNuit(int $prixBase, string $date): int
    {
        // R5 : coefficient de saison.
        $coefficientSaison = Saison::coefficient($date);

        // R6 : coefficient du week-end.
        $dateNuit = new \DateTimeImmutable($date);
        $jourSemaine = (int) $dateNuit->format('N');

        $coefficientWeekEnd = 100;

        if ($jourSemaine === 5 || $jourSemaine === 6) {
            $coefficientWeekEnd = 120;
        }

        // Combiner R5 et R6.
        $numerateur = $prixBase
            * $coefficientSaison
            * $coefficientWeekEnd;

        // Arrondi à l'ariary le plus proche.
        return intdiv($numerateur + 5000, 10000);
    }
}