# انتشار آلوین روی cPanel

1. در **FTP Accounts** یک حساب مخصوص انتشار بسازید و **Directory** آن را دقیقاً روی ریشهٔ وب دامنه بگذارید. برای نصب فعلی باید همان پوشه‌ای باشد که `index.php` و `.htaccess` در آن هستند.
2. در اطلاعات اتصال حساب، نام میزبان **Explicit FTPS** را بردارید. میزبان باید با گواهی TLS سرور مطابقت داشته باشد.
3. در GitHub به **Settings → Secrets and variables → Actions → Secrets** بروید و `CPANEL_FTP_HOST`، `CPANEL_FTP_USERNAME` و `CPANEL_FTP_PASSWORD` را اضافه کنید. مقدار میزبان فقط نام میزبان است. نام کاربری کامل FTP را از cPanel بردارید.
4. در **Actions → Deploy to cPanel → Run workflow** شاخهٔ `main` را انتخاب کنید. اگر درگاه FTPS غیراستاندارد است، در **Variables** مقدار `CPANEL_FTP_PORT` را وارد کنید. پیش‌فرض ۲۱ است.
5. برای اجرای خودکار بعد از هر پوش روی `main`، در **Variables** مقدار `CPANEL_AUTO_DEPLOY` را روی `true` بگذارید.

Workflow فایل‌های برنامه و وابستگی‌های Composer را منتقل می‌کند. فایل `.env`، پوشهٔ `storage`، دیتابیس و SQL در بستهٔ انتقال نیستند و فایل‌های موجودِ سرور حذف نمی‌شوند. این Workflow برای به‌روزرسانی نصب موجود طراحی شده است. اگر روی سرور مسیرها یا تنظیمات Laravel از قبل کش شده‌اند، پس از اولین انتشار در ترمینال cPanel از ریشهٔ برنامه `php artisan optimize:clear` را اجرا کنید.

برای فعال شدن پاسخ آنلاین آلوینو، `AVALAI_API_KEY` را در `.env` سرور تنظیم کنید. وضعیت اتصال در `/api/v1/alvino` با فیلد `live` نمایش داده می‌شود. کلید AvalAI در فایل انتقالی قرار نمی‌گیرد.
