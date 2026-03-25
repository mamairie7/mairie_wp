# 🏛️ Guide Intégration - Mairie de Sedhiou

## 📋 Résumé de la personnalisation

✅ **Nom** : Mairie de Sedhiou
✅ **Couleurs** : Bleu-Pourpre AMIE-FPT (dégradé professionnel)
✅ **Titre** : "Bienvenue à la Mairie de Sedhiou"
✅ **Sous-titre** : "Portail des Services Municipaux"
✅ **Boutons** : "Demander un service" & "Découvrir nos services"
✅ **Services** : État Civil, Permis, Cadastre, Taxes, Éducation, Support

---

## 🚀 Installation rapide

### **Étape 1 : Ajouter le code à WordPress**

1. Ouvre ton serveur **localhost** : http://localhost/phpmyadmin
2. Accède à `wp-content/wp-admin`
3. Navigue vers **Apparence > Éditeur de fichiers** (ou accès FTP)
4. Ouvre le fichier **functions.php** du thème actif
5. Copie le contenu de `hero-sedhiou-personnalise.php`
6. Colle-le à la fin du fichier
7. Sauvegarde

### **Étape 2 : Utiliser les shortcodes**

1. Édite ta page d'accueil dans WordPress
2. Ajoute les shortcodes suivants dans l'éditeur :

```
[hero_sedhiou]
[stats_sedhiou]
[features_sedhiou]
```

**Résultat :** Affichage immédiat du design Sedhiou ! 🎉

---

## 📸 Ajouter tes photos

Pour remplacer le placeholder "📸 Image de la mairie" :

### **Option 1 : Via Media Library**

1. Importe ta photo dans WordPress (Media > Ajouter)
2. Note l'URL complète de la photo
3. Modifie le code en remplaçant :

```php
<div class="placeholder-image">
    <p>📸 Image de la mairie (À insérer)</p>
</div>
```

Par :

```php
<img src="[URL_DE_TA_PHOTO]" alt="Mairie de Sedhiou" class="hero-image-sedhiou">
```

### **Option 2 : Dossier uploads**

1. Place ta photo dans : `wp-content/uploads/`
2. Utilise : `<?php echo get_template_directory_uri() . '/images/mairie.jpg'; ?>`

---

## 🎨 Modifier les couleurs (optionnel)

Si tu veux d'autres couleurs, cherche dans le code :

```php
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
color: #667eea;
```

Et remplace par tes couleurs (codes hex).

---

## 📊 Modifier les statistiques

Édite les nombres dans le code PHP :

```php
<div class="stat-number-sedhiou">+500</div>  <!-- Changer 500 -->
<div class="stat-label-sedhiou">Dossiers Traités</div>  <!-- Changer texte -->
```

---

## 🔧 Services personnalisés

Tu peux ajouter/modifier les 6 services. Exemple :

```php
<div class="feature-card-sedhiou">
    <div class="feature-icon-sedhiou">
        <i class="fas fa-[ICON]"></i>
    </div>
    <h3>Mon Service</h3>
    <p>Description du service</p>
</div>
```

**Icons disponibles** (Font Awesome 6) :
- `fa-user-tie` - Utilisateur
- `fa-building` - Bâtiment
- `fa-map-location-dot` - Localisation
- `fa-file-contract` - Document
- `fa-graduation-cap` - Éducation
- `fa-headset` - Support
- `fa-phone` - Téléphone
- `fa-envelope` - Email

[Voir tous les icons](https://fontawesome.com/icons)

---

## 🐛 Dépannage

### Les boutons ne s'affichent pas ?
✅ Vérifie que Font Awesome est chargé
✅ Ajoute dans `<head>` : `<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">`

### Les couleurs ne changent pas ?
✅ Vide le cache WordPress
✅ Vide le cache du navigateur (Ctrl+Shift+Del)

### Le shortcode ne fonctionne pas ?
✅ Vérifie la présence de `functions.php` correct
✅ Redémarre WordPress ou récharge la page

---

## 📱 Test mobile

Ton design fonctionne automatiquement sur :
- ✅ Mobile (< 768px)
- ✅ Tablette (768px - 1024px)  
- ✅ Desktop (> 1024px)

Aucune modification nécessaire !

---

## ✨ Prochaines étapes

Veux-tu que j'ajoute :

1. **Formulaire de contact** - Pour que les citoyens contactent la mairie
2. **Carte interactive** - Avec la localisation de la mairie
3. **Actualités** - Section blog des nouvelles municipales
4. **Horaires d'ouverture** - Affichage des heures
5. **Slider d'images** - Galerie photos de la mairie
6. **Évaluation des services** - Avis des citoyens
7. **Dark mode** - Version sombre du site

Dis-moi ! 💬

---

## 📞 Contact support

Si tu rencontres un problème, partage :
- L'erreur affichée
- La version de WordPress
- Le thème utilisé
- Une capture d'écran

Je t'aiderai ! 😊
