# DÉMARRAGE RAPIDE

## Préparer les assets front-end

Node.js LTS et npm doivent être installés.

```powershell
cd C:\xampp\htdocs\projet
npm install
npm run build
```

Après une modification CSS ou JavaScript, relancez `npm run build` ou démarrez le serveur de développement Vite avec `npm run dev`.

## Démarrer Laravel

```powershell
cd C:\xampp\htdocs\projet
php artisan serve
```

Ouvrez **http://127.0.0.1:8000**.

---

## ✅ Vérifications (30 secondes)

```powershell
php artisan migrate:status
```

Doit afficher:
```
2026_02_07_182818_create_firmes_table             Y
2026_02_07_182819_add_firme_to_medicaments_table  Y
2026_02_07_182820_add_vitals_to_consultations_table Y
2026_02_07_182821_create_ordonnances_table        Y
```

---

## 🎯 Testez les 3 nouvelles features

### 1️⃣ Firmes (Fournisseurs)
```
Menu "Firmes" → Créer Firme
Entrez: nom="Test", pays="France"
Vérifiez: Le formulaire marche ✅
```

### 2️⃣ Médicaments améliorés
```
Menu "Médicaments" → Créer Médicament
Remplissez et sélectionnez une Firme
Entrez Prix Acquisition: 15.50
Vérifiez: Les nouveaux champs marchent ✅
```

### 3️⃣ Ordonnances (Prescriptions)
```
Menu "Ordonnances" → Créer Ordonnance
Sélectionnez un Patient
Entrez la Date et des Observations
Vérifiez: L'ordonnance est créée ✅
```

---

## 📚 Besoin de plus d'infos?

- **Rapide overview**: [RESUME_FINAL.md](./RESUME_FINAL.md) (5 min)
- **Tests complets**: [GUIDE_TESTS.md](./GUIDE_TESTS.md)
- **Schéma BD**: [STRUCTURE_DONNEES.md](./STRUCTURE_DONNEES.md)
- **Commandes utiles**: [COMMANDES_RAPIDES.md](./COMMANDES_RAPIDES.md)
- **Navigation**: [INDEX_DOCUMENTATION.md](./INDEX_DOCUMENTATION.md)

---

## 🆘 Problème?

### Erreur 404 sur les menus?
```powershell
php artisan cache:clear
php artisan route:clear
```

### Erreur de migration?
```powershell
php artisan migrate:refresh --seed
```

### Erreur inconnue?
```powershell
tail -f storage/logs/laravel.log
```

---

## ✨ C'est tout!

Le système vétérinaire est maintenant **modernisé et prêt**.

**Status**: ✅ OPÉRATIONNEL

---

*Généré automatiquement | Version 1.0*
