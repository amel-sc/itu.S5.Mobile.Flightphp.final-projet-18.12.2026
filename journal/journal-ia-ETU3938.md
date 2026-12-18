# Journal d'usage de l'IA individuel

**Nom et prénom :** CHARLES Amel Soanasy
**Numéro étudiant :** ETU3938
**Binôme avec :** RAKOTONIAINA Miantra Vahatrasoa (ETU3969)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h40 | Assistant ChatGPT | Comment fonctionne index.php | gardée | aucune | Lecture de la réponse et compréhension | `78f8450` |
| 2 | 11h20 | Assistant ChatGPT | Comment déterminer que deux date (debut et fin) se chevauche | gardée | aucune | Lecture et compréhension de la formule donnée par l'assistant | `85eae3f` |
| 3 | 13h40 | Assitant ChatGPT | créer une fonction pour calculer le sous total d'une reservation | modifiée | J'ai juste pris la fonction qui récupère le prix de base d'un bungalow et j'ai fait le reste | Vérifier que la requête est correct | `13d8c73` |
| 4 | 14h30 | Assistant ChatGPT | Créer une fonction pour récupérer la remise total d'un client | modifiée | la colonne pour récupérer l'email, de email_client à email | `8c471b1` | 
| 5 | 15h18 | Assistant ChatGPT | Vérifier si les fonctions pour récupérer la plus haute remise et pour calculer la remise la plus haute sont correcte | gardée | | `54cf0cc` | 
| 6 | 15h33 | Assistant ChatGPT | Demander la fonction pour récupérer le minimum entre deux nombre | gardée | | `8e0e5b8` | 
| 7 | 15h56 | Assistant ChatGPT | Comment faire l'arrondi au millier d'ariary supérieur | gardée | | `775d537` | 
| 9 | 16h23 | Assistant ChatGPT | Créer la fonction pour créer enregistrer une reservation dans la base | modifiée | Adaption des tables de la base à la requête dans la fonction reserver() | `eb99347` | 


## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
