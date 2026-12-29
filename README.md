# ALPHA WAVE TECH Laravel Portfolio

## العربية

### نظرة عامة

مشروع `ALPHA WAVE TECH` هو موقع بورتفوليو عربي مبني بـ Laravel لعرض خدمات الشركة، الأنظمة الجاهزة للتخصيص، الأعمال السابقة، الاستضافة، آلية العمل، الأسئلة الشائعة، ونماذج التواصل وطلب المشاريع. يحتوي المشروع على لوحة إدارة Filament لإدارة المحتوى والإعدادات، مع دعم SEO، خريطة موقع XML، رؤوس حماية أساسية، وتتبع زيارات خفيف للصفحات.

### التقنيات المستخدمة

- Laravel 12 و PHP 8.2+
- MySQL أو MariaDB
- Filament 3 لإدارة المحتوى
- Livewire 3
- Spatie Media Library
- Spatie Permission
- Tailwind CSS و Vite
- Composer و Node.js 18+

### المتطلبات

- PHP 8.2 أو أحدث مع الإضافات الشائعة: `mbstring`, `openssl`, `pdo_mysql`, `ctype`, `json`, `tokenizer`, `xml`, `fileinfo`, `gd` أو `imagick`
- MySQL 8 أو MariaDB 10.6+
- Composer
- Node.js 18+ و npm
- خادم ويب مثل Nginx أو Apache أو IIS

### التثبيت المحلي

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

افتح الموقع على `http://localhost:8000`، ولوحة الإدارة غالباً على `/admin`.

### إعداد ملف .env

اضبط القيم الأساسية في `.env` حسب بيئتك:

```dotenv
APP_NAME="ALPHA WAVE TECH"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alphawave.tech
APP_LOCALE=ar
APP_TIMEZONE=Asia/Baghdad

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alphawave_portfolio
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_FROM_ADDRESS="hello@alphawave.tech"
```

بعد تعديل `.env` في الإنتاج شغل:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### بيانات المدير

لا توجد كلمة مرور افتراضية. أمر `migrate --seed` يطبع كلمة مرور عشوائية مرة واحدة، أو حدد `ADMIN_EMAIL` و `ADMIN_PASSWORD` في `.env` قبل التشغيل.

لتغيير كلمة المرور (وبريد الدخول إن أردت):

```bash
php artisan alphawave:admin admin@alphawave.tech --rename=new@example.com
```

### النشر على Linux

1. ارفع المشروع إلى مسار مثل `/var/www/alphawave`.
2. شغل `composer install --no-dev --optimize-autoloader`.
3. أنشئ ملف `.env` واضبط قاعدة البيانات والبريد و `APP_URL`.
4. شغل `php artisan key:generate` إذا كان المشروع جديداً.
5. شغل `php artisan migrate --seed --force` ثم `php artisan storage:link`.
6. شغل `npm ci && npm run build` محلياً أو على الخادم.
7. اجعل جذر الموقع يشير إلى مجلد `public`.
8. اربط PHP-FPM مع Nginx أو Apache، وفعل HTTPS.
9. شغل أوامر الكاش للإنتاج.

مثال Nginx مختصر:

```nginx
server {
    listen 80;
    server_name alphawave.tech www.alphawave.tech;
    root /var/www/alphawave/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
}
```

### النشر على Windows Server IIS

1. ثبّت PHP 8.2+ و Composer و IIS URL Rewrite.
2. ضع المشروع في مسار مثل `C:\inetpub\alphawave`.
3. اجعل جذر الموقع في IIS هو مجلد `public`.
4. اضبط صلاحيات الكتابة لمجلدي `storage` و `bootstrap/cache` لمستخدم IIS.
5. أنشئ قاعدة البيانات واضبط `.env`.
6. شغل الأوامر من PowerShell:

```powershell
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --seed --force
php artisan storage:link
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

تأكد من وجود `web.config` مناسب لتحويل كل الطلبات إلى `public/index.php` إذا لم ينشئه مزود الاستضافة تلقائياً.

### ملاحظات الاستضافة المشتركة

- اجعل الدومين يشير إلى مجلد `public` فقط.
- إذا لم يسمح مزود الاستضافة بتغيير Document Root، انقل محتويات `public` إلى `public_html` بحذر وعدّل مسارات `index.php`.
- شغل أوامر Composer و Artisan من لوحة التحكم أو SSH إن توفر.
- إذا لم تتوفر عمليات Queue دائمة، استخدم `QUEUE_CONNECTION=sync` مؤقتاً أو Cron لتشغيل `queue:work --stop-when-empty`.
- تأكد أن `storage` و `bootstrap/cache` قابلة للكتابة.

### Queue Worker و Scheduler

يفضل في الإنتاج تشغيل عامل الطوابير:

```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

وأضف Cron لتشغيل المجدول:

```cron
* * * * * cd /var/www/alphawave && php artisan schedule:run >> /dev/null 2>&1
```

على Windows استخدم Task Scheduler لتشغيل `php artisan schedule:run` كل دقيقة، وشغّل عامل الطوابير كخدمة باستخدام NSSM أو Supervisor بديل.

### صلاحيات المجلدات

يجب أن يستطيع مستخدم خادم الويب الكتابة في:

- `storage`
- `bootstrap/cache`
- `public/storage` بعد `storage:link`

على Linux:

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R ug+rwx storage bootstrap/cache
```

### المزايا

- صفحات رئيسية عربية RTL بتصميم داكن.
- إدارة الخدمات والأنظمة والمشاريع والصفحات من Filament.
- نماذج تواصل وطلب مشروع مع حماية honeypot و throttling.
- خريطة موقع XML وملف `robots.txt`.
- JSON-LD للمؤسسة والموقع والمشاريع.
- رؤوس حماية أساسية للويب.
- تتبع زيارات خفيف لصفحات HTML.
- دعم الوسائط والصور عبر Spatie Media Library.
- صلاحيات إدارية عبر Spatie Permission.

### ملاحظة النشاطات

يوجد جدول `activity_logs` جاهز لتوسيع تتبع النشاط لاحقاً، مثل تسجيل الدخول، تحديثات المحتوى، أو إجراءات المدير. تتبع الزيارات العام يتم حالياً في جدول `visitors`.

## English

### Project Overview

`ALPHA WAVE TECH` is an Arabic Laravel portfolio website for a technology company. It presents services, customizable systems, projects, hosting, process, FAQs, contact, and project request flows. The app includes a Filament admin panel, SEO metadata, XML sitemap, basic security headers, honeypot form protection, and lightweight visitor tracking.

### Tech Stack

- Laravel 12 and PHP 8.2+
- MySQL or MariaDB
- Filament 3
- Livewire 3
- Spatie Media Library
- Spatie Permission
- Tailwind CSS and Vite
- Composer and Node.js 18+

### Requirements

- PHP 8.2+ with common extensions: `mbstring`, `openssl`, `pdo_mysql`, `ctype`, `json`, `tokenizer`, `xml`, `fileinfo`, `gd` or `imagick`
- MySQL 8 or MariaDB 10.6+
- Composer
- Node.js 18+ and npm
- Nginx, Apache, IIS, or another PHP-capable web server

### Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open `http://localhost:8000`. The admin panel is usually available at `/admin`.

### .env Setup

Update `.env` for your environment:

```dotenv
APP_NAME="ALPHA WAVE TECH"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://alphawave.tech
APP_LOCALE=ar
APP_TIMEZONE=Asia/Baghdad

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alphawave_portfolio
DB_USERNAME=alphawave_user
DB_PASSWORD=secure_password

QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_FROM_ADDRESS="hello@alphawave.tech"
```

For production, cache the framework config:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Admin Credentials

There is no default password. `migrate --seed` prints a random one once, or set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` first. Change it later with `php artisan alphawave:admin <email> [--rename=<new email>]`.

### Linux Deployment

1. Upload the project to a path such as `/var/www/alphawave`.
2. Run `composer install --no-dev --optimize-autoloader`.
3. Create `.env` and configure database, mail, and `APP_URL`.
4. Run `php artisan key:generate` for a fresh install.
5. Run `php artisan migrate --seed --force` and `php artisan storage:link`.
6. Run `npm ci && npm run build`.
7. Point the web root to `public`.
8. Configure Nginx or Apache with PHP-FPM and HTTPS.
9. Run Laravel cache commands.

### Windows Server IIS Deployment

1. Install PHP 8.2+, Composer, IIS, and URL Rewrite.
2. Place the project in a path such as `C:\inetpub\alphawave`.
3. Set the IIS site root to the `public` directory.
4. Grant write permissions to `storage` and `bootstrap/cache`.
5. Configure `.env` and database credentials.
6. Run install, migration, build, and cache commands from PowerShell.
7. Ensure IIS rewrite rules route requests to `public/index.php`.

### Shared Hosting Notes

- The domain should point to the `public` directory.
- If changing the document root is not possible, move only the public entry files carefully and update `index.php` paths.
- Use SSH or the hosting panel to run Composer and Artisan commands.
- If persistent queues are unavailable, use `QUEUE_CONNECTION=sync` or run `queue:work --stop-when-empty` from Cron.
- Confirm `storage` and `bootstrap/cache` are writable.

### Queue Worker and Scheduler

Run a queue worker in production:

```bash
php artisan queue:work --sleep=3 --tries=3 --max-time=3600
```

Add Laravel scheduler to Cron:

```cron
* * * * * cd /var/www/alphawave && php artisan schedule:run >> /dev/null 2>&1
```

On Windows Server, use Task Scheduler for `schedule:run` and a service wrapper such as NSSM for `queue:work`.

### Directory Permissions

The web server user must be able to write to:

- `storage`
- `bootstrap/cache`
- `public/storage` after `storage:link`

### Features

- Arabic RTL portfolio pages with a dark technology-focused UI.
- Filament admin panel for services, systems, projects, pages, settings, and requests.
- Contact and project request forms with throttling and honeypot protection.
- XML sitemap and `robots.txt`.
- Organization, WebSite, BreadcrumbList, and project CreativeWork JSON-LD.
- Basic security headers.
- Lightweight HTML page visitor tracking.
- Media handling through Spatie Media Library.
- Admin roles and permissions through Spatie Permission.

### Activity Logging Note

The database includes an `activity_logs` table that can be extended for login and admin action tracking later. Public visitor analytics are stored separately in `visitors`.
