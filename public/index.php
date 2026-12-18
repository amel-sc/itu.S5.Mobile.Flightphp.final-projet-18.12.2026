<?php
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\ValidationDates;
use Bungalows\ValidationCapacite;
use Bungalows\ValidationSejour;
use Bungalows\DisponibiliteService;
use Bungalows\DevisService;
use Bungalows\Saison;
use Bungalows\TarificationService;
use Bungalows\ValidationDureeMinimum;
use Bungalows\ReservationService;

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

    $service = new ReservationService();
    $resultat = $service->annuler($db, (int) $id, $jour);

    if ($resultat['succes']) {
        $message = [
            'type' => 'ok',
            'texte' => 'Réservation annulée. Pénalité : '
                . $resultat['penalite'] . ' Ar. Remboursement : '
                . $resultat['remboursement'] . ' Ar. Reste dû : '
                . $resultat['reste_du'] . ' Ar.'
        ];
    } else {
        $message = [
            'type' => 'erreur',
            'texte' => $resultat['erreur']
        ];
    }

    page(['message' => $message]);
});

//   POST /devis          calcule et affiche le devis, ou les refus
Flight::route('POST /devis', function () {

    // 1. Récupérer les données du formulaire.
    $saisie = demande();

    // 2. Récupérer la date du jour.
    $jour = jourDuFormulaire();

    // 3. Initialiser les variables.
    $refus = [];
    $prixBase = 0;
    $detail = [];
    $total = 0;
    $bungalowExiste = false;

    // 4. Vérifier R1 : validité des dates.
    $erreursDates = ValidationDates::valider(
        $saisie['arrivee'],
        $saisie['depart'],
        $jour
    );

    $refus = array_merge($refus, $erreursDates);

    // 5. Vérifier R3 et R4 si les dates sont valides.
    if (count($erreursDates) === 0) {

        $db = Base::ouvrir();

        // Récupérer la capacité et le prix de base.
        $requete = $db->prepare(
            'SELECT capacite, prix_base
             FROM bungalow
             WHERE id = :id'
        );

        $requete->execute([
            'id' => $saisie['id_bungalow']
        ]);

        $bungalow = $requete->fetch();

        if ($bungalow === false) {

            $refus[] = 'Le bungalow sélectionné est inconnu.';

        } else {

            $bungalowExiste = true;
            $prixBase = (int) $bungalow['prix_base'];

            // R3 : vérifier la capacité.
            $erreursCapacite = ValidationCapacite::valider(
                $saisie['adultes'],
                $saisie['enfants'],
                (int) $bungalow['capacite']
            );

            $refus = array_merge($refus, $erreursCapacite);
        }

        // R4 : vérifier la durée et le nombre d'adultes.
        $erreursSejour = ValidationSejour::valider(
            $saisie['arrivee'],
            $saisie['depart'],
            $saisie['adultes']
        );

        $refus = array_merge($refus, $erreursSejour);

        // R7 : vérifier la durée minimale du séjour.
        $erreursDureeMinimum = ValidationDureeMinimum::valider(
            $saisie['arrivee'],
            $saisie['depart']
        );

        $refus = array_merge($refus, $erreursDureeMinimum);
    }

    // 6. Vérifier R2 : disponibilité.
    if (count($erreursDates) === 0 && $bungalowExiste) {

        $disponibilite = new DisponibiliteService();

        $estDisponible = $disponibilite->estDisponible(
            $saisie['id_bungalow'],
            $saisie['arrivee'],
            $saisie['depart']
        );

        if (!$estDisponible) {
            $refus[] = "Le bungalow n'est pas disponible pour cette période.";
        }
    }

    // 7. Calculer les prix des nuits avec R5.
    if (count($refus) > 0) {

        page([
            'saisie' => $saisie,
            'resultat' => [
                'erreurs' => $refus
            ]
        ]);

    } else {

        $devisService = new DevisService();
        
        // calculer la remise par le nombre de nuit
        $remiseNuit = $devisService->getRemiseNuit($saisie['arrivee'], $saisie['depart']);

        // caluler la remise sur la fidélité
        $remiseFidelite = $devisService->getRemiseFidelite($saisie['email'], $saisie['arrivee'], $saisie['depart'], $jour);

        // calculer le nombre de nuit
        $nbNuits = Dates::ecartJours(
            $saisie['arrivee'],
            $saisie['depart']
        );

        // calculer la remise final
        $remisePlusHaute = $devisService->getRemisePlusHaute($remiseNuit, $remiseFidelite);

        // calculer le taxe de sejour
        $taxeSejour = $devisService->getTaxeSejour(
            $saisie['adultes'],
            $nbNuits
        );

        // tarif de la nuité
        $dateNuit = new DateTimeImmutable($saisie['arrivee']);
        $dateDepart = new DateTimeImmutable($saisie['depart']);

        $sousTotal = 0;
        while ($dateNuit < $dateDepart) {

            $date = $dateNuit->format('Y-m-d');

            $prixNuit = TarificationService::prixNuit(
                $prixBase,
                $date
            );

            $detail[] = [
                $date,
                $prixNuit
            ];
            $sousTotal += $prixNuit;

            $dateNuit = $dateNuit->modify('+1 day');
        }

        // calculer la remise en ar
        $remiseAr = $devisService->getRemiseAr($remisePlusHaute, $sousTotal);

        // calculer le net
        $net = $sousTotal - $remiseAr;

        // calculer la total
        $total = $net + $taxeSejour;

        // calculer l'acompte
        $acompte = $devisService->getAcompte($net, $saisie['arrivee'], $jour);

        $resultat = [
            'lignes' => [
                ['Nombre de nuits', $nbNuits . ' nuit(s)'],
                ['Sous-total', $sousTotal],
                ['Remise (Nombre de nuit)', $remiseNuit . ' %'],
                ['Remise (Fidélité)', $remiseFidelite . ' %'],
                ['Remise (Plus haute)', $remisePlusHaute . ' %'],
                ['Remise (En ariary)', $remiseAr],
                ['Net', $net],
                ['Taxe de sejour', $taxeSejour],
                ['Total', $total],
                ['Acompte', $acompte]
            ],
            'detail' => $detail,
            'erreurs' => [],
            'reservable' => true
        ];

        page([
            'saisie' => $saisie,
            'message' => [
                'type' => 'ok',
                'texte' => 'Demande acceptable.'
            ],
            'resultat' => $resultat
        ]);
    }
});


Flight::start();
