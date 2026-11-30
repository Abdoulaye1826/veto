# Rapport du design actuel

**Projet :** Elevage Service  
**Date du relevé :** 22 novembre 2026  
**Périmètre :** vues Blade, styles, scripts et ressources visuelles présents dans le projet.  
**Objet :** établir l'état de référence avant une refonte. Ce document décrit l'existant ; il ne constitue pas encore une nouvelle direction artistique.

## 1. Synthèse

L'interface actuelle est un back-office de gestion vétérinaire construit autour de Bootstrap 5.3.2. Les écrans authentifiés partagent une barre latérale fixe, un fond gris clair et des composants blancs avec ombres légères. La palette dominante mélange le bleu Bootstrap et le turquoise, avec du jaune, du vert, du rouge et du violet pour les accents et états.

Le design a été enrichi au fil des pages : les listes, formulaires, fiches et tableaux de bord possèdent souvent leur propre bloc CSS directement dans leur vue Blade. Le relevé compte **41 vues Blade et 39 blocs `<style>`**. Cela donne des pages assez travaillées individuellement, mais pas un système visuel centralisé : les mêmes motifs sont répétés et certains détails divergent d'un module à l'autre.

## 2. Socle technique visuel

- **Mise en page et composants :** Bootstrap 5.3.2, chargé depuis jsDelivr.
- **Icônes :** Bootstrap Icons 1.11.1, également chargé depuis jsDelivr.
- **Police de l'application authentifiée :** Inter, chargée depuis Google Fonts.
- **Graphiques :** Chart.js chargé depuis jsDelivr dans les tableaux de bord. Le tableau de bord général charge la version 4.4.1 ; le tableau de bord d'administration charge la version 3.9.1.
- **CSS :** règles globales dans le layout, complétées par des styles en ligne dans les vues ; aucun fichier CSS d'application distinct n'a été repéré sous `resources` ou `public`.
- **JavaScript visuel :** Bootstrap pour les interactions usuelles, logique de navigation/alertes dans le layout et configuration des graphiques dans les vues de tableau de bord.
- **Ressources de marque :** les variantes SVG couleur/blanche et PNG fournies dans `public/images/elevage-service/`, avec le PNG 512 px utilisé par Dompdf.

Les dépendances de styles, d'icônes, de police et de graphiques sont référencées en externe. Leur rendu dépend donc de la disponibilité de ces CDN et de Google Fonts.

## 3. Identité visuelle observée

### Palette

Les couleurs hexadécimales les plus répétées dans les vues sont :

| Couleur | Occurrences relevées | Usage observé |
|---|---:|---|
| `#0D6EFD` | 205 | Bleu principal Bootstrap : liens, focus, boutons, graphiques et accents |
| `#6C757D` | 163 | Texte secondaire, actions neutres et métadonnées |
| `#20C997` | 158 | Turquoise : dégradés, accents, valeurs et éléments de marque |
| `#FFC107` | 130 | Jaune : alertes, médicaments et certains états/actions |
| `#F8F9FA` | 112 | Fond général, surfaces neutres et survols |
| `#DC3545` | 105 | Erreurs, suppression et états critiques |
| `#212529` | 93 | Texte principal |
| `#6F42C1` | 67 | Accent violet, notamment sur les ordonnances |
| `#198754` | 54 | Vert de succès |

Les occurrences sont comptées dans le contenu des vues, et non comme un inventaire de couleurs uniques. Des couleurs complémentaires apparaissent aussi, par exemple `#E74C3C`, `#6610F2` et `#FF9800`.

Le motif le plus fréquent est un **dégradé turquoise → bleu** (`#20C997` vers `#0D6EFD`) sur les bandeaux de page. Toutefois, certains formulaires, actions et documents réutilisent des accents différents : jaune/orange pour certains écrans de factures et médicaments, rouge pour certains écrans de firmes, violet pour les ordonnances et le tableau de bord administratif.

### Typographie et iconographie

- Inter est appliquée globalement dans le layout authentifié.
- L'écran de connexion utilise Segoe UI.
- Les valeurs numériques du tableau de bord administratif utilisent aussi Courier New.
- Les documents imprimables utilisent DejaVu Sans avec des polices de repli.
- Bootstrap Icons est l'iconographie dominante ; des émojis sont également employés dans des titres et textes de certains écrans.

## 4. Structure de l'application et navigation

### Espace authentifié

Le layout [`resources/views/layouts/app.blade.php`](resources/views/layouts/app.blade.php) fournit le cadre commun :

- barre latérale verticale fixe de **260 px** sur grand écran ;
- logo et nom **Elevage Service** en tête ;
- navigation regroupée en **Gestion**, **Inventaire** et **Administration** ;
- accès à l'utilisateur connecté, rôle et déconnexion en bas de la barre ;
- contenu principal sur fond `#F8F9FA` ;
- alertes de succès/erreur affichées en haut du contenu et fermées automatiquement après cinq secondes.

Les liens actifs sont détectés côté navigateur à partir de l'URL courante. Sur écran étroit, le layout transforme la barre latérale en navigation pleine largeur empilée ; elle reste déployée et ne dispose pas d'un bouton de repli dans le code relevé.

### Écran de connexion

La vue [`resources/views/auth/login.blade.php`](resources/views/auth/login.blade.php) est autonome, sans barre latérale. Elle présente une carte blanche en deux colonnes : visuel de marque à gauche avec image et voile bleu, formulaire à droite. Le panneau visuel est masqué sous 768 px. L'écran utilise le fond `bg.png`, le logo, des champs avec icônes et un bouton de connexion pleine largeur.

## 5. Motifs des principaux écrans

### Listes et recherche

Les pages de liste des modules reprennent généralement :

1. un bandeau de titre en dégradé avec une action principale ;
2. un panneau de filtres blancs ;
3. une carte contenant un tableau responsive ;
4. des badges d'état, données de contact ou métadonnées ;
5. des boutons d'action compacts avec icônes ;
6. un état vide lorsqu'aucun résultat n'est présent.

La vue [`resources/views/clients/index.blade.php`](resources/views/clients/index.blade.php) illustre ce motif. La recherche globale, [`resources/views/recherche/index.blade.php`](resources/views/recherche/index.blade.php), utilise plutôt une grande zone de saisie centrale et des cartes par catégories de résultats.

### Création et modification

Les formulaires sont présentés dans une carte blanche avec un bandeau de retour/titre, des sections, des libellés, des icônes et des contrôles Bootstrap. Les champs obligatoires, erreurs, boutons de validation et d'annulation sont traités directement dans les vues. Les pages de création et de modification sont proches, mais leur style est souvent redéfini séparément.

### Fiches de détail

Les pages de détail utilisent généralement un bandeau coloré avec le nom de l'entité, parfois un avatar composé d'une initiale, ainsi que des actions principales. Les informations sont ensuite regroupées dans des cartes et peuvent être complétées par des tables associées (par exemple les patients d'un client ou les lignes d'une facture).

### Tableaux de bord

- Le tableau de bord général (`resources/views/dashboard.blade.php`) combine des indicateurs quotidiens, les valeurs des prélèvements, le chiffre d'affaires, des alertes de stock/expiration et plusieurs graphiques (types de consultation, chiffre d'affaires journalier et répartition régionale).
- Le tableau de bord d'administration (`resources/views/admin/dashboard.blade.php`) utilise une présentation plus dense : sections financières et métriques, cartes KPI, graphiques et actions rapides. Il a sa propre identité, avec notamment le violet et plusieurs accents supplémentaires.

Ces deux tableaux de bord ont des styles et des versions de Chart.js distincts.

### Factures et ordonnances imprimables

Les vues `resources/views/printables/facture.blade.php` et `resources/views/printables/ordonnance.blade.php` sont des documents autonomes, distincts du layout web :

- structure optimisée pour la page et les tableaux, avec mise en page de type document ;
- informations du cabinet, du client/patient, éléments détaillés et statut ;
- facture accentuée en turquoise ;
- ordonnance accentuée en violet ;
- typographie DejaVu Sans, tailles et bordures adaptées à l'impression.

Les fiches web de facture et d'ordonnance incluent également des règles d'impression dans certaines vues.

## 6. Responsive, interactions et mouvement

- Le layout principal adapte la navigation sous 991 px et réduit certains éléments sous 576 px.
- De nombreuses vues de modules déclarent un breakpoint à 768 px ; les tableaux utilisent fréquemment `table-responsive`.
- Bootstrap fournit la grille et les comportements des composants.
- Plusieurs cartes, boutons et lignes réagissent au survol par déplacement, changement d'ombre ou de couleur.
- Des animations d'apparition (fade/slide) sont déclarées dans le layout ou les vues.
- Les graphiques sont configurés comme responsives via Chart.js.

Le responsive est donc présent, mais principalement construit écran par écran. Le comportement mobile de la navigation reste une adaptation en pile, plutôt qu'un menu compact.

## 7. Diagnostic avant refonte

### Éléments à préserver ou à clarifier

- Les parcours métier et leurs groupes de navigation sont déjà lisibles.
- Les listes, formulaires et fiches utilisent des motifs relativement familiers.
- Les statuts, alertes de stock et états de paiement sont mis en évidence.
- Les documents imprimables sont déjà séparés des écrans d'administration.
- Le logo et les ressources visuelles fournissent une base d'identité à conserver ou à remplacer explicitement.

### Sources de dette visuelle et technique

1. **Styles dispersés :** 39 blocs `<style>` sur 41 vues ; règles similaires répétées dans plusieurs fichiers.
2. **Pas de tokens centraux :** couleurs, rayons, ombres, espacements et transitions sont inscrits en dur.
3. **Variations de couleur peu systématiques :** les accents changent selon certaines pages et les états métier ne sont pas toujours traduits par une même règle visuelle.
4. **Typographie hétérogène :** Inter, Segoe UI, Courier New et DejaVu Sans sont employés dans des contextes différents.
5. **Deux dashboards autonomes :** styles, graphiques et dépendances Chart.js ne sont pas uniformes.
6. **Navigation mobile perfectible :** aucune commande de repli n'est visible dans le layout relevé ; le menu reste déroulé.
7. **Dépendances externes :** rendu des polices, icônes, CSS/JS Bootstrap et graphiques dépendant du réseau/CDN.
8. **Animations nombreuses :** certains éléments se déplacent au survol et s'animent à l'affichage ; le respect de `prefers-reduced-motion` n'a pas été repéré.
9. **Vérification d'accessibilité à prévoir :** les contrastes des combinaisons texte/fond, l'usage des couleurs seules pour signifier les états, les focus clavier et les zones tactiles doivent être mesurés pendant la refonte.

## 8. Base recommandée pour la refonte

Avant de redessiner chaque page, il sera utile de fixer un système commun :

1. définir les couleurs de marque et les couleurs sémantiques (succès, avertissement, erreur, information) ;
2. choisir une seule famille typographique, une échelle de titres et des règles pour les montants/valeurs ;
3. établir des tokens d'espacement, rayons, ombres, bordures et états de focus ;
4. concevoir le shell desktop/mobile et la navigation repliable ;
5. définir des composants communs pour les bandeaux, cartes KPI, filtres, tables, badges, formulaires, alertes et états vides ;
6. déplacer les styles répétés vers une feuille commune et limiter le CSS spécifique aux vraies exceptions ;
7. traiter séparément les documents imprimables, avec une identité cohérente mais des contraintes papier explicites ;
8. valider les pages types sur mobile, clavier, contrastes et données longues avant de généraliser aux autres modules.

Cette séquence permet de refondre l'identité sans casser les parcours de gestion qui existent déjà.

## 9. Fichiers de référence

- Layout authentifié : [`resources/views/layouts/app.blade.php`](resources/views/layouts/app.blade.php)
- Connexion : [`resources/views/auth/login.blade.php`](resources/views/auth/login.blade.php)
- Tableau de bord général : [`resources/views/dashboard.blade.php`](resources/views/dashboard.blade.php)
- Tableau de bord administration : [`resources/views/admin/dashboard.blade.php`](resources/views/admin/dashboard.blade.php)
- Exemple de liste : [`resources/views/clients/index.blade.php`](resources/views/clients/index.blade.php)
- Exemple de formulaire : [`resources/views/clients/create.blade.php`](resources/views/clients/create.blade.php)
- Recherche globale : [`resources/views/recherche/index.blade.php`](resources/views/recherche/index.blade.php)
- Facture imprimable : [`resources/views/printables/facture.blade.php`](resources/views/printables/facture.blade.php)
- Ordonnance imprimable : [`resources/views/printables/ordonnance.blade.php`](resources/views/printables/ordonnance.blade.php)
- Ressources visuelles : `public/images/elevage-service/elevage-services.svg` (couleur), `public/images/elevage-service/elevage-services-blanc.svg` (barre latérale), `public/images/elevage-service/elevage-services-512.png` (Dompdf) et `public/images/bg.png`
