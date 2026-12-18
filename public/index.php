<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\ValidationDates;
use Bungalows\ValidationCapacite;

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
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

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

    // 4. Vérifier R3 uniquement si les dates sont valides
    if (count($erreurs) === 0) {

        // Ouvrir la base de données
        $db = Base::ouvrir();

        // Rechercher la capacité du bungalow
        $requete = $db->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $requete->execute([
            'id' => $saisie['id_bungalow']
        ]);

        $bungalow = $requete->fetch();

        // Vérifier que le bungalow existe
        if ($bungalow === false) {

            $erreurs[] = 'Le bungalow sélectionné est inconnu.';

        } else {

            // Vérifier la règle R3
            $erreursCapacite = ValidationCapacite::valider(
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite']
            );

            // Ajouter les erreurs de capacité
            $erreurs = array_merge($erreurs, $erreursCapacite);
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
            'Validation des dates et de la capacité',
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
