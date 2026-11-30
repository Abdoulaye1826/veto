# Documents vétérinaires

Les fiches, l’impression navigateur et les PDF utilisent les mêmes vues de document : `resources/views/documents/facture.blade.php` et `resources/views/documents/ordonnance.blade.php`. Le CSS dédié est `resources/css/documents.css`. La mise en page est conçue pour A4 portrait et Dompdf, avec impression en niveaux de gris possible.

## Données affichées

### Facture

- Cabinet : nom et dénomination légale, spécialité, adresse, ville/région, téléphones, e-mail, logo, NINEA, RCCM et mentions de pied de page.
- Facturation : numéro `FAC-AAAA-00001`, date, échéance éventuelle, statut et mode de paiement.
- Client et patient : nom, coordonnées disponibles, espèce, race, sexe, âge, poids et identification.
- Consultation : type, date et vétérinaire responsable.
- Lignes : consultation, prestations et produits, quantités, prix unitaires et montants.
- Totaux : sous-totaux, TVA configurée, montant payé, solde et éventuel trop-perçu.
- Paiement : modes acceptés, numéro Mobile Money et conditions facultatives.

Une facture partiellement ou intégralement payée est verrouillée. Pour composer une facture avec des produits, la créer d’abord comme non payée, compléter ses lignes, puis enregistrer le paiement.

### Ordonnance

- Cabinet, propriétaire et patient, avec les mêmes informations disponibles que sur la facture.
- Numéro affiché `ORD-000001`, date et date de validité.
- Vétérinaire prescripteur, numéro d’ordre, téléphone et e-mail disponibles.
- Médicaments : dose, voie, fréquence, durée, instructions, délai d’attente et quantité totale.
- Médicaments hors stock, observations, signature, cachet et prix facultatif.

Les valeurs absentes facultatives ne sont pas imprimées. Les informations essentielles absentes sont signalées « Non renseigné ».

## Paramètres du cabinet

Les administrateurs autorisés configurent les coordonnées et informations légales, logo, modes et coordonnées de paiement, devise, précision décimale, TVA, fuseau horaire, délai de paiement, conditions, visibilité du prix des ordonnances, durée de validité, signature, cachet et mentions légales. Les valeurs initiales sont Elevage Service, le téléphone `77 914 42 90` et l’adresse `elevageservices11@gmail.com`, la devise FCFA sans décimales, l’indicatif WhatsApp `221` et la TVA désactivée avec la mention « TVA non applicable ». Les champs d’adresse et d’identification légale restent configurables.

Les paramètres utiles sont enregistrés avec chaque nouveau document afin que les changements futurs du cabinet ne réécrivent pas les coordonnées ou la devise des documents existants.

## Exemples PDF

- [Facture exemple](./storage/app/document-examples/Facture-exemple-FAC-2026-00001.pdf)
- [Ordonnance exemple](./storage/app/document-examples/Ordonnance-exemple-ORD-000001.pdf)

## PDF et WhatsApp

Les routes PDF authentifiées servent le téléchargement interne. Le partage WhatsApp ouvre un lien signé valable sept jours ; le PDF n’est pas joint directement au message. Un numéro client invalide ne produit pas de lien WhatsApp. L’e-mail joint le PDF.

Dompdf charge le CSS local depuis `resources/css/documents.css` et utilise le logo, la signature et le cachet intégrés en data URI. Les fichiers d’images doivent être PNG ou JPEG et accessibles au serveur.

L’impression depuis la fiche charge aussi directement cette feuille de style, indépendamment du cache Vite, et masque les contrôles de l’application. Dans la boîte de dialogue du navigateur, choisir A4 et désactiver les en-têtes et pieds de page du navigateur pour éviter d’ajouter l’URL, la date et le numéro de page du navigateur au document.

## Mise en service et vérification

Après sauvegarde de la base, appliquer les migrations du projet avec `php artisan migrate`. Ne pas exécuter cette migration avant de vérifier l’environnement cible.

Vérifications ciblées :

```powershell
php vendor\bin\phpunit --bootstrap vendor\autoload.php tests\Unit\DocumentSupportTest.php
npm run build
php artisan view:cache
```
