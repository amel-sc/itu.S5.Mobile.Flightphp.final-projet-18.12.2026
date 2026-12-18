<?php
declare(strict_types=1);

namespace Bungalows;
use Bungalows\Dates;
use Bungalows\Base;

final class DisponibiliteService
{
    // function pour déterminer la disponibilité d'un bungalow
    public function estDisponible(
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $idReservationAIgnorer = null
    ): bool {
        $db = Base::ouvrir();

        // Convertir les dates
        $departDate = Dates::lire($depart);
        $arriveeDate = Dates::lire($arrivee);

        if ($departDate === null || $arriveeDate === null) {
            return false;
        }

        $departFormat = $departDate->format('Y-m-d');
        $arriveeFormat = $arriveeDate->format('Y-m-d');

        $query = "SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id_bungalow
            AND statut = 'CONFIRMEE'
            AND arrivee < :depart
            AND depart > :arrivee";

        $params = [
            ':id_bungalow' => $idBungalow,
            ':depart' => $departFormat,
            ':arrivee' => $arriveeFormat
        ];

        // Ignorer une réservation précise si nécessaire
        if ($idReservationAIgnorer !== null) {
            $query .= " AND id != :id_reservation";
            $params[':id_reservation'] = $idReservationAIgnorer;
        }

        $stmt = $db->prepare($query);
        $stmt->execute($params);

        // Récupérer directement le nombre de conflits
        $nombreConflits = (int) $stmt->fetchColumn();

        return $nombreConflits === 0;
    }
} 
