# Trecova Companion — extension WordPress

Blocs Gutenberg sur mesure, référencement (SEO), publicité / mesure d'audience (SEA) et
consentement RGPD. Conçue pour le thème Trecova (Trecova Blocks), elle fonctionne avec n'importe
quel thème (les couleurs se rabattent sur des valeurs par défaut).

> Pourquoi une extension et pas le thème ? Voir [ADR-0007](../docs/decisions/0007-blocs-dans-une-extension.md) :
> le contenu construit avec ces blocs survit à un changement de thème.

## Langues

Textes sources en anglais. Les traductions sont distribuées par translate.wordpress.org (paquets de
langue installés automatiquement par WordPress) ; l'extension n'en contient pas.

La traduction française est maintenue dans le dépôt (`languages/`, exclu de l'archive de l'extension).
`scripts/build-zip.sh` en fait une archive séparée, `trecova-companion-fr_FR-<version>.zip`, dont les
fichiers se déposent dans `wp-content/languages/plugins/` (site H2C, en attendant le paquet de langue
officiel). Procédure : [docs/traductions.md](../docs/traductions.md).

## Installation

1. Copier le dossier `trecova-companion/` dans `wp-content/plugins/` (ou téléverser le zip produit par
   `../scripts/build-zip.sh`), puis activer **Trecova Companion**.
2. Renseigner **Réglages > Trecova** : coordonnées, description par défaut, outils Google.

Le dossier `build/` est versionné : l'extension fonctionne sans Node.js. Node n'est nécessaire
que pour **modifier ou ajouter** des blocs.

## Blocs disponibles (catégorie « Trecova » de l'outil d'insertion)

| Bloc | Usage | Accessibilité / SEO |
|---|---|---|
| Carte service | Icône, titre, texte, lien, pastille, variante claire/sombre | Niveau de titre réglable, lien explicite pour lecteurs d'écran, icône décorative masquée |
| Étapes | Frise numérotée horizontale ou verticale | Liste ordonnée `<ol>`, niveau de titre réglable |
| Chiffre clé | Valeur + légende | — |
| Appel à l'action | Titre, texte, bouton ; option « compter comme conversion » | Zone `<aside>` nommée |
| FAQ | Questions / réponses dépliables | `<details>`/`<summary>` natifs (clavier, sans JS) ; données structurées `FAQPage` |
| Coordonnées | Téléphone, e-mail, adresse depuis Réglages > Trecova | Liens `tel:` / `mailto:` ; source unique, aussi utilisée par les données structurées |
| Fil d'Ariane | Navigation secondaire, masqué sur l'accueil | `<nav aria-label>`, `aria-current="page"` ; données structurées `BreadcrumbList` |
| Vidéo ou carte (avec consentement) | YouTube, Vimeo, Dailymotion, Google Maps, OpenStreetMap | Rien n'est chargé avant le clic (ou l'accord « réseaux sociaux ») ; titre d'iframe obligatoire ; YouTube en mode « nocookie » |
| Liste des cookies | Tableau des finalités, partenaires, cookies et durées pour la politique de cookies | Tableaux avec en-têtes ; même registre que le bandeau |

Les blocs « Intégrer » natifs de WordPress (YouTube, Vimeo, Dailymotion) sont eux aussi
automatiquement remplacés par un espace réservé chargé au clic.

Compositions fournies : **Page de service Trecova** et **Page d'atterrissage SEA Trecova** (proposées à
la création d'une page).

## Référencement (SEO)

- Panneau **Référencement Trecova** dans l'éditeur : titre Google, description (compteurs de
  caractères et aperçu), image de partage, option « masquer des moteurs de recherche ».
- Balises `description`, Open Graph, Twitter Card, vérification Search Console / Bing.
- Données structurées : `ProfessionalService` (référencement local) et `WebSite` sur l'accueil,
  `BlogPosting` sur les articles, `FAQPage` et `BreadcrumbList` via les blocs.
- Sitemap natif `/wp-sitemap.xml` : pages « noindex » exclues, sitemap des auteurs supprimé.
- Si Yoast SEO, SEOPress, Rank Math, AIOSEO ou The SEO Framework est actif, le module se met en
  retrait automatiquement (pas de balises en double) ; les données structurées des blocs restent.

## Publicité et mesure (SEA)

- Réglages : Google Tag Manager, Google Analytics 4, Google Ads + libellé de conversion, Pixel Meta.
- Conversions (événement `trecova_companion_lead` dans le dataLayer, conversion Google Ads, `Lead` Meta) :
  envoi de formulaire Contact Form 7 / Fluent Forms / WPForms, clic sur un lien `tel:` ou
  `mailto:`, bouton d'un bloc « Appel à l'action » avec l'option cochée, ou tout élément portant
  l'attribut `data-trecova-conversion`. Envoyées uniquement si la finalité correspondante est acceptée.

## Gestion des cookies (RGPD / CNIL)

Composant à deux niveaux (détails et justification : [ADR-0012](../docs/decisions/0012-gestion-des-cookies.md)).

**Premier écran** — finalités détaillées (suivi de navigation, mesure d'audience, publicité
personnalisée), nombre de partenaires tiers, trois boutons identiques : *Tout refuser*,
*Personnaliser*, *Tout accepter*.

**Personnaliser** — un interrupteur par finalité (*Mesure d'audience*, *Publicité personnalisée*,
*Réseaux sociaux et contenus externes*), **désactivé par défaut** ; liste des partenaires avec
cookies, durée de vie et lien vers leur politique de confidentialité ; durées de conservation.

**Blocage préalable** — rien ne s'exécute avant le choix, puis seulement ce qui a été accepté :

| Finalité | Chargé après accord |
|---|---|
| Mesure d'audience | Google Analytics 4 (+ GTM) |
| Publicité personnalisée | Google Ads, Pixel Meta (+ GTM) |
| Réseaux sociaux et contenus externes | Vidéos et cartes affichées sans clic |

Réglages (*Réglages > Trecova > Consentement*) : URL de la politique de cookies, texte du premier
écran, finalité « réseaux sociaux » oui/non, **partenaires supplémentaires** (une ligne par
partenaire : `Nom | audience/publicite/social | URL politique | cookies | durée`), durée de vie
des cookies (13 mois max.), durée de conservation du choix (6 mois par défaut).

Le bloc **Liste des cookies Trecova** affiche le même registre dans la politique de cookies.
Tout lien vers `#manage-cookies` (ou `#gerer-cookies`) rouvre l'écran de personnalisation.

Ajouter un script tiers soumis à consentement (dans un bloc HTML ou un gabarit) :

```html
<script type="text/plain" data-trecova-purpose="publicite">
  /* code du partenaire : exécuté seulement après accord pour la publicité */
</script>
```

Avec Google Tag Manager, conditionner les balises à l'événement `trecova_companion_consent`
(variables `trecova_companion_audience`, `trecova_companion_publicite`, `trecova_companion_social`) ou aux paramètres de consentement
(Consent Mode v2 transmis : `analytics_storage`, `ad_storage`, `ad_user_data`, `ad_personalization`).

## Sobriété RGPD et site privé

- **Sobriété** (active par défaut) : pas d'émojis chargés depuis s.w.org, pas de préchargement DNS vers s.w.org, version de WordPress masquée. Pour la désactiver : `add_filter( 'trecova_companion_privacy_cleanup', '__return_false' );`.
- **Site privé** : ajouter `define( 'TRECOVA_COMPANION_PRIVATE', true );` dans `wp-config.php`. Le site n'est alors visible que des utilisateurs connectés et n'est pas indexé ; l'API REST et les flux sont fermés aux visiteurs. Retirer la ligne à la mise en ligne.

Ces fonctions étaient auparavant dans le thème ; elles sont dans l'extension pour respecter les règles de WordPress.org.

## Ajouter un bloc spécifique

Prérequis : Node.js 20+.

```bash
cd trecova-companion
npm install                     # une seule fois
npm run create-block            # assistant officiel : crée src/blocks/<nom>/
npm run start                   # recompile à chaque modification
npm run build                   # version finale (dossier build/ à committer)
```

Ou à la main : copier un dossier existant de `src/blocks/` (par ex. `stat/`), changer `name`
et `title` dans `block.json`, adapter `index.js` (éditeur), `render.php` (affichage) et
`style.scss`. **Aucune ligne PHP à ajouter** : tout dossier `build/blocks/*/block.json` est
enregistré automatiquement.

Règles maison pour un nouveau bloc :

- bloc **dynamique** (`render.php`, `save: () => null`) : on peut faire évoluer le HTML sans
  « bloc invalide » dans les pages existantes ;
- catégorie `trecova-blocks`, préfixe `trecova-blocks/` ;
- titres : attribut `headingLevel` + `HeadingLevelControl` (RGAA 9.1) ;
- icônes : `trecova_companion_icon()` (toujours décoratives) ;
- liens « En savoir plus » : compléter avec un texte `.trecova-sr` (RGAA 6.1) ;
- aucun appel à un service tiers sans passer par `Trecova_Companion_Embeds::placeholder()` ou le consentement ;
- couleurs via les variables `--trecova-c-*` (elles suivent la palette du thème).

Un **thème enfant** peut aussi déclarer ses propres blocs (voir `h2c-enfant/README.md`).

## Points d'extension (filtres PHP)

| Filtre | Rôle |
|---|---|
| `trecova_companion_icons` | Ajouter des icônes |
| `trecova_companion_seo_post_types` | Types de contenu ayant le panneau SEO |
| `trecova_companion_external_seo` | Signaler une autre extension SEO |
| `trecova_companion_schema_graph` | Modifier les données structurées de la page |
| `trecova_companion_breadcrumb` | Modifier le fil d'Ariane |
| `trecova_companion_consent_needed` | Forcer / masquer le bandeau |
| `trecova_companion_consent_purposes` | Ajouter / modifier une finalité |
| `trecova_companion_consent_partners` | Ajouter / modifier des partenaires |
| `trecova_companion_consent_days` | Durée de conservation du choix (en jours) |
| `trecova_companion_defer_embeds` | Désactiver le chargement différé pour une URL |

API JavaScript : `window.trecovaConsentApi.open()`, `.has('audience')`, `.state()`, `.conversion('methode')` ; événement `trecova:consent` sur `document`.
