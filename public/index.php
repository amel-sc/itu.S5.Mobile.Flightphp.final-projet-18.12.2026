<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\DisponibiliteService;
use Bungalows\ValidationDates;
use Bungalows\ValidationCapacite;
use Bungalows\ValidationSejour;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn() => page());

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
// Flight::route('POST /devis', function () {

//     $demande = demande();

//     $disponibilite = new DisponibiliteService();

//     // Vérifier la disponibilité
//     $estDisponible = $disponibilite->estDisponible(
//         $demande['id_bungalow'],
//         $demande['arrivee'],
//         $demande['depart']
//     );

//     // Liste des refus
//     $refus = [];

//     // R1, R3 et R4 seront également vérifiées ici
//     // ...

//     if (!$estDisponible) {
//         $refus[] = "Le bungalow n'est pas disponible pour cette période.";
//     }

//     // Afficher le résultat
//     if (count($refus) > 0) {
//         page([
//             'saisie' => $demande,
//             'resultat' => ['erreurs' => $refus]
//         ]);
//     } else {
//         page([
//             'saisie' => $demande,
//             'message' => [
//                 'type' => 'ok',
//                 'texte' => 'Demande acceptable.'
//             ]
//         ]);
//     }
// });
//   POST /reserver       enregistre la réservation
Flight::route('POST /reserver', function () {

    $db = Base::ouvrir();

    $demande = demande();
    $jour = jourDuFormulaire();

    // $service = new ReservationService();

    // $message = $service->reserver($db, $demande, $jour);

    page([
        'saisie' => $demande,
        'message' => null
    ]);
});
//   POST /annuler/@id    annule une réservation
Flight::route('POST /annuler/@id', function ($id) {

    $db = Base::ouvrir();

    $jour = jourDuFormulaire();

    // $service = new ReservationService();

    // $message = $service->annuler($db, (int) $id, $jour);

    page([
        'message' => null
    ]);
});

Flight::route('POST /devis', function () {

    // 1. Récupérer les données du formulaire
    $saisie = demande();

    // 2. Récupérer la date du jour
    $jour = jourDuFormulaire();

    // 3. Vérifier la règle R1
    $erreurs = ValidationDates::valider(
        $saisie['arrivee'],
        $saisie['depart'],
        $jour
    );

    // 4. Vérifier R3 et R4 uniquement si les dates sont valides
    if (count($erreurs) === 0) {

        // Vérifier la règle R3
        $db = Base::ouvrir();

        $requete = $db->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $requete->execute([
            'id' => $saisie['id_bungalow']
        ]);

        $bungalow = $requete->fetch();

        if ($bungalow === false) {

            $erreurs[] = 'Le bungalow sélectionné est inconnu.';

        } else {

            // Vérification de la capacité
            $erreursCapacite = ValidationCapacite::valider(
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite']
            );

            $erreurs = array_merge($erreurs, $erreursCapacite);

            // Vérification de la règle R4
            $erreursSejour = ValidationSejour::valider(
                $saisie['arrivee'],
                $saisie['depart'],
                $saisie['adultes']
            );

            $erreurs = array_merge($erreurs, $erreursSejour);
        }
    }

    // 5. Préparer le résultat
    $resultat = [
        'erreurs' => $erreurs,
        'lignes' => [],
        'detail' => [],
        'reservable' => false
    ];

    if (count($erreurs) === 0) {
        $resultat['lignes'][] = [
            'Validation des dates, de la capacité et du séjour',
            'Validées'
        ];
    }

    // 6. Réafficher la page
    page([
        'saisie' => $saisie,
        'jour' => $jour,
        'resultat' => $resultat
    ]);
});
Flight::start();
