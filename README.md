# Todo (Laravel 12 + Alpine.js + Tailwind CSS 4)

Ontwerp: "ligne claire" (Belgische strip): taken zijn panelen met een rand in de kleur van hun categorie. Lettertypes (Anybody en Schibsted Grotesk) komen van Google Fonts via een `<link>` in `components/layouts/head.blade.php`; kleuren en componentstijlen staan in `resources/css/app.css`.

Bedoeld voor todo.reneruts.be. Deze zip bevat enkel de bestanden die je in een verse Laravel 12-installatie vervangt of toevoegt.

## Installatie

```bash
composer create-project laravel/laravel todo
cd todo
# kopieer de inhoud van deze zip over de projectmap heen (bestaande bestanden vervangen)
npm install alpinejs
npm install
```

`.env` aanpassen:

```
APP_NAME=Todo
APP_URL=https://todo.reneruts.be
APP_LOCALE=nl
DB_CONNECTION=mysql   # of sqlite
```

```bash
php artisan migrate
npm run dev        # lokaal
npm run build      # productie
```

Bijlagen staan privaat in `storage/app/private/attachments/<user-id>/` en worden enkel via de beveiligde download-route geserveerd (geen `storage:link` nodig).

## Productie

- Document root van de webserver = `public/`
- `composer install --no-dev --optimize-autoloader`
- `npm run build`
- `php artisan migrate --force`
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- Uploads: verhoog `upload_max_filesize` en `post_max_size` in php.ini boven 10 MB (de app staat 10 bestanden van 10 MB toe).
- Verwijder `tests/Feature/ExampleTest.php`: `/` stuurt nu door naar `/tasks`.

## Inhoud

- `routes/web.php`
- `app/Http/Controllers`: Auth, Task, Category, Label, Attachment
- `app/Models`: User (vervangt de standaard), Task, Category, Label, Attachment
- `app/Providers/AppServiceProvider.php` (vervangt de standaard; bevat de `manage`-gate)
- `database/migrations`: labels, categories, tasks, label_task, attachments, reminder settings on users
- `app/Console/Commands`, `app/Mail`, `routes/console.php`: reminders en weekoverzicht
- `resources/views/emails` en `components/mail`: de e-mails (herbruikbare lijst `x-mail.task-list`)
- `resources/css/app.css`, `resources/js/app.js`
- `resources/views`: pagina's (auth, tasks, labels) en herbruikbare Blade-componenten in `components/`

## Herbruikbare componenten

`x-layouts.app`, `x-layouts.guest`, `x-layouts.head`, `x-card`, `x-button`, `x-status-badge`, `x-filter-chips`, `x-taxonomy-manager` (beheerpagina voor labels én categorieën), `x-nav-link`, `x-flash`, `x-icon`, `x-empty-state`, `x-form.input`, `x-form.select`, `x-form.checkbox`, `x-label-badge`, `x-priority-badge`, `x-label-form`, `x-task-item` (recursief, voor subtaken), `x-task-form` (aanmaken én bewerken).

## Afspraken uit de Excel

- Velden: Taak, Categorie (1 per taak), Deadline (+ eigen streefdatum), Status (Niet gestart / In progress / Klaar / On hold), Volgende stap, Opmerkingen. Daarnaast subtaken, extra labels en bijlagen.
- Standaardcategorieën: Werk, Privé, Administratie, Gezondheid, Opruimen (aanpasbaar per gebruiker).
- Limiet "in progress": waarschuwing vanaf meer dan 3, geblokkeerd bij 5 (6e taak) tenzij je 3 keer bevestigt. De waarden staan in `Task::IN_PROGRESS_WARN` en `Task::IN_PROGRESS_MAX`.
- "Conditional formatting": statuskleuren, rode deadline als verlopen, oranje bij 3 dagen of minder.
- Registratie staat open voor iedereen.

## E-mail (herinneringen en weekoverzicht)

De app verstuurt mail via een externe SMTP-dienst; je hoeft zelf geen mailserver te draaien. De Cloudflare-tunnel heeft er geen invloed op (die regelt enkel binnenkomend verkeer).

`.env` voor Gmail (met 2-staps-verificatie en een "app-wachtwoord"):

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=jouwadres@gmail.com
MAIL_PASSWORD=app-wachtwoord
MAIL_FROM_ADDRESS=jouwadres@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
APP_TIMEZONE=Europe/Brussels
```

Poort 587 werkt zonder extra instelling; bij poort 465 voeg je `MAIL_SCHEME=smtps` toe. Een dienst als Brevo, Resend of Mailgun werkt op dezelfde manier (andere host, gebruikersnaam en wachtwoord uit hun dashboard) en laat je versturen vanaf een eigen adres zoals `todo@reneruts.be`. Test via Instellingen > Testmail versturen. Zet tijdens het ontwikkelen eventueel `MAIL_MAILER=log`: mails komen dan in `storage/logs/laravel.log`.

### Scheduler laten draaien

Lokaal: `php artisan schedule:work` (laat het venster open).

Op de laptop-server: Windows Taakplanner, een taak die elke minuut `php.exe artisan schedule:run` uitvoert met de projectmap als "Starten in". De laptop moet aan staan; gemiste herinneringen worden bij de volgende run alsnog (eenmalig) verstuurd. Het weekoverzicht wordt enkel zondag om 17:00 verstuurd en wordt dus niet ingehaald als de laptop dan uit staat.

Handmatig testen: `php artisan tasks:send-reminders` en `php artisan tasks:send-weekly-overview`.

### Hoe herinneringen werken

- Standaard per gebruiker (Instellingen), aanpasbaar per taak (taakformulier, ook "geen herinnering").
- Wanneer een taak aan de beurt is, krijg je één mail met die taak/taken plus je verlopen taken. Per taak maar één keer; wijzig je de deadline of de herinneringsinstelling, dan kan er opnieuw een herinnering volgen.
- Weekoverzicht (opt-in): zondag 17:00. Een week loopt van maandag 00:00 tot zondag 23:59; je krijgt de taken die je die week afrondde en de deadlines van de week erna.
