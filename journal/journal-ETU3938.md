# Journal de bord individuel

**Nom et prénom :** CHARLES Amel Soanasy
**Numéro étudiant :** ETU3938
**Binôme avec :** RAKOTONIAINA Miantra Vahatrasoa (ETU3969)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h20 | 1 | Contrôle de la disponibilité de bungalow (R2) | `a85e7c0` | Reservation dans Baobab :  Arrivée = 04/09/2026 et Départ = 12/09/2026 : refus. | |
| 2 | 18/12 14h04 | 2 | Récupérer la remise selon les nuits de réservation (R8) | `eaf5d6b` | 8 nuits affiche 10% de remise, 19 nuits affiche 15% de remise | |
| 3 | 18/12 14:55 | 2 | Fonction pour récupérer la remise sur la fidélité | `a88f750` | pour rakoto@exemple.mg il a une remise de fidélité de 5% car il a 3 reservation confirmee. et pour rasoa@exemple.mg aucune car il a qu'une reservation confirmee | |
| 4 | 18/12 15h18 | 2 | créer la fonction pour récupérer la remise la plus haute | `d9f1bea` | entre 15% de remise nuit et 8% de remise fidélite, c'est la remise nuit qui l'emporte | |
| 5 | 18/12 15h18 | 2 | créer la fonction pour récupérer la remise en ar | `11955dc` | avec un sous total de 3 000 000 Ar et une remise de 15 % on le prix de la remise en ar : 450 000 Ar | |
| 6 | 18/12 15h33 | 2 | Créer la fonction pour récupérer le taxe de la sejour | `8e0e5b8` | pour un sejour de 25 nuits et 2 adultes, on a un taxe de 28 000 Ar | |
| 7 | 18/12 15h56 | 2 | Créer la fonction pour récupérer l'acompte | `775d537` | Pour un net de 574 080 Ar on a un acompte de 173 000 Ar car en normalement ça donne 172 224 Ar mais arrondi | |
| 8 | 18/12 16h23 | 2 | Créer la fonction pour enregistrer une reservation | `eb99347` | Une reservation est bien enregistrer avec la validation des erreurs si il y en a | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
| ------ | --------- | ------------------------ | ------------------- |
| 1      |           |                          |                     |
| 2      |           |                          |                     |
| 3      |           |                          |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
| ------ | ------------- | ---- |
| 1      | `niveau-1`    |      |
| 2      | `niveau-2`    |   `14014bc`   |
| 3      | `niveau-3`    |   `c0adf39`   |
