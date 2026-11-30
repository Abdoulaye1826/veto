# Design system — LE PASTORAL-VET

## Direction artistique

**Clarté clinique** : une interface calme, lisible et dense, fondée sur une grille, une typographie cohérente et des surfaces sobres. La marque utilise un seul vert sapin ; les autres couleurs sont réservées aux états fonctionnels. Aucun dégradé décoratif, emoji, mouvement de translation ou effet de carte flottante.

## Tokens

Les valeurs sont définies dans [`resources/css/tokens.css`](resources/css/tokens.css). Utiliser ces variables, jamais des valeurs de couleur isolées dans les vues.

### Marque

| Token | Valeur | Usage |
|---|---|---|
| `--brand-950` | `#072B27` | Fond de navigation |
| `--brand-900` | `#0B3B36` | Surfaces de marque très foncées |
| `--brand-800` | `#0F4F48` | Survol des actions primaires |
| `--brand-700` | `#146459` | Action primaire, lien actif, focus |
| `--brand-600` | `#1B7A6D` | Variation de marque |
| `--brand-500` | `#2A9585` | Accent court |
| `--brand-100` | `#DCEFEB` | Fond de marque léger |
| `--brand-50` | `#EEF7F5` | Surface de marque très légère |

### Neutres

| Token | Valeur | Usage |
|---|---|---|
| `--gray-950` | `#0F1720` | Contraste le plus fort |
| `--gray-900` | `#18222E` | Texte principal |
| `--gray-700` | `#3B4859` | Texte et contrôles secondaires |
| `--gray-600` | `#556275` | Texte secondaire |
| `--gray-500` | `#748195` | Icônes et éléments non textuels |
| `--gray-300` | `#CBD2DC` | Bordures renforcées |
| `--gray-200` | `#E2E7EE` | Bordures standard |
| `--gray-100` | `#EEF1F5` | Surfaces neutres |
| `--gray-50` | `#F6F8FA` | Fond d'application |
| `--white` | `#FFFFFF` | Surfaces |

### États

| État | Texte | Fond | Bordure |
|---|---|---|---|
| Succès | `#17613F` | `#E6F4EC` | `#B7DEC8` |
| Avertissement | `#8A5A00` | `#FDF3DC` | `#EFD79A` |
| Erreur | `#A12A1F` | `#FCE9E7` | `#F1BDB7` |
| Information | `#1F4F8F` | `#E8F0FA` | `#BCD3EE` |
| Neutre | `#3B4859` | `#EEF1F5` | `#CBD2DC` |

Chaque état doit conserver son libellé et ne jamais être indiqué par la couleur seule.

### Contrastes vérifiés

Ratios calculés selon la luminance relative WCAG :

| Premier plan / fond | Ratio |
|---|---:|
| Marque `#146459` / blanc | 7,01:1 |
| Texte secondaire `#556275` / blanc | 6,19:1 |
| Blanc / navigation `#072B27` | 15,17:1 |
| Succès | 6,57:1 |
| Avertissement | 5,37:1 |
| Erreur | 6,26:1 |
| Information | 7,10:1 |
| Neutre | 8,21:1 |

Ces ratios couvrent les combinaisons listées, pas tous les états interactifs. Les composants et leurs états de survol/focus doivent être vérifiés avant la généralisation.

## Typographie, nombres et rythme

- Texte : IBM Plex Sans, graisses 400, 500 et 600, installée localement.
- Références et identifiants : IBM Plex Mono.
- Échelle : 12, 13, 14, 15, 18, 22, 28 et 36 px.
- Interligne : 1,5 pour le texte courant, 1,25 pour les titres.
- Nombres de tableaux et montants : `font-variant-numeric: tabular-nums`, alignés à droite.
- Espacement : grille de 4 px — 4, 8, 12, 16, 24, 32, 48, 64 px.
- Rayons : 6 px pour contrôles/boutons/badges ; 10 px pour cartes/modales.
- Ombres : carte `0 1px 2px rgba(15, 23, 32, .06)` ; menu/modale `0 8px 24px rgba(15, 23, 32, .12)`.
- Contenu : largeur maximale 1440 px, gouttière 32 px desktop et 16 px mobile.
- Mouvement : transitions de 120 à 160 ms sur les propriétés de couleur et d'ombre ; pas de translation ni d'animation d'entrée. `prefers-reduced-motion` est pris en charge.

## Composants Blade

Les composants anonymes sont dans `resources/views/components/` :

| Composant | Contrat |
|---|---|
| `x-page-header` | Titre, description facultative, fil d'Ariane et slot `actions` |
| `x-card` | Surface avec titre/description facultatifs, slots `header`, `actions`, `footer`, option `flush` |
| `x-stat-card` | Libellé, valeur tabulaire, note, icône et variation facultatives |
| `x-filter-bar` | Formulaire GET par défaut, grille repliée sur mobile |
| `x-table` | Table sémantique avec zone de défilement horizontal |
| `x-badge` | Variantes `success`, `warning`, `danger`, `info`, `neutral` |
| `x-button` | Variantes `primary`, `secondary`, `tertiary`, `danger`; tailles `md` et `sm`, chargement/désactivation |
| `x-form-group` | Libellé, obligatoire, aide et erreur liée au champ |
| `x-form-section` | Groupe de champs avec titre et description |
| `x-input`, `x-select`, `x-textarea`, `x-checkbox` | Champs localisés avec état d’erreur et associations accessibles |
| `x-empty-state` | Icône, titre, description et action facultative |
| `x-avatar` | Initiales sur surface neutre |
| `x-description-list` | Tableau `items` de paires `label` / `value` |
| `x-modal` | Boîte de dialogue Bootstrap locale avec slots de contenu et pied |
| `x-tabs` | Navigation d’ancrage sous forme d’onglets pour une fiche |

Exemple :

```blade
<x-page-header title="Clients" description="Coordonnées et suivi des propriétaires">
    <x-slot:actions>
        <x-button :href="route('clients.create')" icon="bi-plus-lg">Nouveau client</x-button>
    </x-slot:actions>
</x-page-header>

<x-card title="Coordonnées">
    <x-description-list :items="[
        ['label' => 'Téléphone', 'value' => $client->telephone],
        ['label' => 'Email', 'value' => $client->email],
    ]" />
</x-card>

<x-input id="telephone" name="telephone" label="Téléphone" :value="old('telephone')" required />
```

## Architecture

- `resources/css/app.css` : point d'entrée ; importe polices, Bootstrap local, tokens, base, layout, composants, pages et impression.
- `resources/css/tokens.css` : seule source des valeurs de palette et des tokens globaux.
- `resources/css/components/` : styles partagés des composants.
- `resources/css/pages/` : adaptations spécifiques de page et couche de compatibilité `legacy.css` pour les écrans historiques harmonisés avec les tokens.
- `resources/js/app.js` : Bootstrap JS, Chart.js 4.x, navigation responsive, lien actif et alertes flash.
- `vite.config.js` : entrées Vite `resources/css/app.css` et `resources/js/app.js`.

Les dépendances front-end sont déclarées dans `package.json` et verrouillées par `package-lock.json`. Aucun CDN ou Google Fonts ne doit être ajouté.

Préparer ou reconstruire les assets avec `npm install` puis `npm run build`. Pendant le développement, `npm run dev` lance le serveur Vite.

## Correspondance des vues applicatives

| Vue(s) existante(s) | Patron cible | Composants / traitement |
|---|---|---|
| `layouts/app.blade.php` | Shell authentifié | Sidebar desktop, tiroir mobile, en-tête mobile, flash, lien d’évitement |
| `auth/login.blade.php` | Connexion autonome | `x-form-group`, `x-button`, layout localisé et responsive |
| `dashboard.blade.php`, `admin/dashboard.blade.php` | Tableau de bord | `x-page-header`, `x-stat-card`, `x-card`, Chart.js 4 partagé, alertes sémantiques |
| `clients/index.blade.php` | Liste + filtres | `x-page-header`, `x-stat-card`, `x-filter-bar`, `x-table`, `x-badge`, `x-empty-state` |
| `clients/create.blade.php`, `clients/edit.blade.php` | Formulaire client | `x-page-header`, `x-card`, `x-form-section`, `x-form-group`, `x-button`; partial commun à évaluer |
| `clients/show.blade.php` | Fiche client | `x-page-header`, `x-card`, `x-avatar`, `x-description-list`, `x-badge` |
| `patients/index.blade.php`, `patients/show.blade.php` | Liste et fiche patient | Patron de liste/table ; fiche et données de suivi en cartes/sections |
| `patients/create.blade.php`, `patients/edit.blade.php` | Formulaire patient | Sections et champs partagés ; conserver le choix du propriétaire et les noms de champs |
| `consultations/index.blade.php`, `consultations/show.blade.php` | Liste et fiche consultation | Patron de table ; fiche structurée et lien vers facturation |
| `consultations/create.blade.php`, `consultations/edit.blade.php` | Formulaire consultation | Sections/champs partagés ; conserver les sélections patient et les éventuels scripts |
| `factures/index.blade.php`, `factures/show.blade.php` | Liste et fiche facture | Table, badges d’état, résumé de paiement, actions PDF/e-mail |
| `factures/create.blade.php`, `factures/edit.blade.php` | Formulaire facture | Sections/champs partagés ; conserver l’édition dynamique des lignes et les modales |
| `firmes/index.blade.php`, `firmes/show.blade.php` | Liste et fiche firme | Patron de table et description-list, couleur commune |
| `firmes/create.blade.php`, `firmes/edit.blade.php` | Formulaire firme | Sections/champs partagés, sans accent rouge propre au module |
| `medicaments/index.blade.php`, `medicaments/show.blade.php` | Liste et fiche médicament | Table, badges de stock/expiration et résumé d’inventaire |
| `medicaments/create.blade.php`, `medicaments/edit.blade.php` | Formulaire médicament | Sections/champs partagés ; préserver dates, stock et firme |
| `ordonnances/index.blade.php`, `ordonnances/show.blade.php` | Liste et fiche ordonnance | Table, états métier, détail et actions PDF/e-mail |
| `ordonnances/create.blade.php`, `ordonnances/edit.blade.php`, `ordonnances/_medicaments_edit.blade.php` | Formulaire ordonnance | Sections/champs partagés ; conserver le formulaire dynamique de médicaments |
| `users/index.blade.php`, `users/create.blade.php`, `users/edit.blade.php`, `users/show.blade.php` | Administration des utilisateurs | Table et formulaire communs ; préserver rôles, activation et indicateur de mot de passe |
| `medicament_prelevements/index.blade.php` | Liste et actions d’inventaire | `x-page-header`, filtres/table/badges ; actions de prélèvement conservées |
| `recherche/index.blade.php` | Recherche globale | Champ de recherche prioritaire, résultats groupés et états vides |
| `printables/facture.blade.php`, `printables/ordonnance.blade.php` | Documents A4 | CSS Dompdf embarqué conservé comme exception, présentation et palette unifiées |

**Pilote et harmonisation réalisés :** shell, connexion, tableaux de bord général et administration, recherche, clients, patients, consultations, ordonnances, factures, médicaments, prélèvements, firmes et utilisateurs. Les anciens styles propres aux vues ont été retirés au profit de `legacy.css` et des tokens communs ; routes, champs, états métier et scripts des formulaires ont été conservés. Les documents Dompdf restent autonomes avec leurs styles d’impression. La page `/design-system` présente les composants et n’est enregistrée qu’en environnement local.

## Règles de contribution

1. Utiliser les composants communs avant d'ajouter un motif spécifique.
2. N'inscrire aucune couleur, ombre, rayon, typographie ou espacement de marque directement dans une vue ; ajouter un token si nécessaire.
3. Ne pas ajouter de `style=""` ou de bloc `<style>` dans une vue web. Le CSS Dompdf embarqué reste une exception documentée.
4. Préserver noms de routes, champs, IDs et contrats Blade lors d'une refonte.
5. Les icônes complètent le texte ; les actions icon-only ont un nom accessible et une infobulle.
6. Vérifier clavier, focus, contraste, mouvement réduit et largeurs 360, 768, 1024 et 1440 px.
7. Ajouter les variantes sémantiques aux composants ; ne pas coder une couleur d'état propre à un module.

## Périmètre de la première livraison

Les écrans opérationnels listés ci-dessus partagent maintenant la même base visuelle. La bibliothèque de composants Blade reste disponible pour les évolutions futures ; les vues documentaires imprimables conservent leur présentation autonome.
