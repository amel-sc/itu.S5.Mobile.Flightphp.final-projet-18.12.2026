<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationCapacite
{
    public static function valider(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {

        // Calculer le nombre de places occupées
        $placesOccupees = $adultes + (int) ceil($enfants / 2);

        // Vérifier si la capacité est dépassée
        if ($placesOccupees > $capacite) {
            return [
                "Capacité dépassée : $placesOccupees places nécessaires pour $capacite disponibles."
            ];
        }

        return [];
    }
}