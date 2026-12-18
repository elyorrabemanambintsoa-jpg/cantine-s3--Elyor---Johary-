# Journal de travail : ETU004816

> Copiez ce fichier dans `journal/` sous le nom `journal-ETU<numéro>.md` (avec votre numéro d'étudiant), puis remplissez-le au fil du travail.

- **Nom et prénom** : ANDRIANIRINA VALISOANIAVO JOHARY SAROBIDY
- **Numéro d'étudiant** : ETU004861
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/elyorrabemanambintsoa-jpg/cantine-s3--Elyor---Johary-.git
- **Binôme** : RABEMANANTSOA Mamy ELyor

## Journal des tâches

Une ligne par tâche (ou par correction importante).

| Date       | Tâche               | Hash du commit                                                                     | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
| ---------- | ------------------- | ---------------------------------------------------------------------------------- | ------------------------------- | ---------------------------------------- |
| 18/12/2026 | creation du journal | dd62d28 (origin/feature/johary) Preparation achevée<br>                            |                                 |                                          |
| 18/12/2026 | R1 fini             | 1e12013 (origin/feature/R1) R1 faite<br>                                           |                                 |                                          |
| 18/12/2026 | R4                  | 0fb5b27 (HEAD -> feature/fixed_all_merged, origin/feature/fixed_all_merged) R4<br> |                                 |                                          |
| 18/12/2026 | jeu de test         | 55f999f (HEAD -> feature/test, origin/feature/test) test de 1-12<br>               | N1-1->N1-12                     | johary                                   |

## Difficultés rencontrées

(Un problème, la cause trouvée, la solution.)
difficulté rencontré sur la vérification que  la demande ne dépasse pas 120 couverts par jour, sur une période de plusieurs jours.
boucle sur chaque jour de `date_debut` à `date_fin` (`$nbJours = diff()->days + 1`). Pour chaque jour, une requête préparée somme les couverts des réservations `statut = 'confirmee'` qui contiennent ce jour (`date_debut <= jour AND date_fin >= jour`). Si `déjà + demandés > 120`, on refuse avec « R4 : ... » et on fait `break`.
## Apprentissages

(Deux ou trois phrases : une notion maintenant comprise, une erreur à ne plus faire.)
la disponibilité (R4) se vérifie **jour par jour**, pas en une seule somme sur la période.
