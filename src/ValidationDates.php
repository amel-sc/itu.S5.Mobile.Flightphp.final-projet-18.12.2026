<?php
declare(strict_types=1);

namespace Bungalows;

final class ValidationDates
{
    public static function valider(
        string $arrivee,
        string $depart,
        string $jour
    ): array {

        // 1. Vérifier que les deux dates sont valides
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if ($dateArrivee === null || $dateDepart === null) {
            return ['Les dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        // 2. Vérifier la date du jour
        $dateJour = Dates::lire($jour);

        if ($dateJour === null) {
            return ['La date du jour est invalide.'];
        }

        $erreurs = [];

        // 3. Vérifier que l'arrivée n'est pas dans le passé
        if ($dateArrivee < $dateJour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé.";
        }

        // 4. Vérifier que le départ est après l'arrivée
        if ($dateDepart <= $dateArrivee) {
            $erreurs[] = "La date de départ doit être après la date d'arrivée.";
        }

        return $erreurs;
    }
}