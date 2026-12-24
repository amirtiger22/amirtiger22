# انتشار روی هاست شخصی

این پوشه بستهٔ انتشار سایت استایلیست است. سایت یک اپلیکیشن تک‌صفحه‌ای (SPA) با
React + Vite است؛ خروجی نهایی چند فایل ثابت (HTML، JS، CSS، تصویر) است و به
PHP، پایگاه‌داده یا Node روی هاست **نیاز ندارد**.

> نکتهٔ مهم: همهٔ مسیرها در سمت مرورگر ساخته می‌شوند، پس هاست باید هر مسیری که
> فایل واقعی نیست را به `index.html` بفرستد (SPA fallback). فایل تنظیماتش برای
> هر نوع هاست پایین‌تر آمده است. بدون این تنظیم، بازکردن مستقیم `/shop` یا
> `/product/brown-wool-coat` خطای ۴۰۴ می‌دهد.

## ۱) ساخت بسته

روی سیستمی که Node 22 دارد (یا داخل کانتینر پروژه):

```sh
npm ci
npm run build          # خروجی در پوشهٔ dist/
```

سپس محتوای پوشهٔ `dist/` را همراه فایل `.htaccess` (از `deploy/apache/`) در
ریشهٔ دامنه آپلود کنید.

یا یک‌مرحله‌ای:

```sh
sh deploy/package-host.sh    # فایل stylist-host.zip را می‌سازد
```

## ۲) هاست اشتراکی cPanel / Apache

1. `stylist-host.zip` را در `public_html` آپلود و Extract کنید (یا محتوای `dist`
   را آپلود کنید).
2. فایل `deploy/apache/.htaccess` را به ریشهٔ سایت (کنار `index.html`) کپی کنید.
   در cPanel اگر فایل مخفی `.htaccess` دیده نمی‌شود، از File Manager گزینهٔ
   *Show Hidden Files* را روشن کنید.
3. SSL را از cPanel (Let's Encrypt) فعال کنید.

## ۳) سرور اختصاصی با Nginx

محتوای `dist/` را در `/var/www/stylist` بگذارید و `deploy/nginx.conf` را در
`/etc/nginx/conf.d/stylist.conf` کپی کنید، سپس:

```sh
nginx -t && systemctl reload nginx
```

کلید اصلی همان خط `try_files $uri $uri/ /index.html;` است.

## ۴) سرور با Docker

```sh
cd deploy
docker compose -f docker-compose.host.yml up -d --build
```

سایت روی پورت `8080` بالا می‌آید. برای دامنه، یک Nginx/Caddy جلوی آن بگذارید یا
پورت را در `docker-compose.host.yml` تغییر دهید.

## ۵) اگر سایت در زیرپوشه منتشر می‌شود

اگر آدرس سایت چیزی مثل `https://example.com/stylist/` است، باید پیش از ساخت
مسیر پایه را ست کنید:

```sh
npx vite build --base=/stylist/
```

و در `.htaccess` مقدار `RewriteBase /stylist/` را هم اصلاح کنید.

## نسخهٔ وردپرس

اگر هاست شما وردپرسی است، به‌جای این بسته از قالب وردپرس استفاده کنید: پوشهٔ
`wordpress/` را ببینید و با `sh deploy/package-wordpress.sh` فایل
`stylist-wordpress.zip` را بسازید. در آن نسخه، محصولات و سفارش‌ها از پیشخوان
وردپرس مدیریت می‌شوند.

## چه چیزی در سایت وجود دارد و چه چیزی ندارد

- سبد خرید، علاقه‌مندی‌ها و سفارش‌های نمونه در `localStorage` مرورگر کاربر ذخیره
  می‌شوند؛ بین دستگاه‌ها همگام نمی‌شوند.
- کاتالوگ محصولات در `src/data/products.ts` است و با هر بار ساخت دوباره در بسته
  قرار می‌گیرد؛ ویرایش محصولات یعنی ویرایش همین فایل و ساخت دوباره.
- پرداخت، ارسال ایمیل و ثبت‌نام واقعی وجود ندارد؛ تسویه‌حساب یک نمایش آموزشی است.
