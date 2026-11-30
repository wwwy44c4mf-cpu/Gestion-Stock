# Suppression des articles — CAT-02

La suppression est réservée aux administrateurs et gestionnaires. Les gestionnaires conservent leur fonctionnement par propositions pour les créations et modifications ; ce nouveau droit ne leur donne pas accès à la modification administrative du catalogue.

Depuis Articles, utiliser **Supprimer**, ou ouvrir la fiche puis **Supprimer l’article**. La page de confirmation décrit les effets et permet d’annuler. Une consultation ne modifie rien ; la confirmation exige un jeton CSRF et la version courante de l’article.

L’article est retiré des listes courantes du catalogue et des stocks, même s’il reste du stock. Les quantités et historiques restent liés à son ancien identifiant et consultables par les écrans historiques autorisés. Les retours ou ajustements historiques restent soumis aux droits existants ; les nouvelles entrées, consommations et transferts sont refusés puisqu’il est inactif. Depuis la décision du 30 novembre 2026, les références et codes-barres sont libérés pour de nouvelles fiches. Les anciens QR générés pour la fiche supprimée deviennent introuvables et ne désignent jamais son remplaçant.

Cette suppression se distingue de la désactivation existante : la réactivation d’une catégorie ne réaffiche pas les articles supprimés. Une modification ou une proposition ne peut pas réactiver un article supprimé. Aucun effacement physique ni remise à zéro du stock n’est effectué, y compris pour un article sans mouvement. La référence peut être réutilisée sur une nouvelle fiche, sans lui transférer les stocks ou historiques antérieurs.

L’API `DELETE /api/v1/articles/{id}` reçoit `{ "version": 1 }` et retourne la fiche avec `deleted_at` renseigné. Le rejeu sur un article déjà supprimé est sans nouvelle mutation ni trace d’audit supplémentaire. Une version périmée d’un article encore présent est refusée. La suppression écrit `article.deleted` dans l’audit et utilise les mêmes verrous que l’administration pour se sérialiser avec les mouvements de stock.

La migration `Version20261029010000` ajoute uniquement la date de suppression et la contrainte interdisant qu’un article supprimé soit actif. Elle ne supprime ni ne convertit les données existantes. Le retour de schéma est refusé si des articles supprimés sont présents, afin de ne pas perdre cet état.

La nouvelle interface est d’abord à vérifier sur l’aperçu local contenant uniquement des données fictives. La recette ne vaut pas installation sur le serveur réel. Avant installation, conserver une sauvegarde chiffrée récente hors serveur et suivre le déroulement de migration contrôlée du [guide Portainer](installation-portainer.md). La stack Drive est indépendante et ne doit pas être redéployée pour cette modification.

La [suppression définitive des articles](suppression-definitive-articles.md) est accessible aux administrateurs et aux gestionnaires autorisés sur tous les magasins concernés, après avertissement et confirmation. Elle efface les fiches, stocks et historiques ; la suppression habituelle décrite ici continue à conserver les données.
