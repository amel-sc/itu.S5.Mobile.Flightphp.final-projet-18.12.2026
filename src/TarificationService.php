<?php
declare(strict_types=1);

namespace Bungalows;

final class TarificationService
{
    public static function prixNuit(int $prixBase, string $date): int
    {
        $coefficient = Saison::coefficient($date);

        $prix = $prixBase * $coefficient / 100;

        return (int) round($prix);
    }
}