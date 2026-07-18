# Matrice agents / phases

Légende : **R** réalise, **A** valide, **C** est consulté, **I** est informé. L’agent 00 est le seul **A** et l’est pour toutes les phases.

| Agent | P0 | P1 | P2 | P3 | P4 | P5 | P6 |
|---|---|---|---|---|---|---|---|
| 00 Orchestrateur technique | A | A | A | A | A | A | A |
| 01 Auditeur dépôt | R | C | C | C | C | R | C |
| 02 Architecte Symfony | R | C | C | C | C | C | C |
| 03 Docker/MySQL | R | C | C | C | C | C | I |
| 04 Sécurité | C | R | C | C | C | C | I |
| 05 Organisation | I | R | C | C | C | C | I |
| 06 Documents | I | I | R | C | C | C | I |
| 07 Tâches | I | C | R | C | C | C | I |
| 08 Workflow | C | C | C | R | C | C | I |
| 09 Validations | I | C | C | R | C | C | I |
| 10 Traçabilité/audit | C | C | C | R | C | C | C |
| 11 Notifications | I | I | C | C | R | C | I |
| 12 Interface Twig | R | C | C | C | R | C | C |
| 13 API V1 | R | C | C | C | R | C | I |
| 14 Tests/qualité | C | C | C | C | C | R | C |
| 15 Réviseur code | I | C | C | C | C | R | C |
| 16 Intégration | R | C | C | C | C | R | C |
| 17 Documentation | C | C | C | C | C | C | R |
| 18 Démonstration/défense | I | I | I | I | C | C | R |

## Consultation des agents historiques

| Besoin technique | Sources historiques consultées |
|---|---|
| Organisation et permissions | 01 Analyste métier, 02 Gouvernance, 11 Sécurité conceptuelle |
| Documents et tâches | 01 Analyste métier, 04 Ingénieur fonctionnel, 06 Données, 19 MVP |
| Workflow et validations | 03 Processus/Workflow, 14 UML/MERISE |
| Traçabilité | 06 Données, 11 Sécurité/audit |
| Interface | 07 UX administratif, 15 Validation terrain |
| Architecture et contraintes | 05 Architecte SI, 18 Risques/limites |
| Démonstration et défense | 12 Rapporteur, 13 Mémoire, 17 Défense orale |
