Salarium — Test technique Développeur Web

Intégration d'une page web depuis une maquette Figma, intégrée dans WordPress via un thème sur mesure, avec un plugin gérant un calculateur de salaire brut/net.


PRÉREQUIS
---------
- PHP 8.x
- WordPress 6.x
- LocalWP (pour l'environnement local)
- Navigateur moderne (Chrome, Firefox, Safari, Edge)


INSTALLATION
------------
1. Cloner le dépôt
2. Installer WordPress via LocalWP
3. Copier le dossier app/public/wp-content/themes/theme_test dans wp-content/themes/
4. Copier le dossier app/public/wp-content/plugins/salary-calculator dans wp-content/plugins/
5. Activer le thème dans Apparence > Thèmes
6. Activer le plugin dans Extensions > Extensions installées
7. Dans Réglages > Permaliens, sélectionner Post name et sauvegarder


ACCÈS À LA PAGE
---------------
La page d'accueil affiche directement le calculateur.
Aucune configuration supplémentaire n'est nécessaire.


UTILISATION DU SHORTCODE
-------------------------
Le calculateur peut être intégré sur n'importe quelle page WordPress via :

    [salary_calculator]


CHOIX TECHNIQUES
----------------
Calcul côté client (JavaScript)
Le calcul brut/net est effectué entièrement en JavaScript. Ce choix évite des
requêtes serveur inutiles pour une opération aussi simple, et offre une
réactivité immédiate à l'utilisateur.

Taux fixes par statut
Plutôt qu'un champ libre pour le taux de charges, le calculateur propose deux
statuts prédéfinis (non-cadre : 22 %, cadre : 25 %). Ce choix améliore
l'expérience utilisateur en évitant une saisie manuelle sujette à erreur,
tout en couvrant les deux cas les plus courants.

Aucune dépendance front-end
Pas de framework JS ni de librairie CSS (hormis Font Awesome pour les icônes).
Le projet repose uniquement sur du HTML/CSS/JS natif.


LIMITATIONS
-----------
- Les taux de cotisations sont des moyennes indicatives et ne remplacent pas
  un calcul officiel.
- La page d'accueil utilise index.php comme template WordPress (pas de page
  statique configurée).
