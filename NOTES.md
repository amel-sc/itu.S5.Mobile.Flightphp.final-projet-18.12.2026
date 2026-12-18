# Notes du binôme

**Binôme :** Miantra RAKOTONIAINA (A) et Amel Charles (B)
**Groupe / classe :** Groupe A , P18

## Répartition du travail

| Niveau | Personne A | Personne B |
| ------ | ---------- | ---------- |
| 1      | R1,R3,R4   | R2         |
| 2      | R5 a R7    | R8 a R12   |
| 3      | R13,R14    | R9,R15     |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

| Classe                 | Role                                                                 |
| ---------------------- | -------------------------------------------------------------------- |
| Base                   | Établit la connexion à la base de données SQLite.                    |
| Dates                  | Fournit les outils de manipulation et de calcul des dates.           |
| ValidationDates        | Vérifie le format des dates, la date d'arrivée et la date de départ. |
| ValidationCapacite     | Vérifie la capacité du bungalow et le nombre de personnes.           |
| ValidationSejour       | Vérifie les conditions générales du séjour.                          |
| ValidationDureeMinimum | Vérifie le nombre minimum de nuits selon la saison.                  |
| DisponibiliteService   | Vérifie si le bungalow est disponible pour les dates demandées.      |
| Saison                 | Détermine le coefficient tarifaire selon la saison.                  |
| DevisService           | Prépare les informations nécessaires au calcul du devis.             |
| TarificationService    | Calcule les prix, les remises, la taxe et l'acompte.                 |
| ReservationService     | Gère l'enregistrement et l'annulation des réservations.              |
| AnnulationService      | Calcule les pénalités, les remboursements et les restes dus.         |


## Cas limites repérés (au moins 5)

| N°  | Exigence | Cas limite | Décision prise | Comment vérifié |
| --- | -------- | ---------- | -------------- | --------------- |
| 1   |          |            |                |                 |

## Table de décision de l'annulation

| Jours avant l'arrivée                   | Hors haute saison | Haute saison |
| --------------------------------------- | ----------------- | ------------ |
| 14 ou plus (28 ou plus en haute saison) | 0%                | 0%           |
| 7 à 13 (14 à 27)                        | 30%               | 30%          |
| 2 à 6 (4 à 13)                          | 70%               | 70%          |
| 0 ou 1 (0 à 3), ou arrivée dépassée     | 100%              | 100%         |

Les seuils en jours de la colonne « haute saison » sont ceux écrits entre parenthèses dans la première colonne.


## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
