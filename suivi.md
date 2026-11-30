# Suivi du développement — Gestion-Stock

Date de préparation : 18 octobre 2026.
Source : [cdc.md](cdc.md), version 1.0 du 17 octobre 2026, et arbitrages utilisateur recueillis dans cette conversation.
État de cette livraison sur main : les 39 lots MVP sont terminés, après autorisation explicite de fusion des PR #86 à #89. Les corrections de revue et de sécurité sont reprises dans [le bilan de finalisation](docs/finalisation-mvp.md). Aucune ouverture de production n’est déclarée.
Les décisions ci-dessous précisent ou remplacent les options correspondantes du CDC ; le CDC original est conservé.

## Complément de déploiement après le MVP

| Lot | Besoin | Statut | Issue |
| --- | --- | --- | --- |
| OPS-04 | Stack Portainer Standalone sur Home Assistant OS, raccordée au module Cloudflared existant ; secrets persistants, initialisation et recette isolée | En cours | [#90](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/90) |
| SCAN-01 | Caméra arrière des smartphones pour les codes-barres et QR codes : codes multiples par article, quantité saisie manuellement, entrées/consommations et retours liés | En cours | [#92](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/92) |
| RET-02 | Retour par article et quantité, rattachement automatique aux consommations encore retournables et crédit du magasin de dépôt réel | En revue | [#94](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/94) |
| USR-02 | Magasin favori personnel appliqué au contexte général et aux opérations, sélection temporaire modifiable | En revue | [#95](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/95) |
| UI-02 | Thème orange et boutons Sortie / Retour identiques côte à côte | Validé localement, installation à confirmer | [#97](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/97) |
| SCAN-02 | Scanner interrompu : dialogue conservé, message et reprise manuelle ; validation Brave en attente | Correctif testé localement | [#98](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/98) |
| OPS-05 | Copie des sauvegardes chiffrées vers Google Drive ; conservation 90 jours et OAuth privé | Installé ; transfert et SHA-256 du téléchargement validés ; restauration complète depuis Drive à tester | [#101](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/101) |
| ADMIN-04 | Pastille personnelle des demandes de compte et propositions d’articles non lues | Installé et validé en production par l’exploitant le 31 octobre 2026 | [#106](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/106) |
| USR-04 | Suppression de comptes avec effacement de l’identité et historiques conservés | Installé et validé en production par l’exploitant le 31 octobre 2026 | [#108](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/108) |
| MAG-02 | Suppression des magasins vides, historique conservé et favoris retirés | Installé et validé en production par l’exploitant le 31 octobre 2026 | [#107](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/107) |
| UI-03 | Quatre actions de stock alignées sur ordinateur et smartphone | Installé et validé en production par l’exploitant le 31 octobre 2026 | [#109](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/109) |
| USR-03 | Demande de compte avec prénom, nom et mail ; approbation et choix personnel du mot de passe | Installé et validé en production par l’exploitant le 31 octobre 2026 | [#105](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/105) |
| CAT-02 | Suppression du catalogue par administrateurs et gestionnaires ; stocks et historique conservés | Installé et validé par l’exploitant le 29 octobre 2026 | [#102](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/102) |

Le mini-PC annoncé possède quatre cœurs et 8,1 Go de mémoire totale ; la charge domotique et la capacité disponible restent à vérifier sur le serveur. La préparation ne vaut pas ouverture en production. Voir [le guide Portainer](docs/installation-portainer.md), notamment les conditions de copie hors serveur et de planification de la conservation. Ce lot s’ajoute aux 39 lots MVP déjà terminés.

## Casages et export — 12 novembre 2026

| Lot | Besoin | Statut | Issue |
| --- | --- | --- | --- |
| CAS-01 | Casage manuel facultatif unique par article et magasin ; modification par administrateurs et gestionnaires autorisés, affichage à la sortie et au retour selon le magasin choisi | Installé et validé en production par l’exploitant le 12 novembre 2026 | [#111](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/111) |
| EXP-01 | Export Excel à la demande de l’état complet actuel d’un magasin, sans historique, avec casages et seuils | Installé et validé en production par l’exploitant le 12 novembre 2026 | [#112](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/112) |

Voir [le fonctionnement des casages et de l’export](docs/casages-export.md) et [la recette locale](docs/validation-casages-export.md). Migration vers 24 appliquée ; livraison `a9d72275fc83e79795fbabde6cdd1ee7818dcbe8` installée, stocks cohérents et essais de production confirmés.

## Suppression définitive et dimensions des actions — 13 novembre 2026

| Lot | Besoin | Statut | Issue |
| --- | --- | --- | --- |
| ART-04 | Suppression définitive d’un article réel ou de test, de ses stocks et historiques ; administrateurs et gestionnaires autorisés sur tous les magasins concernés | Développé et testé localement ; validation humaine en attente | [#114](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/114) |
| UI-04 | Casages et export dans la même grille et aux mêmes dimensions que les quatre autres actions de stock | Dimensions vérifiées localement ; validation humaine en attente | [#115](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/115) |

Voir [la suppression définitive des articles](docs/suppression-definitive-articles.md) et [la recette associée](docs/validation-suppression-definitive.md). Publication et installation en attente de validation locale.

## Décisions validées

| Sujet | Décision |
|---|---|
| Comptage des ruptures | Une rupture par article et magasin : un même article en rupture dans deux magasins compte deux fois. |
| Interface | Symfony / Twig / Stimulus ; interface française responsive. |
| Architecture | Application et dépendances intégralement sous Docker ; API REST /api/v1, PostgreSQL, worker et scheduler conteneurisés. Symfony 8.x proposé par le CDC ; versions PHP et dépendances compatibles à vérifier et épingler à l’implémentation. |
| Statut des catégories | Désactivation et réactivation appliquées à toute la branche, sous-catégories et articles compris. La réactivation inclut les articles déjà désactivés auparavant. |
| Catalogue global | Les gestionnaires proposent créations et modifications ; un administrateur valide avant publication. Les administrateurs administrent directement le catalogue. |
| Consommation pour autrui | Réservée aux administrateurs et gestionnaires autorisés sur le magasin ; tout technicien actif peut être bénéficiaire, même sans affectation à ce magasin. |
| Désactivation pendant inventaire | Refus tant que l’inventaire est en cours ou en attente de validation ; le terminer ou l’annuler d’abord. |
| Magasin désactivé | Stocks et historiques accessibles uniquement aux administrateurs ; aucune écriture de stock. |
| Consultation personnelle | Les utilisateurs consultent leur historique et leurs statistiques de consommation, y compris pour un magasin actif non affecté. Un magasin désactivé reste réservé aux administrateurs. Cette permission n’ouvre pas les stocks des magasins non affectés. |
| Référence métier | Référence d’intervention, chantier ou client facultative dès le MVP ; gestion structurée des interventions en V2. |
| Inventaire | Mouvements du magasin bloqués pendant comptage et validation, y compris entrées, sorties, ajustements, retours et transferts impliquant le magasin. Seuls administrateurs et gestionnaires autorisés saisissent et valident. |
| Affichage des stocks | Tous les articles apparaissent dans chaque magasin autorisé, avec zéro si aucun solde n’existe. Lecture sans création de données. |
| Quantités | Une seule unité : « unité » ; nombres entiers uniquement. Les décimales et autres unités ne sont pas nécessaires au MVP. |
| Correction de quantité | Saisir directement la quantité correcte et un motif ; l’application conserve l’origine, crée sa compensation et son remplacement liés dans une seule transaction. Aucun passage manuel par annulation/résaisie. |
| Dates | Date et heure serveur à la saisie, sans rétroactivité ; stockage UTC, affichage local, Europe/Paris par défaut. |
| Retours | Version initiale livrée : consommation choisie et retour au magasin d’origine. Évolution demandée le 23 octobre 2026 (RET-02) : article scanné, quantité saisie, rattachement automatique aux consommations encore retournables et crédit du magasin de dépôt choisi, même différent des magasins de sortie. Cumul limité aux unités encore retournables et traçabilité conservée. Décision confirmée : les techniciens peuvent retirer et déposer dans tout magasin actif, même sans affectation. Les autres périmètres de consultation restent conservés. |
| Magasin favori | Préférence personnelle appliquée au bandeau de toutes les pages autorisées et aux opérations. Une sélection manuelle dans le bandeau prend priorité pendant la navigation, sans modifier le favori ; « Tous mes magasins » reste possible. Un changement du favori réapplique la préférence (USR-02). |
| Seuils | Personnalisables par article et magasin. La dernière précision remplace l’idée initiale de valeurs par défaut : aucune valeur globale chiffrée n’a été validée. |
| Alertes immédiates | Courriels à toute heure lors des franchissements de seuil ; destinataires par défaut : gestionnaires du magasin et administrateurs. Liste personnalisable parmi ces personnes, par magasin et type (confirmation du 21 octobre 2026). |
| Rappels | Dès le MVP, récapitulatif quotidien par destinataire à 08 h Europe/Paris tant que des alertes persistent. |
| Hébergement | Un serveur unique sous Docker Compose ; SMTP existant disponible ; proxy HTTPS Caddy intégré retenu le 21 octobre 2026. Domaine et serveur à préciser. |
| Dimensionnement initial | 2 magasins, 5 utilisateurs simultanés, 20 références et environ 10 mouvements par jour. |
| Données nominatives | Conservation pendant un an depuis chaque consommation ou action, puis suppression du lien nominatif même si le compte reste actif ; autres modalités à formaliser avant production. |
| Sauvegardes | Quotidiennes, conservation 90 jours ; environ 24 h de données à risque depuis la dernière réussite. Destination hors serveur non choisie. |
| Reprise | Remise en service souhaitée sous un jour ouvré. Aucune perte souhaitée, mais risque résiduel accepté sur un serveur unique ; second hébergement synchrone refusé. Aucun RPO nul garanti. |

## Points ouverts sans blocage de la préparation

Ces sujets ne constituent pas des choix déjà validés. Ils seront précisés une question à la fois au moment nécessaire.

- Avant déploiement : nom de domaine, paramètres du proxy Caddy intégré, ressources du serveur, configuration SMTP sans partage de secrets dans Git, objectif de disponibilité.
- Avant production : choisir la destination de sauvegarde hors serveur, y protéger séparément la clé et tester la copie/restauration. Fréquence quotidienne et rétention 90 jours validées ; surveiller leur réussite pour tenir le risque accepté.
- Avant production : responsable de maintenance, supervision et restauration ; responsable de traitement des données.
- Avant activation de la conservation en production : valider finalités et durées avec le responsable de traitement, apprécier les possibilités de rapprochement externe, installer et surveiller le timer. Les règles des comptes, vues personnelles, retours et restaurations sont confirmées dans RGPD-01.
- Avant diffusion : licence du code.
- À préciser dans la conception : règles fines sur articles inactifs et changements de seuils. La configuration absente doit rester distincte d’un seuil zéro.

## Organisation et ordre de réalisation

| Phase | Livrable | Condition de sortie |
|---|---|---|
| 0 — Préparation | Présent suivi et issues, décisions et points ouverts | Découpage complet et traçable ; paramètres ouverts identifiés |
| 1 — Socle | Docker, schéma, API, interface, authentification, droits, magasins, catalogue et file SMTP | Connexion et administration opérationnelles ; propositions d’articles validables |
| 2 — Stock | Moteur transactionnel, entrées, sorties, corrections, transferts et retours | Stock non négatif, idempotence et concurrence testés |
| 3 — Inventaires et alertes | Gel, comptages, validation, seuils, alertes et rappels | Recette inventaire et mails ; SMTP indisponible sans blocage métier |
| 4 — Suivi | Historique, consommations personnelles, statistiques, tableau de bord et audit | Agrégats cohérents et permissions vérifiées |
| 5 — Production | Sauvegardes, sécurité, supervision, anonymisation, recette et documentation | Restauration réussie et paramètres d’exploitation arrêtés |
| 6 — V2 | Extensions séparées | Cadrage dédié après MVP |

Commencer par SOC-01, puis SOC-02/SOC-03/SOC-04 ; suivre ensuite les dépendances de chaque lot. MAIL-01 appartient au socle pour débloquer la réinitialisation de mot de passe. Les tests métier accompagnent chaque lot ; QA-01 consolide la recette finale.
Aucune estimation de durée ou affectation n’est inventée ; celles-ci seront définies avec l’équipe.

## Registre des fonctionnalités et des issues

Chaque ligne correspond à une fonctionnalité programmable et à une issue. Les exigences proches sont regroupées dans un même lot ; les identifiants du CDC restent indiqués pour vérifier la couverture.
Statuts autorisés : À faire, En cours, Bloqué (avec raison), En revue, Terminé, V2 différée.

| Lot | Phase | Fonctionnalité | Références CDC | Dépendances | Statut | Issue |
|---|---|---|---|---|---|---|
| SOC-01 | 1 | Environnement Docker reproductible | DOCK-01,02,03,04,05,06,07,08,12; §7 | — | Terminé | [#1](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1) |
| SOC-02 | 1 | Modèle de données et migrations | §4,8; DOCK-09 | SOC-01 | Terminé | [#2](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2) |
| SOC-03 | 1 | Contrats API REST et erreurs normalisées | §9 | SOC-01 | Terminé | [#3](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/3) |
| SOC-04 | 1 | Interface française responsive et navigation | §6 | SOC-01 | Terminé | [#4](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/4) |
| AUTH-01 | 1 | Connexion, sessions et profil | AUTH-01,02,03,07; §10.1 | SOC-02, SOC-03, SOC-04 | Terminé | [#5](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/5) |
| AUTH-02 | 1 | Administration des comptes et désactivation | AUTH-04,09 | AUTH-01 | Terminé | [#6](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/6) |
| AUTH-03 | 1 | Rôles, affectations et contrôle des accès | AUTH-05; MAG-03; §2,4 | AUTH-02 | Terminé | [#7](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7) |
| AUTH-04 | 1 | Réinitialisation sécurisée du mot de passe | AUTH-06; MAIL-02 | AUTH-01, MAIL-01 | Terminé | [#8](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/8) |
| MAG-01 | 1 | Création, modification et archivage des magasins | MAG-01,02,05 | AUTH-03 | Terminé | [#9](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/9) |
| ART-01 | 1 | Catalogue global, catégories et archivage | ART-01,02,03; §4 | MAG-01 | Terminé | [#10](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10) |
| ART-02 | 1 | Propositions d’articles et validation administrative | ART-01,02; décision utilisateur | ART-01 | Terminé | [#11](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/11) |
| ART-03 | 1 | Recherche et consultation du catalogue | ART-04 | ART-01, SOC-04 | Terminé | [#12](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/12) |
| STK-01 | 2 | Consultation des stocks et consolidation | STK-01; MAG-04 | ART-01, AUTH-03 | Terminé | [#13](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/13) |
| STK-02 | 2 | Moteur transactionnel, concurrence et idempotence | STK-06,07,10; §4 | SOC-02, AUTH-03 | Terminé | [#14](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14) |
| STK-03 | 2 | Entrées et réapprovisionnements | STK-02; parcours 5.3 | STK-02, STK-01 | Terminé | [#15](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/15) |
| STK-04 | 2 | Consommations et bénéficiaire tiers | STK-03; CON-01,02; CON-05 partiel | STK-02, STK-01 | Terminé | [#16](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16) |
| STK-05 | 2 | Ajustements et corrections par contre-mouvement | STK-04,09 | STK-02 | Terminé | [#17](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/17) |
| STK-06 | 2 | Transferts atomiques entre magasins | STK-05 | STK-02 | Terminé | [#18](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/18) |
| STK-07 | 2 | Retours liés à une consommation | Décision utilisateur; STAT-06 | STK-04 | Terminé | [#19](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/19) |
| STK-08 | 4 | Historique des mouvements filtrable | STK-08,09,10 | STK-03, STK-04, STK-05, STK-06, STK-07 | Terminé | [#20](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/20) |
| INV-01 | 3 | Campagnes d’inventaire et gel des mouvements | INV-01,07 | STK-02 | Terminé | [#21](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/21) |
| INV-02 | 3 | Saisie des comptages et calcul des écarts | INV-02,03 | INV-01 | Terminé | [#22](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/22) |
| INV-03 | 3 | Validation atomique et clôture d’inventaire | INV-04,05,06 | INV-02, STK-05 | Terminé | [#23](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/23) |
| ALT-01 | 3 | Seuils personnalisés par article et magasin | ART-05; ALT-01 | ART-01, AUTH-03 | Terminé | [#24](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/24) |
| ALT-02 | 3 | Cycle de vie des alertes et franchissements | ALT-01,03,04 | ALT-01, STK-02, MAIL-01 | Terminé | [#25](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/25) |
| ALT-03 | 3 | Écran des alertes et destinataires | ALT-02,05 | ALT-02 | Terminé | [#26](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/26) |
| MAIL-01 | 1 | SMTP, file durable et modèles de courriels | MAIL-01,02,04,05,06,08 | SOC-02 | Terminé | [#27](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27) |
| MAIL-02 | 3 | Messages d’information ciblés | MAIL-03 | MAIL-01, AUTH-03 | Terminé | [#28](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/28) |
| MAIL-03 | 3 | Récapitulatif quotidien des alertes à 08 h | ALT-06 partiel; MAIL-07 partiel; décision utilisateur | ALT-03, MAIL-01 | Terminé | [#29](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/29) |
| CON-01 | 4 | Historique personnel et suivi des consommations | CON-03,04; décision utilisateur | STK-04, STK-07, AUTH-03 | Terminé | [#30](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/30) |
| STAT-01 | 4 | Statistiques de consommation et filtres | STAT-01,02,03,04,06 | CON-01 | Terminé | [#31](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/31) |
| STAT-02 | 4 | Tableau de bord et indicateurs | STAT-05; §6 | STAT-01, ALT-03, STK-01 | Terminé | [#32](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/32) |
| ADM-01 | 4 | Journal d’audit métier | §2,10.1,10.4 | AUTH-03, STK-02 | Terminé | [#33](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/33) |
| OPS-01 | 5 | Sauvegardes, restauration et reprise | DOCK-10,11; §10.3 | SOC-01, SOC-02 | Terminé | [#34](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/34) |
| OPS-02 | 5 | Déploiement HTTPS, sécurité et mises à jour | DOCK-03,04,05,07,08,09,10; §10.1 | SOC-01, AUTH-03 | Terminé | [#35](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/35) |
| OPS-03 | 5 | Supervision et diagnostic | §10.4; DOCK-10 | SOC-01, MAIL-01 | Terminé | [#36](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/36) |
| RGPD-01 | 5 | Anonymisation des données nominatives après un an | §10.1; décision utilisateur | ADM-01, SOC-02 | Terminé | [#37](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/37) |
| QA-01 | 5 | Recette automatisée, concurrence et performances | REC-01 à REC-18; DOCK-12; §10.2,11 | INV-03, MAIL-03, STAT-02, OPS-01, OPS-02, RGPD-01 | Terminé | [#38](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/38) |
| DOC-01 | 5 | Documentation, démonstration et livraison | §12,16 | QA-01 | Terminé | [#39](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/39) |
| V2-01 | V2 | MFA et authentification SSO OIDC | AUTH-08 | AUTH-01 | V2 différée | [#40](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/40) |
| V2-02 | V2 | Emplacements internes des magasins | MAG-06 | MAG-01, STK-02 | V2 différée | [#41](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/41) |
| V2-03 | V2 | Images, codes-barres et références fournisseur | ART-06 | ART-01 | V2 différée | [#42](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/42) |
| V2-04 | V2 | Import et export CSV du catalogue | ART-07 | ART-01, ART-02 | V2 différée | [#43](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/43) |
| V2-05 | V2 | Réservations de stock | STK-11 | STK-02 | V2 différée | [#44](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/44) |
| V2-06 | V2 | Inventaire tournant et saisie par codes-barres | INV-08 | INV-03, V2-03 | V2 différée | [#45](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/45) |
| V2-07 | V2 | Accusés de réception et escalade des alertes | ALT-06 restant | ALT-03, MAIL-03 | V2 différée | [#46](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/46) |
| V2-08 | V2 | Gestion structurée des interventions et équipes | CON-05 restant | STK-04 | V2 différée | [#47](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/47) |
| V2-09 | V2 | Export CSV des consommations | CON-06 | CON-01 | V2 différée | [#48](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/48) |
| V2-10 | V2 | Exports statistiques et prévisions | STAT-07 | STAT-01 | V2 différée | [#49](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/49) |
| V2-11 | V2 | Abonnements et synthèses complémentaires | MAIL-07 restant | MAIL-03 | V2 différée | [#50](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/50) |

## Découpage détaillé pour la programmation

### SOC-01 — Environnement Docker reproductible

Issue : [#1](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1) · Terminé · Dépendances : aucune.

Sources : DOCK-01,02,03,04,05,06,07,08,12; §7.

- [x] Créer Dockerfile multi-étapes, Compose, .env.example et .dockerignore
- [x] Conteneuriser web, app, db, worker et scheduler ; réseaux privés, volumes, healthchecks et arrêt propre
- [x] Épingler des versions compatibles et vérifiées lors de l’implémentation ; secrets exclus de Git, privilèges minimaux

Critères d’acceptation : Un poste avec Docker seul démarre l’application et lance les tests ; base et workers non exposés publiquement.

Livraison : [PR #51](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/51), branche `codex/soc-01-docker`, liée à l’issue #1. Vérifications : [rapport SOC-01](docs/validation-soc01.md), 5 tests / 15 assertions, persistance après recréation, audit local des trois images sans vulnérabilité connue détectée. Démarrage : [README](README.md). HTTPS production et fonctionnalités métier restent dans leurs lots dédiés.

### SOC-02 — Modèle de données et migrations

Issue : [#2](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1).

Sources : §4,8; DOCK-09.

- [x] Modéliser les entités du CDC et les propositions d’articles, retours, rappels et événements durables
- [x] Définir clés étrangères, index, unicités et contraintes ; quantités entières en unité
- [x] Prévoir migrations explicites, diagramme et réconciliation des soldes

Critères d’acceptation : Une base vierge migre sans erreur ; références et couples article/magasin uniques ; aucune quantité fractionnaire.

Livraison : [PR #52](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/52), branche `codex/soc-02-data-model`, issue #2. [Modèle et diagramme](docs/modele-donnees.md), [migrations et retour arrière](docs/migrations.md), [rapport de validation](docs/validation-soc02.md). 17 tables métier, 18 tests / 92 assertions, réconciliation sans écart sur la base locale.

### SOC-03 — Contrats API REST et erreurs normalisées

Issue : [#3](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/3) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1).

Sources : §9.

- [x] Définir /api/v1 et un contrat OpenAPI incluant propositions et retours
- [x] Normaliser validation, pagination, filtres, tri, codes HTTP et erreurs
- [x] Prévoir sessions cookie, CSRF, limitation de débit et clés d’idempotence

Critères d’acceptation : Les contrats documentent entrées, droits et erreurs de toutes les ressources ; pagination bornée.

Livraison : [PR #53](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/53), branche `codex/soc-03-api-contracts`, issue #3. [Contrat OpenAPI](docs/openapi.json), [conventions et intégration](docs/api.md), [rapport de validation](docs/validation-soc03.md). 58 opérations décrites, dont 3 routes techniques disponibles et 55 opérations métier planifiées. 34 tests PHP / 528 assertions et 4 tests indépendants du contrat. Droits métier et idempotence persistante à raccorder dans les lots concernés.

### SOC-04 — Interface française responsive et navigation

Issue : [#4](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/4) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1).

Sources : §6.

- [x] Installer Twig et Stimulus ; préparer la navigation selon rôle et magasin sélectionné (contexte authentifié à raccorder dans AUTH-01/03)
- [x] Créer composants formulaires, erreurs, confirmations, tableaux et pagination
- [x] Prévoir navigation clavier, contrastes et affichage mobile

Critères d’acceptation : Les écrans sont utilisables au clavier et sur mobile ; messages et libellés en français.

Livraison intégrée : [PR #54](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/54). Interface commune Twig/Stimulus, tableau de bord et neuf états d’attente, six composants partagés. Navigation anonyme active ; règles par rôle et magasin testées, sélecteur désactivé en attendant AUTH. 38 tests / 589 assertions réussis. [Guide d’intégration](docs/interface.md), [rapport de validation](docs/validation-soc04.md).

### AUTH-01 — Connexion, sessions et profil

Issue : [#5](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/5) · Terminé · Dépendances : [SOC-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2), [SOC-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/3), [SOC-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/4).

Sources : AUTH-01,02,03,07; §10.1.

- [x] Créer connexion par courriel, hachage éprouvé et consultation du profil
- [x] Gérer déconnexion, expiration, cookies sécurisés et CSRF
- [x] Limiter les tentatives et auditer les échecs sans secrets

Critères d’acceptation : Connexion valide acceptée, invalide refusée ; session expirée rejetée ; REC-01.

Livraison AUTH-01 : [PR #55](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/55), branche `codex/auth-01-authentication`. Connexion interface/API, profil et fuseau, Argon2id, sessions avec expiration (30 minutes d’inactivité, 12 heures absolues), CSRF renouvelé, limites partagées et audit pseudonymisé. Commande interactive de premier administrateur ; aucun compte par défaut. [Guide](docs/authentification.md), [recette](docs/validation-auth01.md). Recette : 55 tests PHP / 809 assertions et quatre tests indépendants du contrat réussis. L’administration des comptes et les contrôles métier par magasin restent dans AUTH-02/03.

### AUTH-02 — Administration des comptes et désactivation

Issue : [#6](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/6) · Terminé · Dépendances : [AUTH-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/5).

Sources : AUTH-04,09.

- [x] Créer formulaires et API de création, modification, désactivation et réactivation
- [x] Réserver les opérations à l’administrateur et tracer les changements
- [x] Invalider les sessions actives dès désactivation

Critères d’acceptation : Un compte désactivé ne se connecte plus et son ancienne session est rejetée ; REC-18.

Livraison AUTH-02 : [PR #57](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/57), branche `codex/auth-02-user-administration`. Liste, filtres, formulaires et API de création/modification/désactivation/réactivation, rôle et affectations, accès réservé aux administrateurs. Révocation des sessions via `auth_version`, dernier administrateur protégé, résultats de création idempotents persistés et audit sans valeurs sensibles. Les comptes issus de l’administrateur de test héritent du marqueur dev. [Guide](docs/administration-comptes.md), [recette](docs/validation-auth02.md). Recette : 73 tests PHP / 1 001 assertions et quatre tests indépendants du contrat réussis. Le contrôle des périmètres métier reste dans AUTH-03.

### AUTH-03 — Rôles, affectations et contrôle des accès

Issue : [#7](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7) · Terminé · Dépendances : [AUTH-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/6).

Sources : AUTH-05; MAG-03; §2,4.

- [x] Implémenter ADMIN, MANAGER, USER et affectations multiples
- [x] Centraliser les contrôles serveur sur ressources, listes, agrégats et actions
- [x] Limiter les utilisateurs à leurs données personnelles ; bénéficiaire tiers actif sélectionnable par admin/gestionnaire sans ouvrir son profil complet

Critères d’acceptation : Accès inter-magasins refusé sur écrans et API ; aucun stock modifié ; REC-02,12.

Règle validée : les magasins désactivés, leurs stocks et leurs historiques sont réservés aux administrateurs ; écritures bloquées pour tous. Mise en œuvre vérifiée des contrôles centralisés, des listes filtrées, de la sélection du contexte magasin et du répertoire minimal des bénéficiaires. Retour personnel autorisé même après retrait d’affectation, uniquement pour une consommation propre et un magasin d’origine actif. [Guide](docs/controle-acces.md).

Livraison pour revue : [PR #58](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/58), branche `codex/auth-03-access-control`. Recette : 84 tests PHP / 1 186 assertions et quatre validations indépendantes du contrat réussis. [Validation](docs/validation-auth03.md). Les opérations de stock, inventaires et statistiques des lots suivants devront intégrer la politique commune ; leurs écrans restent en préparation.

### AUTH-04 — Réinitialisation sécurisée du mot de passe

Issue : [#8](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/8) · Terminé · Dépendances : [AUTH-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/5), [MAIL-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27).

Sources : AUTH-06; MAIL-02.

- [x] Créer demande, jeton temporaire à usage unique et formulaire de changement
- [x] Éviter l’énumération des comptes et les secrets dans les logs
- [x] Envoyer le lien par file durable

Critères d’acceptation : Jeton expiré ou déjà utilisé refusé ; mot de passe remplacé par un hash.

Développement : parcours interface/API et envoi durable, liens de 30 minutes, contrôle du compte courant et révocation des sessions ; [guide](docs/reinitialisation-mot-de-passe.md). [PR #89](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/89), dépendante de #88. Recette locale : 415 tests PHP / 5 258 assertions et un test natif supplémentaire / 10 assertions ; OpenAPI, HTTP et charge réussis. [Rapport](docs/validation-auth04.md). Consulter la PR pour la CI finale.

### MAG-01 — Création, modification et archivage des magasins

Issue : [#9](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/9) · Terminé · Dépendances : [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : MAG-01,02,05.

- [x] Créer écrans et API avec code unique, nom, description, adresse facultative et statut
- [x] Réserver l’administration des magasins aux administrateurs
- [x] Interdire suppression des magasins mouvementés et préserver les relations historiques

Critères d’acceptation : Archivage conserve mouvements et données ; doublon de code rejeté.

Livraison pour revue : [PR #59](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/59), branche `codex/mag-01-store-administration`. Liste autorisée, formulaires sans JavaScript et API de création/modification/archivage/réactivation. Code unique conservé ; création idempotente et audit atomiques. Désactivation refusée si un inventaire est en cours ou en attente de validation. Migration `Version20261018130000`. Recette : 94 tests PHP / 1 304 assertions et quatre validations OpenAPI réussis, dont créations simultanées par deux processus. [Guide](docs/gestion-magasins.md) · [Validation](docs/validation-mag01.md).

### ART-01 — Catalogue global, catégories et archivage

Issue : [#10](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10) · Terminé · Dépendances : [MAG-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/9).

Sources : ART-01,02,03; §4.

- [x] Créer articles avec référence immuable unique, catégorie, description, statut et unité unique
- [x] Autoriser l’administration directe aux administrateurs
- [x] Conserver historiques après archivage et interdire nouvelles consommations d’articles inactifs

Critères d’acceptation : Article mouvementé non supprimable ; référence préservée ; REC-17.

Livraison pour revue : [PR #60](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/60), branche `codex/art-01-catalogue`. Catalogue global en lecture, administration réservée à ADMIN, références et unité immuables, versions et créations idempotentes, catégories hiérarchiques. Le statut d’une catégorie s’applique à toute sa branche et à tous ses articles ; la réactivation inclut les articles auparavant désactivés. Historique conservé et nouvelles consommations d’articles inactifs bloquées en base. Migration `Version20261018140000`. Recette : 109 tests PHP / 1 526 assertions et quatre validations OpenAPI réussis, dont écritures concurrentes par deux processus. [Guide](docs/catalogue.md) · [Validation](docs/validation-art01.md). Propositions dans ART-02 ; recette dédiée de recherche dans ART-03 ; stocks par article dans STK-01.

### ART-02 — Propositions d’articles et validation administrative

Issue : [#11](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/11) · Terminé · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10).

Sources : ART-01,02; décision utilisateur.

- [x] Permettre au gestionnaire de proposer une création ou modification sans changer le catalogue publié
- [x] Créer file de validation pour administrateur et décisions tracées
- [x] Détecter doublons de référence et propositions devenues obsolètes

Critères d’acceptation : Une proposition non approuvée n’affecte pas le catalogue ; seul un administrateur applique la proposition.

Livraison pour revue : [PR #61](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/61), branche `codex/art-02-proposals`. Soumissions sans modification du catalogue, liste et consultation privées par auteur, file ADMIN et comparaison des valeurs, approbation/refus motivé et décisions visibles par l’auteur. Références et versions revérifiées ; publications, décisions et rejeux atomiques. Migration `Version20261018150000`. Recette : 124 tests PHP / 1 717 assertions et quatre validations OpenAPI réussis, dont soumissions/décisions simultanées et panne injectée après publication. [Guide](docs/propositions.md) · [Validation](docs/validation-art02.md).

### ART-03 — Recherche et consultation du catalogue

Issue : [#12](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/12) · Terminé · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10), [SOC-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/4).

Sources : ART-04.

- [x] Créer liste et fiche article
- [x] Ajouter recherche référence/nom et filtres catégorie/statut, tri et pagination
- [x] Respecter les droits sur les informations de stocks associées

Critères d’acceptation : Recherche et filtres combinés retournent uniquement les résultats attendus.

Liste et fiche initiales fournies par PR #60. La [PR #62](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/62) complète les tris catégorie/état, la recette de filtres combinés et le raccordement des stocks autorisés à la fiche article. Total exact et détails limités au périmètre ; catalogue descriptif global. [Guide](docs/stocks.md) · [Recette](docs/validation-stk01.md).

### STK-01 — Consultation des stocks et consolidation

Issue : [#13](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/13) · Terminé · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : STK-01; MAG-04.

- [x] Afficher stocks par magasin, article et total autorisé
- [x] Afficher unité et disponibilité ; paginer et filtrer
- [x] Prévoir accès au détail et à l’historique

Critères d’acceptation : La consolidation ne compte aucun magasin non autorisé ; quantités entières.

Livraison pour revue : [PR #62](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/62), branche `codex/stk-01-stock-consultation`, basée sur ART-02 (#61). Stocks par magasin, total exact avant pagination, articles sans solde à zéro, filtres, fiche stock et journal local autorisé. Aucun nouveau schéma ni écriture métier. Recette : 132 tests PHP / 1 908 assertions et quatre validations OpenAPI réussis ; contrôle ordinateur/mobile. [Guide](docs/stocks.md) · [Validation](docs/validation-stk01.md).

### STK-02 — Moteur transactionnel, concurrence et idempotence

Issue : [#14](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14) · Terminé · Dépendances : [SOC-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : STK-06,07,10; §4.

- [x] Créer service de mouvement immuable et solde réconciliable
- [x] Garantir transaction, verrouillage et stock non négatif ; UTC serveur sans date rétroactive
- [x] Traiter clé d’idempotence, rejet d’une même clé avec contenu différent et rejouabilité

Critères d’acceptation : Deux sorties concurrentes de la dernière unité : une seule réussit ; rejeu sans doublon ; REC-05,06,14.

Livraison pour revue : [PR #63](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/63), branche `codex/stk-02-movement-engine`. Moteur interne commun : entrées, consommations, transferts et ajustements ; transaction unique sur solde, journal, événement durable et audit. Verrous PostgreSQL par demande et solde, refus des stocks négatifs et du gel d’inventaire, rejeux stables. Migration `Version20261018200000`. Recette : 146 tests PHP / 2 173 assertions et quatre validations OpenAPI réussis, dont deux processus sur la dernière unité et panne injectée tardive. [Guide](docs/moteur-stock.md) · [Validation](docs/validation-stk02.md). Les formulaires et endpoints restent dans les lots métier suivants.

### STK-03 — Entrées et réapprovisionnements

Issue : [#15](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/15) · Terminé · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14), [STK-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/13).

Sources : STK-02; parcours 5.3.

- [x] Créer formulaire et API d’entrée pour admin/gestionnaire autorisé
- [x] Valider quantité entière strictement positive, motif et référence facultative
- [x] Enregistrer auteur et date serveur avec événement de recalcul des alertes

Critères d’acceptation : Stock 5 + entrée 10 = 15 ; refus utilisateur simple ; REC-03.

Intégré à main le 18 octobre 2026 : [PR #64](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/64), branche `codex/stk-03-stock-entries`. Formulaire sans JavaScript et API d’entrée raccordés au moteur STK-02. Options limitées aux magasins actifs autorisés et articles actifs ; présélection contextuelle, validations serveur, CSRF, valeurs conservées en erreur, redirection vers le solde actualisé, rejeu sans doublon. Auteur et date serveur, événement durable pour les futurs traitements d’alertes. Aucun nouveau schéma de base. Recette : 155 tests PHP / 2 290 assertions et quatre validations OpenAPI réussis, contrôle ordinateur/mobile. [Guide](docs/entrees-stock.md) · [Validation](docs/validation-stk03.md).

### STK-04 — Consommations et bénéficiaire tiers

Issue : [#16](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16) · Terminé · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14), [STK-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/13).

Sources : STK-03; CON-01,02; CON-05 partiel.

- [x] Créer sortie avec quantité positive, commentaire et référence intervention/chantier/client facultative dès le MVP
- [x] Utilisateur : bénéficiaire soi-même ; admin/gestionnaire : tout technicien actif, même non affecté au magasin
- [x] Conserver distinctement opérateur et consommateur ; vérifier magasin autorisé et article actif

Critères d’acceptation : Sortie 4 sur 15 donne 11 ; tiers réservé aux rôles autorisés ; REC-02,04,05.

Intégré à main le 18 octobre 2026 : [PR #65](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/65), branche `codex/stk-04-consumptions`. Formulaire sans JavaScript et API raccordés au moteur STK-02 ; magasin/article actifs, quantité entière, bénéficiaire tiers réservé à ADMIN/MANAGER. Confirmation distinguant opérateur et bénéficiaire, consultation personnelle conservée sans affectation sans exposer le stock actuel ; rejeu sans double débit, inventaire bloquant et stock insuffisant contrôlés. Aucune nouvelle migration. Recette : 167 tests PHP / 2 432 assertions et quatre validations OpenAPI réussis ; contrôle ordinateur/mobile. [Guide](docs/consommations.md) · [Validation](docs/validation-stk04.md). Historique complet et statistiques personnels restent dans CON-01/STAT-01.

### STK-05 — Ajustements et corrections par contre-mouvement

Issue : [#17](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/17) · Terminé · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : STK-04,09.

- [x] Créer ajustement signé avec motif obligatoire pour admin/gestionnaire
- [x] Corriger via contre-mouvement lié à l’original, sans mutation silencieuse
- [x] Empêcher stock négatif et doubles annulations ; auditer

Critères d’acceptation : Mouvement original inchangé ; correction liée et justifiée ; toute opération invalide laisse le stock intact.

Intégré à main le 18 octobre 2026 : [PR #66](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/66), branche `codex/stk-05-stock-corrections`. Ajustement signé et correction directe de quantité, avec motif obligatoire pour ADMIN/MANAGER. Origine immuable, contre-mouvement exact et remplacement liés atomiquement ; solde net, stock non négatif, inventaires bloquants, droits sur tous les magasins, rejeu et double annulation contrôlés. Migration `Version20261018223000`. Recette : 185 tests PHP / 2 653 assertions et quatre validations OpenAPI réussis, dont corrections et annulations concurrentes par deux processus et panne injectée ; interface vérifiée sur ordinateur/mobile, stock local conservé. [Guide](docs/corrections-stock.md) · [Validation](docs/validation-stk05.md).

### STK-06 — Transferts atomiques entre magasins

Issue : [#18](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/18) · Terminé · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : STK-05.

- [x] Vérifier droits sur source et destination distinctes
- [x] Débiter et créditer dans une transaction avec identifiant commun
- [x] Gérer concurrence, stock insuffisant et inventaire bloquant

Critères d’acceptation : Transfert 3 : source -3, destination +3 ou aucun changement ; REC-07.

Intégré à main le 19 octobre 2026 : [PR #67](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/67), branche `codex/stk-06-stock-transfers`. Formulaire sans JavaScript et API de transfert raccordés au moteur STK-02. Départ/arrivée distincts, droits sur les deux magasins actifs, quantité entière et motif facultatif ; débit/crédit atomiques avec identifiant commun, rejeu sans doublon, inventaires et capacité contrôlés. Confirmation HTML exigeant le double périmètre de lecture ; journal local sans données distantes. Aucune nouvelle migration. Recette : 199 tests PHP / 2 909 assertions et quatre validations OpenAPI réussis ; 14 tests dédiés / 256 assertions, concurrence réelle, panne injectée et contrôle ordinateur/mobile. [Guide](docs/transferts-stock.md) · [Validation](docs/validation-stk06.md).

### STK-07 — Retours liés à une consommation

Issue : [#19](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/19) · Intégré (PR #68) · Dépendances : [STK-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16).

Sources : Décision utilisateur; STAT-06.

- [x] Créer retour partiel ou total lié à la sortie d’origine dans le même magasin
- [x] Autoriser admin/gestionnaire selon périmètre et utilisateur pour ses propres consommations
- [x] Limiter le cumul des retours à la quantité consommée, y compris en concurrence ; conserver trace distincte

Critères d’acceptation : Retour autorisé crédite le magasin d’origine une seule fois ; retour excessif ou d’autrui refusé à l’utilisateur.

Livraison pour revue : [PR #68](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/68), branche `codex/stk-07-consumption-returns`. Sélection paginée des consommations à rendre, retour partiel/total dans le magasin d’origine, compteurs rendus/restants et confirmation. Propriété USER conservée sans affectation sans accès au stock ; ADMIN/MANAGER selon périmètre. Cumul effectif borné sous verrou commun aux retours et corrections, idempotence, inventaires et capacité contrôlés, audit et événement atomiques. Articles désactivés retournables ; origine compensée refusée. Aucune nouvelle migration. Recette : 214 tests PHP / 3 149 assertions et quatre validations OpenAPI réussis ; 15 tests dédiés / 240 assertions, concurrence réelle et panne injectée ; interface ordinateur/mobile, stocks locaux conservés. [Guide](docs/retours-stock.md) · [Validation](docs/validation-stk07.md). Historique personnel complet et statistiques dans CON-01/STAT-01.

### STK-08 — Historique des mouvements filtrable

Issue : [#20](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/20) · Intégré (PR #69) · Dépendances : [STK-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/15), [STK-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16), [STK-05](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/17), [STK-06](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/18), [STK-07](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/19).

Sources : STK-08,09,10.

- [x] Créer liste paginée avec filtres date, article, magasin, type et personne
- [x] Afficher heure locale à partir d’UTC, auteur, bénéficiaire, motif et liens d’opération
- [x] Afficher transferts, contre-mouvements et retours sans modification historique

Critères d’acceptation : Une recherche combine correctement les filtres et ne divulgue aucun magasin interdit.

Livraison pour revue : [PR #69](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/69), branche `codex/stk-08-movement-history`. Journal général, détail, filtres combinés et pagination stable ; heures locales, comptes anonymisés, relations de retour et correction, magasins archivés selon droits. Décision utilisateur du 20 octobre : une ligne limitée au magasin accessible pour les transferts partiellement autorisés, avec masquage des personnes, textes et liens extérieurs avant filtrage. [Guide](docs/historique-mouvements.md) · [Validation](docs/validation-stk08.md). Recette : 223 tests PHP / 3 251 assertions et quatre validations OpenAPI réussis ; 9 tests ciblés / 102 assertions. Aucune migration.

### INV-01 — Campagnes d’inventaire et gel des mouvements

Issue : [#21](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/21) · Intégré (PR #70) · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : INV-01,07.

- [x] Créer états brouillon, en cours, à valider, clôturée, annulée et transitions autorisées
- [x] Figer référence et bloquer tous mouvements du magasin pendant comptage/validation, y compris transferts et retours
- [x] Assurer verrouillage transactionnel entre démarrage de campagne et mouvements ; annulation tracée libère le gel

Critères d’acceptation : Aucun mouvement ne passe durant le gel ; un inventaire actif par magasin ; fin ou annulation libère le magasin.

Périmètre confirmé par l’utilisateur le 20 octobre 2026 : tous les articles actifs et les articles désactivés dont le stock du magasin est positif. Référence figée au démarrage, sans création de solde à zéro. Brouillons, démarrage, soumission complète et annulation idempotents, audit atomique et protection des campagnes terminées. Saisie dans INV-02 ; clôture avec ajustements dans INV-03. Recette : 232 tests PHP / 3 394 assertions, quatre validations OpenAPI réussis et concurrence réelle. Migration 9 appliquée localement. Livraison : [PR #70](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/70), branche `codex/inv-01-inventory-campaigns`. [Guide](docs/inventaires.md) · [Validation](docs/validation-inv01.md).

### INV-02 — Saisie des comptages et calcul des écarts

Issue : [#22](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/22) · Intégré (PR #71) · Dépendances : [INV-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/21).

Sources : INV-02,03.

- [x] Réserver saisie à admin/gestionnaire du périmètre
- [x] Distinguer quantité non saisie et zéro ; accepter entiers non négatifs
- [x] Afficher théorique, compté, écart et pourcentage défini seulement si base pertinente

Critères d’acceptation : Comptage zéro conservé ; aucun calcul de pourcentage avec division par zéro ; utilisateur simple refusé.

Livraison pour revue : [PR #71](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/71), branche `codex/inv-02-inventory-counts`. Saisie article par article, zéro explicite, écarts et pourcentages décimaux, progression globale et soumission complète. Versions contre écrasement concurrent, lots API atomiques/idempotents et audit avant/après. Stock inchangé ; clôture et ajustements dans INV-03. Recette : 240 tests PHP / 3 520 assertions et quatre validations OpenAPI ; 8 tests ciblés / 126 assertions, concurrence réelle. Migration 10 appliquée localement. [Guide](docs/inventaires.md) · [Validation](docs/validation-inv02.md).

### INV-03 — Validation atomique et clôture d’inventaire

Issue : [#23](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/23) · Terminé · Dépendances : [INV-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/22), [STK-05](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/17).

Sources : INV-04,05,06.

- [x] Contrôler complétude et rôle admin/gestionnaire
- [x] Générer ajustements liés et clôturer en une transaction idempotente
- [x] Conserver auteurs, validateur, dates et écarts ; rendre clôture immuable

Critères d’acceptation : 10 théoriques / 8 comptés donnent un seul ajustement -2, stock 8 ; REC-10.

Livraison pour revue : [PR #72](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/72), branche `codex/inv-03-inventory-validation`. Validation autorisée d’une campagne complète et soumise, ajustements non nuls liés, événements et audits atomiques, marqueurs de clôture et résultat idempotent. Refus des soldes divergents ; campagnes et ajustements conservés immuables ; liens entre référence et journal. Recette : 249 tests PHP / 3 660 assertions, quatre validations OpenAPI ; 9 tests ciblés / 140 assertions et concurrence réelle. Migration 11 appliquée localement. [Guide](docs/inventaires.md) · [Validation](docs/validation-inv03.md).

### ALT-01 — Seuils personnalisés par article et magasin

Issue : [#24](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/24) · Terminé · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : ART-05; ALT-01.

- [x] Créer saisie des seuils bas et critique par couple article/magasin
- [x] Valider nombres entiers non négatifs et critique inférieur ou égal au bas
- [x] Ne pas imposer de seuil global chiffré non validé ; distinguer non configuré et zéro

Critères d’acceptation : Un article peut avoir des seuils différents selon magasin ; zéro est un seuil valide.

Livraison pour revue : [PR #73](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/73), branche `codex/alt-01-stock-thresholds`. Seuils personnalisés, champs vides et zéro distincts, contrôles serveur et audit avant/après. Stock et journal conservés ; formulaire protégé contre les modifications concurrentes. Recette : 258 tests PHP / 3 742 assertions et quatre validations OpenAPI ; 9 nouveaux tests, concurrence réelle et panne injectée. Aucun changement de données locales pour la démonstration. [Guide](docs/seuils-stock.md) · [Validation](docs/validation-alt01.md).

### ALT-02 — Cycle de vie des alertes et franchissements

Issue : [#25](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/25) · Terminé · Dépendances : [ALT-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/24), [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14), [MAIL-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27).

Sources : ALT-01,03,04.

- [x] Calculer normal/bas/critique après chaque mouvement et changement de seuil
- [x] Prioriser critique, ouvrir/résoudre et historiser les alertes
- [x] Émettre événement durable au changement de niveau sans doublon sur consultation

Critères d’acceptation : Franchissement produit un événement ; réapprovisionnement résout ; REC-08,09.

Livraison pour revue : [PR #75](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/75), branche `codex/alt-02-alert-lifecycle`. Recalcul atomique après changements de quantité et de seuil, priorité critique, ouverture/résolution et transitions immuables. Notifications persistantes par destinataire autorisé, sans émission sur consultation ou rejeu. Corrections sur solde net et validation d’inventaire couvertes. Recette : 283 tests PHP / 3 981 assertions et quatre validations OpenAPI ; 13 nouveaux tests et concurrence PostgreSQL. Migration 13 appliquée localement ; données métier conservées. [Guide](docs/cycle-alertes.md) · [Validation](docs/validation-alt02.md).

### ALT-03 — Écran des alertes et destinataires

Issue : [#26](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/26) · Terminé · Dépendances : [ALT-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/25).

Sources : ALT-02,05.

- [x] Lister alertes actives et historiques par magasin et gravité
- [x] Déterminer par défaut les gestionnaires du magasin et administrateurs actifs ; dédupliquer les adresses
- [x] Prévoir configuration autorisée des destinataires selon le CDC, avec contrôles serveur

Critères d’acceptation : Gestionnaire ne voit que ses magasins ; administrateur voit tous ; aucune fuite entre destinataires.

Livraison pour revue : [PR #76](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/76), branche `codex/alt-03-alert-interface`. Choix confirmé le 21 octobre 2026 : liste personnalisable parmi les administrateurs et gestionnaires autorisés, par magasin et type. Valeurs par défaut dynamiques, sélection explicite y compris vide, restauration, contrôles de droits à la lecture et à la livraison, audit atomique et protection des formulaires périmés. Recette : 297 tests PHP / 4 099 assertions et quatre validations OpenAPI ; 14 nouveaux tests et concurrence PostgreSQL. Migration 14 appliquée localement ; interface ordinateur/mobile vérifiée et données réelles conservées. [Guide](docs/alertes-et-destinataires.md) · [Validation](docs/validation-alt03.md).

### MAIL-01 — SMTP, file durable et modèles de courriels

Issue : [#27](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27) · Terminé · Dépendances : [SOC-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2).

Sources : MAIL-01,02,04,05,06,08.

- [x] Configurer Symfony Mailer via secrets, SMTP externe existant et modèles lisibles
- [x] Créer worker Messenger et événements persistés dans la transaction métier ; reprises bornées et file d’échecs
- [x] Garantir idempotence, journal technique et absence de blocage du stock en panne SMTP

Critères d’acceptation : SMTP inaccessible : mouvement validé, message durable en attente ; REC-08,13 ; aucun secret journalisé.

Livraison pour revue : [PR #74](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/74), branche `codex/mail-01-durable-notifications`, empilée sur la PR #73. SMTP via secret Docker, modèles HTML/texte, événements transactionnels et répartition vers Messenger atomique. Quatre essais bornés, file d’échecs, reprise opérateur auditée et Message-ID stable. Recette : 270 tests PHP / 3 870 assertions et quatre validations OpenAPI ; 12 nouveaux tests, worker réel, dialogue SMTP local et concurrence PostgreSQL. Migration 12 appliquée localement ; données métier conservées et envoi réel désactivé. [Guide](docs/courriels.md) · [Validation](docs/validation-mail01.md).

### MAIL-02 — Messages d’information ciblés

Issue : [#28](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/28) · Terminé · Dépendances : [MAIL-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : MAIL-03.

- [x] Créer composition et sélection par magasin ou rôle pour administrateur uniquement
- [x] Prévisualiser audience et message, confirmer puis mettre en file
- [x] Dédupliquer destinataires et tracer l’envoi

Critères d’acceptation : Seul un administrateur déclenche l’envoi ; destinataires conformes à la cible.

Recette : 311 tests PHP / 4 212 assertions et quatre validations OpenAPI. Migration 15 appliquée localement, données métier conservées, envoi SMTP réel désactivé. Choix confirmé : magasin et rôle se cumulent ; uniquement les gestionnaires affectés au magasin sélectionné. Prévisualisation signée, confirmation explicite, audience dédoublonnée et nouvelle vérification avant livraison. [Guide](docs/messages-information.md) · [Validation](docs/validation-mail02.md).

Livraison pour revue : [PR #77](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/77), branche `codex/mail-02-targeted-information`, empilée sur la PR #76.

### MAIL-03 — Récapitulatif quotidien des alertes à 08 h

Issue : [#29](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/29) · Terminé · Dépendances : [ALT-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/26), [MAIL-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27).

Sources : ALT-06 partiel; MAIL-07 partiel; décision utilisateur.

- [x] Planifier chaque jour à 08 h Europe/Paris dans un conteneur scheduler
- [x] Produire un seul récapitulatif par destinataire des alertes persistantes dans son périmètre
- [x] Dédupliquer par destinataire/date locale ; gérer redémarrage, changement d’heure et exclusion des alertes résolues

Critères d’acceptation : Deux exécutions le même jour ne doublonnent pas ; alertes immédiates restent envoyées à toute heure.

Choix confirmé : rattrapage du jour après un arrêt à 08 h, sans envoyer les journées précédentes. Un seul courriel par destinataire, préférences respectées et éléments résolus ou devenus inaccessibles retirés avant livraison. Lots quotidiens et audiences conservés pour éviter les doublons après redémarrage. [Guide](docs/recapitulatif-quotidien.md) · [Validation](docs/validation-mail03.md).

Recette : 326 tests PHP / 4 319 assertions et quatre validations OpenAPI. Migration 16 installée localement ; cinq mouvements, stock total 12 et un inventaire conservés. Aucun courriel réel envoyé.

Livraison pour revue : [PR #78](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/78), branche `codex/mail-03-daily-alert-summary`, empilée sur la PR #77.

### CON-01 — Historique personnel et suivi des consommations

Issue : [#30](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/30) · Terminé · Dépendances : [STK-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16), [STK-07](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/19), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : CON-03,04; décision utilisateur.

- [x] Lister consommations filtrées par dates inclusives, article, catégorie, magasin et consommateur
- [x] Utilisateur : ses consommations, y compris celles saisies pour lui ; gestionnaire : ses magasins ; admin : global
- [x] Afficher quantités sorties et retours séparément, référence facultative et deux identités

Critères d’acceptation : Un utilisateur ne voit pas les consommations d’autrui ; ses données personnelles n’ouvrent pas le stock des magasins non affectés.

Choix confirmé : conserver les lignes annulées ou remplacées, avec leur statut. Historique personnel indépendant de l’accès aux stocks, filtres combinables, totaux exacts avant pagination et retours liés séparés. Les retours sont rattachés aux consommations filtrées, toutes dates de retour confondues ; les lignes et retours annulés ne contribuent pas aux totaux valides. [Guide](docs/historique-consommations.md) · [Validation](docs/validation-con01.md).

Recette : 338 tests PHP / 4 428 assertions et quatre validations OpenAPI. Douze nouveaux tests / 109 assertions. Contrôle ordinateur/mobile ; aucune migration, aucun changement des stocks réels.

Livraison pour revue : [PR #79](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/79), branche `codex/con-01-consumption-history`, empilée sur la PR #78.

### STAT-01 — Statistiques de consommation et filtres

Issue : [#31](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/31) · Terminé · Dépendances : [CON-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/30).

Sources : STAT-01,02,03,04,06.

- [x] Créer top articles par quantité et nombre de sorties, évolutions jour/semaine/mois et répartitions
- [x] Filtrer période inclusive, magasin et catégorie selon droits ; statistiques personnelles accessibles aux utilisateurs
- [x] Exclure entrées/transferts/ajustements ; exposer retours séparément sans réécrire les sorties

Critères d’acceptation : Jeu connu produit les agrégats attendus ; aucun mélange retours/consommations ; REC-11,12.

Choix confirmé : compter les retours à leur date réelle dans les statistiques, même lorsque la consommation d’origine précède la période. Deux classements distincts, périodes sans activité à zéro et répartitions après application des droits. Quantités exactes conservées sous forme de chaînes ; les retours restent séparés des sorties. [Guide](docs/statistiques-consommation.md) · [Validation](docs/validation-stat01.md).

### STAT-02 — Tableau de bord et indicateurs

Issue : [#32](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/32) · Terminé · Dépendances : [STAT-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/31), [ALT-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/26), [STK-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/13).

Sources : STAT-05; §6.

- [x] Afficher articles actifs, ruptures, sous-seuils, mouvements sur période et volume en unité
- [x] Adapter indicateurs au rôle et à son périmètre ; vue utilisateur centrée sur ses consommations
- [x] Relier indicateurs aux listes filtrées

Critères d’acceptation : Les totaux concordent avec les listes et ne révèlent pas de données interdites.

[Guide](docs/tableau-de-bord.md) · [Validation](docs/validation-stat02.md).

### ADM-01 — Journal d’audit métier

Issue : [#33](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/33) · Terminé · Dépendances : [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7), [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : §2,10.1,10.4.

- [x] Tracer changements sensibles comptes/droits/catalogue/inventaires/seuils et corrections
- [x] Créer consultation paginée admin globale, gestionnaire limitée aux magasins, utilisateur refusée
- [x] Conserver journal non modifiable via interface standard et masquer les secrets

Critères d’acceptation : Une action sensible est attribuable et horodatée ; aucune édition du journal par un utilisateur ordinaire.

[Guide](docs/journal-audit.md) · [Validation](docs/validation-adm01.md).

### OPS-01 — Sauvegardes, restauration et reprise

Issue : [#34](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/34) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1), [SOC-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2).

Sources : DOCK-10,11; §10.3.

- [x] Automatiser sauvegardes quotidiennes de PostgreSQL et volumes utiles, accès restreint et rétention configurable
- [x] Documenter copie hors hôte, restauration vierge et contrôles d’intégrité
- [x] Viser reprise sous 1 jour ouvré ; documenter risque résiduel accepté sur serveur unique et RPO quotidien avec risque résiduel

Critères d’acceptation : Restauration et recréation des conteneurs validées ; REC-15,16. Quotidien et 90 jours validés. Copie hors serveur à configurer après choix de destination ; risque de perte du serveur entier conservé jusque-là.

[PR #83](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/83), basée sur ADM-01 (#82). Issue ouverte jusqu’à fusion.

[Guide](docs/sauvegardes-restauration.md) · [Validation](docs/validation-ops01.md).

### OPS-02 — Déploiement HTTPS, sécurité et mises à jour

Issue : [#35](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/35) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1), [AUTH-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/7).

Sources : DOCK-03,04,05,07,08,09,10; §10.1.

- [x] Préparer déploiement mono-serveur Compose, HTTPS et compatibilité avec proxy existant ou proxy conteneurisé
- [x] Durcir cookies, CSRF, XSS, injections, comptes et conteneurs ; analyser images et dépendances
- [x] Documenter migrations, mises à jour et retour arrière sans perte silencieuse

Critères d’acceptation : Contrôles de sécurité et procédure de rollback exécutables. Avant production : domaine, DNS/ACME et ressources réelles à confirmer ; Caddy intégré retenu, images épinglées et testées.

[PR #84](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/84), basée sur OPS-01 (#83). Issue ouverte jusqu’à fusion.

[Guide](docs/deploiement-production.md) · [Validation](docs/validation-ops02.md).

### OPS-03 — Supervision et diagnostic

Issue : [#36](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/36) · Terminé · Dépendances : [SOC-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/1), [MAIL-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/27).

Sources : §10.4; DOCK-10.

- [x] Créer logs structurés UTC avec identifiant de requête et niveaux
- [x] Suivre santé, erreurs, file d’attente et échecs courriels
- [x] Documenter diagnostic et signaux d’alerte avec accès restreint

Critères d’acceptation : Panne worker ou SMTP observable sans exposer de secrets. Responsables et disponibilité cible à définir avant production.

[PR #85](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/85), basée sur OPS-02 (#84). Issue ouverte jusqu’à fusion.

[Guide](docs/supervision-diagnostic.md) · [Validation](docs/validation-ops03.md).

### RGPD-01 — Anonymisation des données nominatives après un an

Issue : [#37](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/37) · Terminé · Dépendances : [ADM-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/33), [SOC-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/2).

Sources : §10.1; décision utilisateur.

- [x] Cartographier données nominatives, journaux, événements et sauvegardes
- [x] Implémenter traitement planifié d’anonymisation à un an préservant quantités et cohérence historique
- [x] Définir procédure contrôlée et information utilisateurs ; éviter pseudonyme réidentifiable et cohérence avec restauration

Critères d’acceptation : Un jeu de données ancien est anonymisé sans changer soldes ni agrégats. Avant production : responsable de traitement, finalités, durées et activation du timer à valider. Les règles fonctionnelles sont confirmées ci-dessous.

[Cartographie](docs/cartographie-donnees-personnelles.md), [règles et procédure](docs/conservation-donnees.md), [plan de recette](docs/recette-rgpd01-preparation.md) et [validation](docs/validation-rgpd01.md). Traitement opérateur atomique et finalisation immédiate des dossiers anciens ; protections quantitatives conservées, verrou de restauration, timer fourni pour installation sur serveur. Aucun effacement exécuté sur les données existantes.

Décision confirmée : Après anonymisation d’une consommation, seuls les administrateurs et gestionnaires autorisés sur le magasin d’origine peuvent enregistrer un retour lié. Le bénéficiaire ne dispose plus du retour personnel sur cette ligne ; le magasin d’origine et le plafond des quantités retournables restent applicables.

Décision confirmée : Après anonymisation, les consommations anciennes disparaissent de l’historique et des statistiques personnels. Elles restent comptabilisées dans les statistiques globales autorisées, sans attribution nominative.

Décision confirmée : Sur les actions anonymisées après un an, effacer entièrement les commentaires, motifs et références libres ; conserver les articles, quantités, magasins et dates.

Décision confirmée : Exception pour les inventaires et propositions d’articles encore ouverts : conserver leur auteur et leurs commentaires jusqu’à la clôture. À la clôture, effacer immédiatement les informations ayant déjà plus d’un an ; conserver le calcul du délai depuis chaque action, sans le faire repartir à la clôture.

Décision confirmée : Effacer le nom et l’adresse courriel d’un compte après un an de désactivation. Appliquer séparément aux consommations et actions leur délai propre et les exceptions validées pour les dossiers ouverts.

Décision confirmée : Si le compte est désactivé depuis au moins un an mais reste lié à un inventaire ou une proposition ouvert, différer l’effacement de son identité jusqu’à la clôture de tous ses dossiers ouverts. À cette clôture, effacer l’identité si le délai de désactivation est toujours atteint ; ne pas faire repartir le délai.

Décision confirmée : Après restauration d’une sauvegarde, bloquer l’accès à l’application jusqu’à la réussite du retraitement des données dont le délai de conservation est dépassé, en appliquant les exceptions validées. En cas d’échec, maintenir l’application fermée ; ne pas réexposer les informations anciennes restaurées.

Migration `Version20261022000000` (17). [Simulation](docs/simulation-conservation.md) en lecture seule, sans identité. Recette finale : **400 tests PHP / 5 053 assertions**, quatre contrôles OpenAPI ; sauvegarde/restauration protégée et mise à jour HTTPS réussies sur installations jetables. Le timer n’est pas activé sur le poste de développement.

Décision confirmée : Lorsqu’une consommation ancienne est anonymisée, supprimer aussi le bénéficiaire de toutes les corrections liées, même récentes. Ces corrections quittent donc les vues personnelles ; les agrégats globaux restent conservés. Effacer également les copies de références et commentaires provenant de la consommation ancienne.

Livraison pour revue : [PR #86](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/86), branche `codex/rgpd-01-retention`, basée sur main après intégration de OPS-03. Issue ouverte jusqu’à fusion.

### QA-01 — Recette automatisée, concurrence et performances

Issue : [#38](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/38) · Terminé · Dépendances : [INV-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/23), [MAIL-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/29), [STAT-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/32), [OPS-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/34), [OPS-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/35), [RGPD-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/37).

Sources : REC-01 à REC-18; DOCK-12; §10.2,11.

- [x] Créer tests unitaires métier, intégration PostgreSQL/API, droits et parcours critiques exécutés en Docker/CI
- [x] Couvrir concurrence, retours, validation catalogue, inventaire gelé et anonymisation en plus des REC
- [x] Mesurer 5 utilisateurs simultanés, 2 magasins, 20 articles, 10 mouvements/jour ; cibles p95 liste <2 s et mouvement <3 s ; produire rapport

Critères d’acceptation : REC-01 à REC-18 passent ; tests de restauration et redémarrage documentés ; aucun accès inter-magasin.

Développement : [PR #87](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/87), [banc et matrice REC](docs/recette-qa01.md), [rapport de validation](docs/validation-qa01.md). 400 tests PHP (5 053 assertions), 4 contrôles OpenAPI, 5 tests du banc et 15 contrôles HTTP réussis. Charge de 920 requêtes sur cinq sessions : p95 stocks 63 ms, consommation 69 ms. Restauration, HTTPS et incidents validés ; CI réussie. Dépend de la PR RGPD #86.

### DOC-01 — Documentation, démonstration et livraison

Issue : [#39](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/39) · Terminé · Dépendances : [QA-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/38).

Sources : §12,16.

- [x] Rédiger README, guides utilisateur/admin, permissions, OpenAPI et diagrammes
- [x] Fournir données fictives, SECURITY.md, CHANGELOG.md et contribution Docker
- [x] Documenter sauvegarde/restauration, maintenance, mises à jour et recette ; choisir licence avec propriétaire

Critères d’acceptation : Installation Docker suivie sur environnement vierge et documentation cohérente. Licence et responsabilités à définir avant diffusion.

Développement : [PR #88](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/88), [fiche de livraison](docs/livraison.md) et [validation](docs/validation-doc01.md). Guides et régime propriétaire livrés ; installation vierge réussie, 7 tests PHP / 92 assertions et 4 contrôles OpenAPI. Installation Linux CI réussie sur le code corrigé ; consulter la PR pour les contrôles du dernier commit. Le propriétaire assurera serveur, sauvegardes et incidents (confirmation du 22 octobre 2026) ; AUTH-04 est développé dans le lot suivant, en cours de validation. Aucune ouverture de production réalisée.

### V2-01 — MFA et authentification SSO OIDC

Issue : [#40](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/40) · V2 différée · Dépendances : [AUTH-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/5).

Sources : AUTH-08.

- [ ] Cadrer fournisseur OIDC, MFA, récupération et rattachement des comptes
- [ ] Implémenter et tester activation, révocation et conservation des droits

Critères d’acceptation : Hors MVP ; fournisseur et politique validés avant implémentation.

### V2-02 — Emplacements internes des magasins

Issue : [#41](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/41) · V2 différée · Dépendances : [MAG-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/9), [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : MAG-06.

- [ ] Modéliser allée/étagère/bac et rattachement au magasin
- [ ] Adapter mouvements et stocks sans perdre l’historique

Critères d’acceptation : Hors MVP ; stock par emplacement réconciliable au total magasin.

### V2-03 — Images, codes-barres et références fournisseur

Issue : [#42](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/42) · V2 différée · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10).

Sources : ART-06.

- [ ] Ajouter image, fabricant, référence fournisseur et code-barres/QR
- [ ] Valider téléversements et unicité selon règles définies

Critères d’acceptation : Hors MVP ; consultation article et lecture de code vérifiées.

### V2-04 — Import et export CSV du catalogue

Issue : [#43](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/43) · V2 différée · Dépendances : [ART-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/10), [ART-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/11).

Sources : ART-07.

- [ ] Définir format et validation des lignes, doublons et permissions
- [ ] Prévoir simulation, rapport d’erreurs et passage par validation administrative pour gestionnaires

Critères d’acceptation : Hors MVP ; import invalide ne corrompt pas les données.

### V2-05 — Réservations de stock

Issue : [#44](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/44) · V2 différée · Dépendances : [STK-02](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/14).

Sources : STK-11.

- [ ] Modéliser réservation, libération et consommation
- [ ] Distinguer stock physique et disponible avec concurrence

Critères d’acceptation : Hors MVP ; disponible cohérent sans double réservation.

### V2-06 — Inventaire tournant et saisie par codes-barres

Issue : [#45](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/45) · V2 différée · Dépendances : [INV-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/23), [V2-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/42).

Sources : INV-08.

- [ ] Cadrer périmètre du gel pour inventaire partiel
- [ ] Créer comptage mobile web et lecture codes-barres

Critères d’acceptation : Hors MVP ; inventaire partiel préserve traçabilité et cohérence.

### V2-07 — Accusés de réception et escalade des alertes

Issue : [#46](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/46) · V2 différée · Dépendances : [ALT-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/26), [MAIL-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/29).

Sources : ALT-06 restant.

- [ ] Cadrer accusés de réception, délai et chaîne d’escalade
- [ ] Tracer transitions et éviter doubles notifications

Critères d’acceptation : Hors MVP ; rappel quotidien déjà prévu au MVP par MAIL-03.

### V2-08 — Gestion structurée des interventions et équipes

Issue : [#47](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/47) · V2 différée · Dépendances : [STK-04](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/16).

Sources : CON-05 restant.

- [ ] Modéliser interventions, chantiers, équipes et ordres de travail si nécessaire
- [ ] Relier consommations et droits ; migrer la référence facultative MVP

Critères d’acceptation : Hors MVP ; simple référence libre déjà incluse au MVP.

### V2-09 — Export CSV des consommations

Issue : [#48](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/48) · V2 différée · Dépendances : [CON-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/30).

Sources : CON-06.

- [ ] Exporter filtres et colonnes documentées avec droits
- [ ] Neutraliser les formules CSV et inclure retours distincts

Critères d’acceptation : Hors MVP ; aucune consommation hors périmètre dans l’export.

### V2-10 — Exports statistiques et prévisions

Issue : [#49](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/49) · V2 différée · Dépendances : [STAT-01](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/31).

Sources : STAT-07.

- [ ] Ajouter exports PDF/CSV et comparaison de périodes
- [ ] Définir moyenne et estimation de rupture avec hypothèses visibles

Critères d’acceptation : Hors MVP ; résultats cohérents et exports autorisés uniquement.

### V2-11 — Abonnements et synthèses complémentaires

Issue : [#50](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/50) · V2 différée · Dépendances : [MAIL-03](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/29).

Sources : MAIL-07 restant.

- [ ] Ajouter préférences individuelles et synthèse hebdomadaire
- [ ] Conserver règles d’accès, déduplication et destinataires obligatoires définis

Critères d’acceptation : Hors MVP ; récapitulatif quotidien 08 h déjà livré par MAIL-03.

## Recette et traçabilité

| Scénario CDC | Lots principaux |
|---|---|
| REC-01 — Accès anonyme refusé | AUTH-01, AUTH-03 |
| REC-02 — Sortie hors affectation refusée | AUTH-03, STK-04 |
| REC-03 — Entrée 10 sur 5 donne 15 | STK-03 |
| REC-04 — Sortie 4 sur 15 donne 11 | STK-04 |
| REC-05 — Stock insuffisant rejeté | STK-02, STK-04 |
| REC-06 — Dernière unité concurrente | STK-02 |
| REC-07 — Transfert atomique | STK-06 |
| REC-08 — Seuil et courriel unique | ALT-02, MAIL-01 |
| REC-09 — Résolution après réapprovisionnement | ALT-02 |
| REC-10 — Inventaire 10 vers 8 | INV-01, INV-02, INV-03 |
| REC-11 — Agrégats de période | STAT-01 |
| REC-12 — Isolation des magasins | AUTH-03, CON-01, STAT-01 |
| REC-13 — Panne SMTP non bloquante | MAIL-01 |
| REC-14 — Rejeu idempotent | STK-02 |
| REC-15 — Persistance après recréation | SOC-01, OPS-01 |
| REC-16 — Restauration vierge | OPS-01 |
| REC-17 — Archivage article mouvementé | ART-01 |
| REC-18 — Session de compte désactivé | AUTH-02 |

Recette supplémentaire issue des arbitrages : proposition non approuvée invisible dans le catalogue publié ; sortie pour tiers réservée aux rôles autorisés ; accès aux consommations personnelles ; retour dans le magasin initial avec plafond cumulé et concurrence ; gel de tous les mouvements durant inventaire ; quantités fractionnaires et dates rétroactives rejetées ; rappel quotidien unique à 08 h Europe/Paris, y compris changement d’heure ; anonymisation sans modification des soldes.

## Définition de terminé et tenue du suivi

Pour chaque lot :
- [ ] Règles métier et droits contrôlés côté serveur ; validations et erreurs explicites.
- [ ] Tests pertinents, incluant cas limites et refus d’accès, exécutés dans Docker.
- [ ] Écran et/ou contrat API conformes au périmètre, documentation actualisée.
- [ ] Issue reliée à la livraison ; critères d’acceptation vérifiés.
- [ ] Statut de ce fichier actualisé avec lien de livraison et preuve de vérification.

La mise en production exige la recette complète, le contrôle sécurité et une restauration réussie ; un lot documenté n’est pas un lot implémenté.
Les achats, commandes automatiques, facturation, ERP, géolocalisation, équipements sérialisés, application native et fonctionnement hors ligne restent hors périmètre initial.

## Journal

- 18 octobre 2026 : lecture du CDC ; décisions utilisateur consolidées ; préparation de 39 lots MVP et 11 lots V2 ; une issue créée par lot, toutes ouvertes ; aucune implémentation démarrée.


- 18 octobre 2026 : SOC-01 implémenté sur `codex/soc-01-docker` : cinq services Docker, secrets hors Git, file durable, sondes, tests et documentation. Recette locale et audit hors réseau réussis ; passage en revue, issue ouverte jusqu’à intégration.

- 18 octobre 2026 : intégration de SOC-01 confirmée (PR #51 fusionnée). SOC-02 implémenté : schéma, contraintes, journal immuable, outbox/rappels, migration réversible à vide et refus protecteur avec données ; 18 tests / 92 assertions. Livraison pour revue, issue #2 ouverte jusqu’à intégration.

- 18 octobre 2026 : intégration de SOC-02 confirmée (PR #52 fusionnée). SOC-03 implémenté : contrat OpenAPI, erreurs JSON, outils de requête, sessions/CSRF, limitation de débit et empreinte idempotente. Recette : 34 tests PHP / 528 assertions et 4 tests indépendants ; livraison pour revue, issue #3 ouverte jusqu’à intégration.

- 18 octobre 2026 : SOC-03 et SOC-04 intégrés ; AUTH-01 livré pour revue : connexion, profil, expiration, révocation des sessions et audit des échecs. 55 tests PHP / 809 assertions et quatre tests de contrat réussis. Aucun compte réel créé automatiquement.

- 18 octobre 2026 : AUTH-01 intégré (PR #55). Ajout demandé d’un administrateur de test réservé à `APP_ENV=dev` : création explicite, marqueur persistant et refus hors développement pour les connexions et les sessions existantes. [Guide](docs/administrateur-test.md).

- 18 octobre 2026 : administrateur de test intégré (PR #56). AUTH-02 implémenté pour revue : administration des comptes, création idempotente et révocation des sessions.

- 18 octobre 2026 : AUTH-02 intégré à main (PR #57). AUTH-03 implémenté et vérifié pour revue ; décisions sur magasins désactivés et retours hors affectation intégrées.

- 18 octobre 2026 : AUTH-03 intégré à main (PR #58). MAG-01 développé et vérifié pour revue ; blocage de désactivation pendant inventaire validé par l’utilisateur.

- 18 octobre 2026 : MAG-01 intégré à main (PR #59). ART-01 développé et vérifié pour revue ; décisions de propagation du statut à toute une branche et de réactivation complète intégrées.

- 18 octobre 2026 : ART-01 intégré à main (PR #60). ART-02 développé et vérifié pour revue : propositions privées, décisions administratives et publications atomiques.

- 18 octobre 2026 : STK-01 et compléments ART-03 développés et vérifiés pour revue (PR #62). Affichage des articles sans solde à zéro confirmé par l’utilisateur. Limite temporaire d’approbation résolue ; recette complète réussie (132 tests / 1 908 assertions + 4 validations OpenAPI).

- 18 octobre 2026 : PR #61 et #62 intégrées à main. STK-02 développé et vérifié pour revue : moteur interne, événements durables, concurrence réelle et atomicité. Recette complète : 146 tests / 2 173 assertions + 4 validations OpenAPI.

- 18 octobre 2026 : PR #63 intégrée à main. STK-03 développé et vérifié pour revue : formulaire et API d’entrée, scénario 5 + 10 = 15, permissions et doubles envois. Recette : 155 tests / 2 290 assertions + 4 validations OpenAPI.
- 18 octobre 2026 : STK-03 intégré (PR #64). STK-04 livré pour revue : consommations pour soi ou tiers autorisé, confirmation personnelle sans fuite de stock, 167 tests / 2 432 assertions et quatre validations OpenAPI.
- 18 octobre 2026 : choix utilisateur STK-05 : saisir directement la quantité correcte. STK-04 intégré (PR #65) ; STK-05 livré pour revue avec ajustements signés, corrections atomiques liées et migration `Version20261018223000`. 185 tests / 2 653 assertions et quatre validations OpenAPI réussis.
- 19 octobre 2026 : STK-05 intégré (PR #66, fusion du 18 octobre). STK-06 livré pour revue : transferts atomiques, confirmation commune sous double périmètre, 199 tests / 2 909 assertions et quatre validations OpenAPI réussis. Aucun mouvement local de démonstration.
- 19 octobre 2026 : STK-06 intégré (PR #67). STK-07 livré pour revue : retours liés et bornés, propriété personnelle sans affectation, verrou partagé avec corrections, 214 tests / 3 149 assertions et quatre validations OpenAPI réussis. Aucun mouvement local de démonstration.
- 20 octobre 2026 : publication de STK-07 pour revue dans la PR #68 ; recette complète du 19 octobre (214 tests / 3 149 assertions).

- 20 octobre 2026 : STK-07 intégré (PR #68). STK-08 livré pour revue : historique filtrable, détail immuable et transferts partiellement visibles avec masquage avant filtrage.

- 20 octobre 2026 : STK-08 intégré (PR #69). INV-01 démarré localement : brouillons, cycle de vie, annulation tracée, protections de référence et écrans. Arbitrage confirmé : inclure tous les articles actifs et les articles désactivés ayant un stock positif dans le magasin.

- 20 octobre 2026 : INV-01 livré pour revue. Référence conforme à l’arbitrage, gel transactionnel, annulation tracée ; 232 tests / 3 394 assertions et quatre validations OpenAPI réussis. Saisie et clôture dans INV-02/03.

- 20 octobre 2026 : INV-01 intégré (PR #70). INV-02 livré pour revue : comptages versionnés, écarts exacts, audit et soumission ; 240 tests / 3 520 assertions et quatre validations OpenAPI réussis.

- 20 octobre 2026 : INV-02 intégré (PR #71). INV-03 livré pour revue : clôture atomique et ajustements traçables, REC-10, 249 tests / 3 660 assertions et quatre validations OpenAPI réussis. Aucun inventaire de démonstration créé.

- 20 octobre 2026 : MAIL-01 livré pour revue. SMTP et modèles prêts pour les prochains producteurs métier ; aucune notification réelle émise. 270 tests PHP / 3 870 assertions et quatre validations OpenAPI.

- 21 octobre 2026 : ALT-01 et MAIL-01 intégrés (PR #73/#74). ALT-02 livré pour revue : cycle atomique des alertes et notifications persistantes, 283 tests PHP / 3 981 assertions et quatre validations OpenAPI. Aucun ajout de démonstration aux données réelles.

- 21 octobre 2026 : ALT-02 intégré (PR #75). ALT-03 livré pour revue : écran et préférences des destinataires, choix utilisateur personnalisable, 297 tests PHP / 4 099 assertions et quatre validations OpenAPI. Aucun ajout de démonstration aux données réelles.

- 21 octobre 2026 : CON-01 intégré (PR #79). STAT-01 livré pour revue : classements distincts, évolutions et répartitions filtrées selon les droits. Retours à leur date réelle confirmé par l’utilisateur. Recette complète : 350 tests PHP / 4 548 assertions et quatre validations OpenAPI ; contrôles visuels ordinateur et téléphone réussis. [Validation](docs/validation-stat01.md).
- Livraison STAT-01 : [PR #80](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/80), basée sur main après intégration de CON-01. Issue #31 ouverte jusqu’à fusion.

- 21 octobre 2026 : STAT-02 livré pour revue : tableau de bord réel, indicateurs de stock et d’activité, alertes par gravité, vue personnelle et liens filtrés. Ruptures et sous-seuils comptés par article et magasin, conformément au choix confirmé par l’utilisateur. Recette complète : 359 tests PHP / 4 669 assertions et quatre validations OpenAPI ; contrôles ordinateur et téléphone réussis. [Guide](docs/tableau-de-bord.md), [validation](docs/validation-stat02.md).
- Livraison STAT-02 : [PR #81](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/81), dépendante de la PR #80. Issue #32 ouverte jusqu’à fusion.

- 21 octobre 2026 : ADM-01 livré pour revue : journal paginé et filtrable, périmètres admin/gestionnaire, utilisateur refusé, contexte public typé et masquage des acteurs/cibles de mouvements partiellement visibles. Recette complète : 368 tests PHP / 4 797 assertions et quatre validations OpenAPI ; contrôles ordinateur et téléphone réussis. Aucun audit métier de démonstration ajouté. [Guide](docs/journal-audit.md), [validation](docs/validation-adm01.md).
- Livraison ADM-01 : [PR #82](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/pull/82), dépendante de la PR #81. Issue #33 ouverte jusqu’à fusion.

- 22 octobre 2026 : RGPD-01 développé et validé sur données fictives : conservation par action, dossiers ouverts, comptes désactivés, chaînes de corrections, procédure opérateur et verrou de restauration. 400 tests / 5 053 assertions ; aucun effacement sur les données existantes.

## Demande suivante

- CAT-02 : l’exploitant a validé la suppression dans l’aperçu local. Réservée aux administrateurs/gestionnaires, elle masque l’article même avec du stock et conserve les quantités et historiques ([#102](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/102)).

## Maquette des évolutions — 13 novembre 2026

Demandes regroupées dans [le cadrage de la maquette](docs/maquette-evolutions.md). Création directe par les gestionnaires et retours sans consommation préalable autorisés pour tous les rôles confirmés. Compléter les précisions une par une ; validation de la maquette complète avant publication et production.

- 13 novembre 2026 : maquette locale des issues #114 à #123 en cours de vérification. Création gestionnaire, suppression définitive avec confirmation, scan ajustement, retour sans origine, commande par magasin, outillage CA individualisé et tourets en mètres entiers développés. Navigation utilisateur réduite, compteur après sortie et export manuel retirés. Migration locale 25. Aucune publication de code ni mise en production. Le fichier Excel existant sera étudié en dernière étape après son transfert depuis le PC.

- 13 novembre 2026 : maquette disponible localement sur http://127.0.0.1:18791 ; recette générale réussie (505 tests PHP / 6 087 assertions, quatre validations OpenAPI, 920 requêtes HTTP et aucun écart de stock), puis 37 tests ciblés réussis sur les dernières protections. Sauvegarde/restauration et affichage mobile vérifiés. Voir [la validation](docs/validation-maquette.md). En attente de l’essai utilisateur ; publication et production non effectuées. Excel existant toujours différé à la dernière étape.

- 13 novembre 2026 : OUT-01 ajusté à la demande de l’exploitant : un bouton « Rendre les outils » par personne et magasin restitue tout en une seule opération. Maquette locale seulement.

- 13 novembre 2026 : RET-03 unifié dans le formulaire « Retour », sans bouton séparé pour les dépôts sans sortie. Allocation automatique des consommations existantes et réintégration du surplus dans la même transaction ; maquette locale uniquement.

- 13 novembre 2026 : l’exploitant valide la maquette complète et autorise sa mise en production. Préparation de la livraison contrôlée sur une branche dédiée, sans données de démonstration ni secrets. Excel existant différé.

- 16 novembre 2026 : UI-06 ([#125](https://github.com/wwwy44c4mf-cpu/Gestion-Stock/issues/125)) préparé dans la maquette locale. Accès direct à la suppression définitive d’un article désactivé depuis les stocks, sans réactivation, avec les avertissements et permissions existants. Recette ciblée : 15 tests / 110 assertions, stocks cohérents après suppression et autre article conservé. Aucune migration ni modification de production. Voir [la validation](docs/validation-ui06.md).

- 16 novembre 2026 : CAT-04 #126, UI-07 #127 et AUTH-05 #128 préparés dans la maquette. Magasin sélectionné : articles déjà utilisés ou configurés, y compris à zéro ; réglage Curatif Antennaire pour masquer outils/tourets du magasin Conso ; utilisateurs et gestionnaires limités aux magasins attribués, administrateurs sur tous les magasins. Réponses confirmées : conserver les zéros et garder le périmètre global administrateur. Recette générale 515 tests / 6 198 assertions et 920 requêtes sans écart, puis 33 tests ciblés sur les derniers sélecteurs. Choix sur les formulaires confirmé : sorties et ajustements limités au magasin, transferts au départ ; entrées et retours sur le catalogue complet. Validation de la maquette attendue avant production. Voir [la recette](docs/validation-magasins-articles.md). Aucun travail repris sur le fichier Excel en attente de clarification du doublon.

- 16 novembre 2026 : filtrage des formulaires confirmé et intégré à la maquette. Recette finale : 516 tests PHP / 6 216 assertions, quatre contrôles OpenAPI, 920 requêtes HTTP, aucun stock négatif ni écart de rapprochement. Listes dynamiques, références à zéro, onglets CA et affectations vérifiés au navigateur en 375 et 1 280 pixels. Maquette en attente de validation utilisateur ; aucun code publié ni déploiement de ces évolutions.

- 16 novembre 2026 : l’exploitant valide la maquette et autorise la mise en production des issues #125 à #128. Livraison préparée depuis le commit installé 99cbb3b ; aucune migration supplémentaire, image de base à conserver. Installation Portainer à effectuer après sauvegarde récente hors serveur.

- 16 novembre 2026 : version f65ea02f déployée par l’exploitant, services healthy et initialize/setup terminés avec succès. Nouvelle demande STK-07 (#130) : retirer une référence d’un seul magasin à zéro, administrateurs et gestionnaires autorisés, catalogue/autres magasins/historique conservés. Développement et recette en maquette uniquement ; voir docs/retrait-article-magasin.md.

- 16 novembre 2026 : STK-07 prêt en maquette. Recette générale 518 tests / 6 242 assertions et 920 requêtes sans écart ; contrôles ciblés des permissions et des inventaires, puis parcours mobile et refus technicien vérifiés. Exemple DEMO-RETRAIT à zéro dans Blaise Pascal CA. Aucune publication de code ni modification de production pour ce lot.

- 16 novembre 2026 : l’exploitant valide STK-07 et autorise sa mise en production. Publication depuis f65ea02f et contrôles de livraison en cours ; nouvelle migration Version20261116010000, image PostgreSQL conservée.

- 20 novembre 2026 : nouvel essai iPhone/Brave réussi, incident caméra non reproduit et aucun correctif caméra déployé. MAG-03 #132 et NOT-04 #133 préparés en maquette : codes de magasins modifiables par les administrateurs, référence et nom obligatoires dans les alertes (objet, texte, HTML et récapitulatif). Tests en cours ; aucune publication de code ni production pour ce lot.

- 20 novembre 2026 : MAG-03 et NOT-04 prêts en maquette. Recette 520 tests / 6 281 assertions et 920 requêtes, stocks cohérents. Parcours mobile et trois aperçus de mails validés automatiquement. Validation utilisateur attendue avant publication et production.

- 21 novembre 2026 : l’exploitant valide les codes de magasins modifiables et les trois aperçus de mails, puis autorise la production de MAG-03 / NOT-04 (#132, #133). Livraison préparée depuis 97626c5237bf7fe2678f377a9bb46d02d16c5665, sans migration et sans changement d’image de base. Installation Portainer à confirmer après les contrôles de livraison.

- 30 novembre 2026 : nouveau lot demandé et précisé une question à la fois. Issues #135 à #140 créées. Réutilisation des identifiants supprimés avec historique conservé ; tourets indépendants par magasin ; création multi-magasins ; édition directe gestionnaire avec effet global accepté ; catalogue gestionnaire limité aux affectations ; générateur QR pour administrateurs et gestionnaires, réimpression A4. Développement et recette en maquette uniquement. Voir docs/maquette-magasins-qr.md.

- 30 novembre 2026 : maquette complète #135 à #140 prête pour validation locale sur http://127.0.0.1:18793. Recette 525 tests / 6 308 assertions, 22 tests JavaScript, 920 requêtes sans écart ; droits et derniers masquages contrôlés séparément. Affectations multiples, gestionnaire, tourets et QR testés au navigateur. Planches A4 rendues et inspectées, étiquettes entières sur chaque page et cas des noms longs vérifié. Aucun code publié ni changement de production pour ce lot.

- 30 novembre 2026 : l’exploitant autorise la mise en production du lot #135 à #140. Préparation de la branche dédiée depuis a5fb9155, avec migration 27 et conservation de l’image PostgreSQL actuelle. Contrôles GitHub et installation serveur à suivre.
