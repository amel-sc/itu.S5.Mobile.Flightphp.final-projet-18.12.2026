# Journal de bord individuel

**Nom et prénom :** RAKOTONIAINA Miantra Vahatrasoa
**Numéro étudiant :** ETU3969
**Binôme avec :** CHARLES Amel Soanasy(ETU3938)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N°  | Date et heure           | Niveau | Tâche réalisée                       | Hash du commit | Jeu d'essai vérifié                             | Remarque                              |
| --- | ----------------------- | ------ | ------------------------------------ | -------------- | ----------------------------------------------- | ------------------------------------- |
| 0   | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3)            | `a1b2c3d`      | Vanille 2/5 : refus                             | Oubli de l'arrondi supérieur, corrigé |
| 1   | 11h54                   | 1      | Validation date(R1)                  | `a227ee9`      | depart < arrivee                                |                                       |
| 2   | 12h24                   | 1      | Validation capacite(R3)              | `6d66808`      | Ylang 2/1                                       |                                       |
| 3   | 12h48                   | 1      | Validation sejour                    | `40c9ee8`      | Vanille,10 février → 13 mars 2027 , 2 / 0       |                                       |
| 4   | 13h59                   | 2      | Calcul prix nuite en fonction saison | `c186e74`      | Vanille,8 février → 15 février 2027 , 1 / 0     |                                       |
| 5   | 14h31                   | 2      | Calcul majoration weekend            | `c6d4c55 `     | Vanille, 4 → 7 février 2027, inconnu	,3,612 000 |                                       |
| 6   | 14h52                   | 2      | valider duree minumum                | `44580c5`      | Vanille, 15 → 16 juillet 2027, inconnu,1/0      |                                       |
| 7   | 15h54                   | 3      | annulation reservation               | `5cd8e51`      | cliquer bouton annuler                          |                                       |
| 8   | 16h18                   | 3      | annulation haute saison              | ``             | annuler reservation durant haute saison         |                                       |






## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre                           | Suite donnée (hash) |
| ------ | --------- | -------------------------------------------------- | ------------------- |
| 1      | `a85e7c0` | double route post devis                            | `40c9ee8`           |
| 2      | `eaf5d6b` | n'utilise pas prixNuit pour le calcul de sousTotal | `44580c5`           |
| 3      |           |                                                    |                     |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash      |
| ------ | ------------- | --------- |
| 1      | `niveau-1`    | `b3ce4c7` |
| 2      | `niveau-2`    |           |
| 3      | `niveau-3`    |           |
