# Maquette : magasins, catalogue et étiquettes QR

Demandes et décisions du 30 novembre 2026, issues #135 à #140. Production de référence : a5fb9155559dfda1cd69391df603ccdca1c3d07c. Maquette à valider avant publication du code et mise en production.

## Décisions confirmées

- Libérer les noms/codes de magasins et les références d’articles après suppression, sans devoir effacer les historiques. Les magasins doivent toujours être vidés et leurs inventaires et prêts clôturés avant suppression. Une nouvelle création reste un objet distinct, avec son propre identifiant et ses propres stocks.
- Tourets : mêmes règles en Réseau et Curatif Antennaire, mais exemplaires et longueurs propres à chaque magasin. Réglage Tourets de câble à la création et modification du magasin, indépendant de l’outillage CA. Les réglages existants sont préservés lors de la migration.
- Cases à cocher pour affecter un nouvel article à plusieurs magasins, avec association à zéro et sans casage obligatoire. Les gestionnaires ne peuvent sélectionner que leurs magasins actifs attribués ; toute sélection forgée est refusée et la création est annulée intégralement.
- Les gestionnaires peuvent modifier directement la fiche commune d’un article de leurs magasins. L’effet sur les autres magasins est accepté. Les catégories restent administrées exclusivement par les administrateurs ; les versions de fiche protègent des modifications concurrentes.
- En mode Tous mes magasins, catalogue et stocks des gestionnaires ne montrent que les références associées aux magasins actuellement attribués, y compris à zéro. Les lectures directes du catalogue et les sélecteurs de gestion sont filtrés aussi. Les historiques locaux déjà autorisés restent consultables.
- Générateur QR pour administrateurs ET gestionnaires : choix des références et du nombre d’exemplaires, planches A4 à découper, référence et nom lisibles. Même QR par article, réimprimable à volonté. Les gestionnaires restent limités à leurs articles autorisés. L’accès est proposé dans Articles et sur la fiche après création ; l’administration dispose aussi d’un raccourci.

## Identité et sécurité

La référence commerciale peut être réutilisée après suppression ; les mouvements restent liés à leur ancien identifiant. Les codes-barres d’un article supprimé sont libérés. Les QR internes sont liés à l’identifiant de l’article et non à sa référence réutilisable : un ancien QR supprimé ne redirige jamais vers un nouvel article. La génération et l’impression n’enregistrent aucun mouvement de stock.

Le code QR est produit localement avec la dépendance ZXing déjà livrée et verrouillée, sans service externe ni téléchargement à l’exécution. Le lecteur et le générateur sont reconstruits depuis frontend/scanner.js. Les imports portent une empreinte de contenu. Des tests décodent les étiquettes générées avec le lecteur réellement livré.

Migration : Version20261130010000 (27 migrations au total). Les index uniques ne réservent plus les identifiants supprimés, les anciens rattachements de codes scannés sont nettoyés et reels_enabled est ajouté. Le retour arrière est refusé si des identifiants ont été réutilisés ou si des réglages indépendants seraient perdus. Pas de destruction d’historique ni de mise à zéro automatique.

## Maquette locale

Adresse : http://127.0.0.1:18793. Données fictives uniquement, sans envoi réel de courriel. Comptes admin@example.test, manager-a@example.test (Réseau), manager-b@example.test (CA), mot de passe commun de recette QA-fixture-only-2026!.

Les références DEMO-RESEAU et DEMO-CA distinguent les magasins. DEMO-PARTAGE et DEMO-CABLE sont associés aux deux. Un touret RESEAU-001 et un touret CA-001 ont chacun 500 mètres. WEB-MULTI-NOV30 est l’exemple créé par le parcours navigateur, associé à zéro aux deux magasins et modifié via la fiche du gestionnaire.

Aucun changement en production pour ce lot. La validation de la maquette complète est attendue avant toute livraison.

## Validation de la maquette

Recette générale : 525 tests PHP / 6 308 assertions, quatre validations OpenAPI et 920 requêtes HTTP à cinq sessions ; aucun stock négatif ni écart de rapprochement. Rapport : var/qa/20261130T150608Z-55134. Contrôles complémentaires des dernières règles de catalogue, tableau de bord et stocks : 49 tests / 564 assertions ; suppression avec stocks historiques conservés et anciennes lignes masquées : 45 tests / 541 assertions. Lecture caméra et QR : 22 tests JavaScript réussis.

Le navigateur vérifie création multi-magasins, refus de lecture d’une référence étrangère, modification partagée par un gestionnaire, indépendance de l’option tourets et génération de 16 QR effectivement décodés. PDF A4 rendu visuellement après correction : aucun QR tronqué, pas de navigation imprimée, 12 étiquettes sur la première page et 4 sur la seconde pour cet exemple. Une référence de 80 caractères et un nom de 160 caractères sont entièrement conservés dans une étiquette ajustée à leur longueur. Les essais de navigateur et PDF ne remplacent pas un scan sur les smartphones physiques.

## Livraison autorisée

L’exploitant valide la maquette complète et autorise la production le 30 novembre 2026. Publication depuis la version installée a5fb9155559dfda1cd69391df603ccdca1c3d07c. La migration Version20261130010000 porte le schéma à 27 versions ; conserver DATABASE_RELEASE_ID à 99cbb3b54fa0cb98b43f3f71541a86a5d2322dc3. Une sauvegarde chiffrée récente et sa copie hors serveur précèdent le déploiement Portainer ; suspendre les services web, worker et scheduler avant migration. L’installation réelle et les essais serveur restent à confirmer après les contrôles GitHub.
