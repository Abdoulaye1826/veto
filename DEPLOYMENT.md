# Déploiement en production

## Préparation du serveur

- Utiliser PHP 8.2 ou supérieur avec `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype` et `json`.
- Installer Composer, Node.js et npm sur la machine de build.
- Configurer MySQL et créer une base ainsi qu'un utilisateur dédiés, avec des droits limités à cette base.
- Pointer la racine web du domaine vers le dossier `public/`, jamais vers la racine du projet.
- Garder `.env`, `vendor/`, les fichiers de stockage et les journaux hors de l'accès web.

## Première mise en service

1. Déployer le code et installer les dépendances :

   ```bash
   composer install --no-dev --optimize-autoloader --no-interaction
   npm ci
   npm run build
   ```

2. Créer `.env` à partir de `.env.example`, puis définir les valeurs du serveur :
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://votre-domaine`
   - `APP_KEY` générée avec `php artisan key:generate`
   - les paramètres MySQL, SMTP et de stockage correspondant au serveur
   - `SESSION_SECURE_COOKIE=true` lorsque le site est servi en HTTPS

   Ne pas copier le `.env` local vers le serveur et ne jamais publier ses secrets.

3. Avant les migrations, effectuer une sauvegarde vérifiée de la base. Puis exécuter :

   ```bash
   composer dump-autoload --optimize
   php artisan optimize:clear
   php artisan migrate --force
   php artisan db:seed --force
   php artisan storage:link
   php artisan optimize
   ```

   Déployer également `database/seeders/DatabaseSeeder.php` et `database/seeders/UserSeeder.php`. `DatabaseSeeder` appelle uniquement `UserSeeder`, qui crée les rôles SuperAdmin, Vétérinaire et Réceptionniste, ainsi que le compte `abdou@gmail.com` (ou met à jour ce compte s'il existe déjà). Pour exécuter ce seeder seul :

   ```bash
   php artisan db:seed --class="Database\Seeders\UserSeeder" --force
   ```

   Vérifier le résultat sur le serveur avec `php artisan tinker`, puis `\App\Models\User::where('email', 'abdou@gmail.com')->exists()`. Si le résultat est `false`, vérifier que les deux fichiers sont déployés dans le répertoire de l'application et que son `.env` pointe vers la base consultée.

   Si Artisan affiche `Target class [Database\Seeders\UserSeeder] does not exist`, vérifier que `database/seeders/UserSeeder.php` existe bien sur le serveur, puis reconstruire l'autoload avant de relancer le seeder :

   ```bash
   composer dump-autoload --optimize
   php artisan optimize:clear
   php artisan db:seed --force
   ```

   Pour une réinitialisation complète volontaire en production, exécuter plutôt :

   ```bash
   php artisan optimize:clear
   php artisan migrate:fresh --seed --force
   php artisan optimize
   ```

   `migrate:fresh` supprime toutes les données de la base. Exécuter cette commande uniquement avec une sauvegarde vérifiée et uniquement si une réinitialisation totale est voulue.

4. Accorder au processus PHP les droits d'écriture sur `storage/` et `bootstrap/cache/`. Vérifier ensuite la connexion, la création d'une facture et d'une ordonnance, le téléchargement PDF, l'impression navigateur, le lien WhatsApp et l'envoi d'e-mail si activé.

## Mises à jour

- Sauvegarder la base et les fichiers uploadés avant chaque déploiement.
- Exécuter `composer install --no-dev --optimize-autoloader` et reconstruire les assets avec `npm ci` puis `npm run build`.
- Appliquer les migrations avec `php artisan migrate --force` après examen de leur compatibilité avec la version de MySQL et la sauvegarde.
- Ne pas lancer les seeders de développement sur une base de production.
- Purger les caches Laravel avec `php artisan optimize:clear` après le déploiement des changements de code/configuration, puis exécuter `php artisan optimize`.

La migration historique `2026_02_21_000001_make_sexe_nullable_in_patients_table.php` utilise une syntaxe MySQL. Le jeu complet des migrations doit donc être testé sur une base MySQL de préproduction, et non sur SQLite.
