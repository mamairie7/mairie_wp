# 📖 Guide d'Intégration - Design AMIE-FPT pour Mairie WordPress

## 🎯 Vue d'ensemble

J'ai créé un design moderne inspiré par le site AMIE-FPT avec :
- ✅ Botons arondis et élégants
- ✅ Dégradé bleu-penurple professionnel
- ✅ Cartes de statistiques interactives
- ✅ Grille responsive de services
- ✅ Animations légères et modernes

## 📁 Fichiers créés

1. **hero-section-design.html** - Version standalone complète (pour tester)
2. **hero-section-wordpress.php** - Version WordPress avec shortcodes

---

## 🚀 3 Méthodes d'intégration

### **MÉTHODE 1 : Utiliser les Shortcodes WordPress (RECOMMANDÉ)**

#### Étape 1 : Ajouter le code à votre thème

1. Ouvre : **wp-content > votre-thème > functions.php**
2. Copie le contenu du fichier `hero-section-wordpress.php` et colle-le à la fin
3. Sauvegarde

#### Étape 2 : Utiliser les shortcodes

Édite ta page d'accueil et ajoute les shortcodes suivants dans l'éditeur :

```
[hero_section]
[stats_section]
[features_section]
```

**Résultat :** Affichage automatique des 3 sections avec styles intégrés

---

### **MÉTHODE 2 : Plugin personnalisé**

Si tu veux mieux organiser :

1. Crée un nouveau dossier : `wp-content/plugins/mairie-hero-design/`
2. Crée un fichier `mairie-hero-design.php` :

```php
<?php
/*
Plugin Name: Mairie Hero Design
Description: Design moderne pour la page d'accueil
Version: 1.0
*/

// Colle ici le contenu de hero-section-wordpress.php
?>
```

3. Active le plugin depuis l'admin WordPress
4. Utilise les shortcodes dans tes pages

---

### **MÉTHODE 3 : Bloc personnalisé (Gutenberg)**

Pour les thèmes modernes (WordPress 5.0+) :

1. Ajoute à `functions.php` :

```php
add_action('acf/init', function() {
    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'        => 'mairie-hero',
            'title'       => 'Hero Section Mairie',
            'description' => 'Section héro moderne',
            'render_callback' => 'render_hero_block',
            'category'    => 'common',
        ));
    }
});

function render_hero_block() {
    echo do_shortcode('[hero_section]');
}
```

2. Le bloc apparaîtra dans l'éditeur Gutenberg

---

## 🎨 Personnalisation des couleurs

Dans le CSS, modifie simplement les couleurs :

```css
/* Couleur gradient primaire */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);

/* Couleur des boutons primaires */
background-color: #2ecc71;  /* Vert */

/* Couleur des icônes et accents */
color: #667eea;  /* Bleu */
```

---

## 📊 Modifier les statistiques

Édite directement dans ta page WordPress :

```
[stats_section]
```

Ou modifie le code PHP pour ajouter d'autres stats.

---

## 🔧 Besoin d'aide ?

### Vérifier les icônes
- Les icônes utilisent **Font Awesome 6+**
- Assure-toi que Font Awesome est chargé dans ton thème
- Ou ajoute : `<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">`

### Responsive
- Design s'adapte automatiquement pour mobile/tablet
- Pas besoin de personnaliser le responsive

### Animations
- Hover effect sur les cartes (remontée + ombre)
- Transitions fluides sur les boutons
- Animations CSS natifs (pas JavaScript)

---

## 📱 Tester le design

1. Ouvre `hero-section-design.html` dans le navigateur
2. Teste les interactions
3. Personnalise selon tes besoins
4. Puis intègre dans WordPress

---

## 💡 Conseils supplémentaires

✅ **Ajoute des imagesquestqui correspondent à votre mairie** dans la section des cartes
✅ **Personnalise les textes** selon ton contexte
✅ **Change les couleurs** selon l'identité de ta mairie
✅ **Utilise des vrais chiffres** au lieu des statistiques d'exemple

---

## 🎯 Prochaines étapes

Veux-tu que je :
1. ✏️ Personnalise les textes et chiffres ?
2. 🎨 Change les couleurs selon ton brand ?
3. 📸 Ajoute des images/photos ?
4. 🔌 Intègre avec une base de données dynamique ?
5. 📱 Teste la version mobile ?

Demande-moi !
