# Sito Studio Legale Avv. Giuseppe Inglese

Laravel 10 + Inertia.js + Vue 3 + Tailwind/daisyUI.

In produzione su **Laravel Forge** (deploy dal branch `main`). `vendor/` e `public/build/`
non sono nel repository: li generano Composer e Vite durante il deploy.

## Sviluppo locale

```bash
cp .env.example .env        # poi compilare DB, MAIL_*, APP_KEY
composer install
php artisan key:generate
php artisan migrate
npm ci
npm run dev                 # oppure: npm run build
php artisan serve
```

> `npm run dev` crea `public/hot`: non va mai committato (se presente sul server
> il sito cerca gli asset su `localhost:5173` e appare bianco). È in `.gitignore`.

## Deploy (Laravel Forge)

Lo script di deploy del sito su Forge deve contenere almeno:

```bash
cd $FORGE_SITE_PATH
git pull origin $FORGE_SITE_BRANCH
$FORGE_COMPOSER install --no-dev --no-interaction --prefer-dist --optimize-autoloader
npm ci && npm run build          # public/build non è versionato
$FORGE_PHP artisan migrate --force
$FORGE_PHP artisan optimize:clear
$FORGE_PHP artisan config:cache && $FORGE_PHP artisan route:cache
( flock -w 10 9 || exit 1; echo 'Restarting FPM...'; sudo -S service $FORGE_PHP_FPM reload ) 9>/tmp/fpmlock
```

Requisiti: PHP ≥ 8.1, Node ≥ 16. Solo la prima volta: `php artisan storage:link` (immagini caricate dall'admin).

Variabili da impostare in Forge (*Site → Environment*):

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://...                       # dominio pubblico del sito
MAIL_MAILER=smtp                          # SMTP reale (MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD)
MAIL_FROM_ADDRESS=...                     # indirizzo del dominio dello studio
CONTACT_FORM_RECIPIENT=segreteria@avvocatoinglese.it   # chi riceve il modulo contatti
GOOGLE_ANALYTICS_ID=G-ZW8M6965HR          # vuoto per disattivare
HOTJAR_ID=4972095                         # vuoto per disattivare
```

Il certificato HTTPS si gestisce da Forge (*Site → SSL → Let's Encrypt*).

## Note

- **Mappa**: OpenStreetMap, gratuita e senza chiave (`resources/js/Components/OfficeMap.vue`).
- **Cookie**: banner proprio (`resources/js/Components/CookieBanner.vue`). Google Analytics e
  Hotjar vengono caricati solo dopo il consenso.
- **Privacy / Cookie policy**: `resources/js/Pages/Legal/`. Se si aggiunge un servizio di terze
  parti (es. Calendly, YouTube, reCAPTCHA) vanno aggiornate entrambe le pagine.
- **Modulo contatti**: `POST /send-email` (`EmailController`), massimo 5 invii ogni 10 minuti per IP,
  con honeypot anti-spam.
- **Utenti admin**: la registrazione pubblica è disattivata. Per creare un admin:
  ```bash
  php artisan tinker
  >>> \App\Models\User::create(['name'=>'...', 'email'=>'...', 'password'=>bcrypt('...')])->forceFill(['is_admin'=>true])->save();
  ```
