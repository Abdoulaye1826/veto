# 🧪 GUIDE DE TESTS - SYSTÈME VÉTÉRINAIRE MODERNISÉ

## 📋 TABLE DES MATIÈRES
1. Tests Firmes
2. Tests Médicaments
3. Tests Consultations
4. Tests Ordonnances
5. Tests Navigation
6. Tests Validation

---

## 1️⃣ TESTS FIRMES

### Test 1.1: Créer une firme
```
1. Aller à Admin → Firmes
2. Cliquer sur "Nouvelle firme"
3. Remplir:
   - Nom: "Pfizer"
   - Pays: "États-Unis"
4. Cliquer "Créer la firme"
✅ Résultat attendu: Firme créée et visible dans la liste
```

### Test 1.2: Modifier une firme
```
1. Depuis la liste des firmes
2. Cliquer sur l'icone "Modifier" (crayon)
3. Modifier le pays: "Canada"
4. Cliquer "Mettre à jour"
✅ Résultat attendu: Modifications appliquées
```

### Test 1.3: Supprimer une firme (sans médicaments)
```
1. Créer une firme temporaire
2. Sans lui ajouter de médicaments
3. Cliquer sur l'icone "Supprimer" (poubelle)
4. Confirmer la suppression
✅ Résultat attendu: Firme supprimée
```

### Test 1.4: Empêcher suppression (avec médicaments)
```
1. Sélectionner une firme avec des médicaments
2. Cliquer sur "Supprimer"
3. Confirmer
✅ Résultat attendu: Message d'erreur "Impossible de supprimer"
```

### Test 1.5: Filtrer les firmes
```
1. Aller sur la liste des firmes
2. Dans la barre de recherche: "France"
3. Cliquer "Filtrer"
✅ Résultat attendu: Affichage des firmes du pays "France"
```

---

## 2️⃣ TESTS MÉDICAMENTS

### Test 2.1: Créer un médicament avec firme
```
1. Aller à Inventaire → Médicaments
2. Cliquer "Nouveau médicament"
3. Remplir les champs:
   - Nom: "Amoxicilline 500mg"
   - Catégorie: "Antibiotique"
   - Stock: 50
   - Seuil alerte: 10
   - Prix unitaire: 5000
   - Prix d'acquisition: 2500
   - Firme: "Bayer"
4. Cliquer "Enregistrer"
✅ Résultat attendu: Médicament créé avec firme liée
```

### Test 2.2: Médicament sans firme (optionnel)
```
1. Créer un médicament sans sélectionner de firme
2. Laisser "Firme" vide
3. Enregistrer
✅ Résultat attendu: Médicament créé sans firme (null)
```

### Test 2.3: Imprimer la carte du médicament
```
1. Afficher un médicament avec firme et prix d'acquisition
2. Vérifier que TOUS les champs sont visibles:
   - Prix unitaire
   - Prix d'acquisition
   - Firme (avec pays)
✅ Résultat attendu: Tous les champs affichés correctement
```

### Test 2.4: Modifier médicament (changer la firme)
```
1. Éditer un médicament existant
2. Changer la firme: "Ceva"
3. Modifier le prix d'acquisition: 3000
4. Enregistrer
✅ Résultat attendu: Modifications appliquées
```

---

## 3️⃣ TESTS CONSULTATIONS

### Test 3.1: Créer consultation avec signes vitaux
```
1. Aller à Gestion → Consultations
2. Cliquer "Nouvelle consultation"
3. Remplir:
   - Patient: Sélectionner un patient
   - Date: Aujourd'hui
   - Type: "Contrôle"
   - Montant: 15000
   - Vétérinaire: Sélectionner
   - Température: 38.5
   - Fréquence cardiaque: 80
4. Enregistrer
✅ Résultat attendu: Consultation créée avec signes vitaux enregistrés
```

### Test 3.2: Consultation sans signes vitaux (optionnel)
```
1. Créer une consultation
2. NE PAS remplir Température ni Fréquence cardiaque
3. Enregistrer
✅ Résultat attendu: Consultation créée avec signes = NULL
```

### Test 3.3: Validation signes vitaux
```
1. Créer une consultation
2. Entrer Température: 10 (invalide, < 20)
3. Cliquer "Enregistrer"
✅ Résultat attendu: Erreur de validation
```

### Test 3.4: Valeurs limites
```
A. Température: 20 → OK
B. Température: 45 → OK
C. Température: 46 → ERREUR
D. Fréquence cardiaque: 20 bpm → OK
E. Fréquence cardiaque: 200 bpm → OK
F. Fréquence cardiaque: 201 bpm → ERREUR
✅ Résultat attendu: Validations correctes
```

### Test 3.5: Modifier consultation (signes vitaux)
```
1. Éditer une consultation existante
2. Modifier Température: 39.2
3. Ajouter Fréquence cardiaque: 85
4. Enregistrer
✅ Résultat attendu: Modifications appliquées
```

---

## 4️⃣ TESTS ORDONNANCES

### Test 4.1: Créer ordonnance
```
1. Aller à Gestion → Ordonnances
2. Cliquer "Nouvelle ordonnance"
3. Remplir:
   - Patient: Sélectionner patient
   - Date: Date du jour
   - Observations: "Prescribe 3 doses par jour pendant 7 jours"
4. Enregistrer
✅ Résultat attendu: Ordonnance créée et visible dans la liste
```

### Test 4.2: Voir détail ordonnance
```
1. Depuis la liste des ordonnances
2. Cliquer sur "Voir"
3. Affichage du détail avec:
   - Patient et propriétaire
   - Date de l'ordonnance
   - Observations complètes
   - Boutons Modifier/Supprimer
✅ Résultat attendu: Tous les détails affichés correctement
```

### Test 4.3: Modifier ordonnance
```
1. Depuis la fiche d'une ordonnance
2. Cliquer "Modifier"
3. Changer les observations
4. Enregistrer
✅ Résultat attendu: Ordonnance mise à jour
```

### Test 4.4: Supprimer ordonnance
```
1. Depuis la liste des ordonnances
2. Cliquer sur l'icone "Supprimer"
3. Confirmer
✅ Résultat attendu: Ordonnance supprimée de la liste
```

### Test 4.5: Filtrer ordonnances par patient
```
1. Afficher la liste des ordonnances
2. Sélectionner un patient dans le filtre
3. Cliquer "Filtrer"
✅ Résultat attendu: Affichage uniquement des ordonnances de ce patient
```

### Test 4.6: Filtrer par date
```
1. Afficher la liste des ordonnances
2. Entrer une date début: 01/02/2026
3. Entrer une date fin: 28/02/2026
4. Cliquer "Filtrer"
✅ Résultat attendu: Ordonnances dans la plage de date affichées
```

### Test 4.7: Recherche texte
```
1. Afficher la liste des ordonnances
2. Entrer dans "Recherche": "Rex"
3. Cliquer "Filtrer"
✅ Résultat attendu: Affichage des ordonnances du patient "Rex"
```

### Test 4.8: Pagination
```
1. Créer plusieurs ordonnances (>15)
2. Afficher la liste
✅ Résultat attendu: Pagination visible avec contrôles
```

---

## 5️⃣ TESTS NAVIGATION

### Test 5.1: Le menu "Ordonnances" apparaît
```
1. Afficher la barre latérale
2. Section "Gestion"
3. Rechercher "Ordonnances"
✅ Résultat attendu: Item visible avec icone prescription2
```

### Test 5.2: Le menu "Firmes" apparaît
```
1. Afficher la barre latérale
2. Section "Inventaire"
3. Après "Médicaments" → "Firmes"
✅ Résultat attendu: Item visible avec icone hospital
```

### Test 5.3: Liens de navigation fonctionnels
```
1. Cliquer sur "Ordonnances" → index
2. Cliquer sur "Nouvelle" → create
3. Cliquer sur "Retour" → back
4. Cliquer sur breadcrumbs
✅ Résultat attendu: Navigation fluide sans erreurs
```

---

## 6️⃣ TESTS VALIDATION MÉTIER

### Test 6.1: Validations requises
```
A. Créer médicament: nom requis → ✅
B. Créer consultation: date, type, montant requis → ✅
C. Créer ordonnance: patient, date requis → ✅
D. Créer firme: nom requis → ✅
```

### Test 6.2: Unicité du nom de firme
```
1. Créer firme "Unique-Test"
2. Essayer de créer une autre "Unique-Test"
✅ Résultat attendu: Erreur de validation "nom unique"
```

### Test 6.3: Relations maintenues
```
A. Supprimer un patient
   → Ordonnances supprimées en cascade ✅
B. Supprimer une firme (sans médic)
   → OK ✅
C. Supprimer une firme (avec médic)
   → Erreur "impossible" ✅
```

---

## 7️⃣ TESTS ERREURS ET EDGE CASES

### Test 7.1: Champs nullables
```
A. Créer médic: prix_acquisition vide → OK (null) ✅
B. Créer médic: firme vide → OK (null) ✅
C. Créer consultation: température vide → OK (null) ✅
D. Créer consultation: freq_cardi vide → OK (null) ✅
E. Créer ordonnance: observations vide → OK (null) ✅
F. Créer firme: pays vide → OK (null) ✅
```

### Test 7.2: Formats numériques
```
A. Prix: 12345.67 → Accepté ✅
B. Température: 38.5 → Accepté ✅
C. Température: 38,5 (virgule) → Accepté ✅
D. Fréquence: 85 → Accepté ✅
```

### Test 7.3: Accès non autorisé
```
1. Non log: essayer /ordonnances
2. Essayer /firmes/create
✅ Résultat attendu: Redirection vers login
```

---

## ✅ CHECKLIST FINALE

### Confirmations avant déploiement
- [ ] Migrations exécutées sans erreur
- [ ] Seeders exécutés (firmes créées)
- [ ] Tous les tests manuels réussis
- [ ] Interface responsive (mobile testé)
- [ ] Pas de console.log() en production
- [ ] Urls correctes dans les vues
- [ ] Permissions vérifiées
- [ ] Backup de la BD effectué

### Performance
- [ ] Lazy loading des relations (with())
- [ ] Pas de N+1 queries
- [ ] Pagination limitée (15 par page)
- [ ] Index DB sur foreign keys
- [ ] Cache en place si nécessaire

### Sécurité
- [ ] CSRF tokens => présents
- [ ] SQL Injection => impossible (Eloquent)
- [ ] XSS => échappée ({{ }})
- [ ] Authorization => à ajouter si rôles
- [ ] Rate limiting => selon application

---

## 🚀 TEST COMPLET EN 5 MINUTES

1. **Firmes** (1 min)
   - Créer "Test Pharma"
   - Modifier pays
   - Abandonner suppression (on va mapper des médics)

2. **Médicaments** (1 min)
   - Créer avec firme "Test Pharma"
   - Ajouter prix_acquisition: 5000
   - Vérifier affichage

3. **Consultations** (1 min)
   - Créer avec signes vitaux: 38.5°C, 75 bpm
   - Vérifier enregistrement

4. **Ordonnances** (1 min)
   - Créer ordonnance pour patient
   - Ajouter observations
   - Filtrer par patient

5. **Navigation** (1 min)
   - Vérifier menu "Ordonnances"
   - Vérifier menu "Firmes"
   - Tester liens

---

## 📞 EN CAS DE PROBLÈME

### Migrations échouée
```bash
php artisan migrate:rollback
php artisan migrate
```

### Cache problématique
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Seeder
```bash
php artisan db:seed --class=FiremeSeeder
```

### Logs d'erreur
```bash
tail -f storage/logs/laravel.log
```

---

**Bonne chance pour les tests! 🎉**
