<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationSejour
{
    public static function valider(
        string $arrivee,
        string $depart,
        int $adultes
    ): array {

        $erreurs = [];

        // 1. Vérifier qu'il y a au moins un adulte
        if ($adultes < 1) {
            $erreurs[] = "La réservation doit contenir au moins un adulte.";
        }

        // 2. Calculer la durée du séjour
        $nuits = Dates::ecartJours($arrivee, $depart);

        // 3. Vérifier que le séjour ne dépasse pas 30 nuits
        if ($nuits > 30) {
            $erreurs[] = "La durée du séjour ne peut pas dépasser 30 nuits.";
        }

        return $erreurs;
    }
}