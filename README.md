# Restaurant Menu & Management Portal — Unit 21 (Laravel)

مشروع Laravel كامل لمطلوب Unit 21: كاتيجوريز + وجبات + لوجين (Breeze) + منيو عام.
الملفات كلها جوه الفولدر ده بنفس المسارات اللي المفروض تكون في المشروع.

> **مهم:** المشروع بيتبني بـ Composer الأول، وبعدين تنسخ الملفات دي فوقه. متعملش العكس.

---

## 0) قبل ما تبدأ — اتأكد من الإصدارات

```bash
php -v
composer -V
node -v
```

- Laravel 13 (اللي `composer create-project` بيجيبه دلوقتي) محتاج **PHP 8.3 أو أحدث**.
- لو عندك PHP أقدم من 8.3، استخدم Laravel 12 بدل 13 في الخطوة الأولى:
  `composer create-project laravel/laravel:^12.0 restaurant_system`
- محتاج MySQL شغال (XAMPP / Laragon / MySQL Server) و Node.js للـ npm.

---

## 1) إنشاء المشروع

```bash
composer create-project laravel/laravel restaurant_system
cd restaurant_system
```

## 2) إنشاء قاعدة البيانات

من phpMyAdmin: New → اسم الداتابيز `restaurant_db` → Collation `utf8mb4_unicode_ci`.

أو من التيرمنال:

```bash
mysql -u root -p -e "CREATE DATABASE restaurant_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

## 3) إعداد ملف `.env`

افتح `.env` وعدّل بيانات الداتابيز:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_db
DB_USERNAME=root
DB_PASSWORD=
```

(لو عندك باسورد لليوزر root حطه في `DB_PASSWORD`.)

## 4) تركيب Laravel Breeze (اللوجين والتسجيل)

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

`breeze:install` هيسألك كام سؤال (dark mode / testing framework) — دوس Enter للموجود.
بعدها:

```bash
npm install
npm run build
```

> لازم `npm run build` تنجح، لأن صفحات اللوجين والتسجيل بتاعة Breeze بتستخدم Vite.
> لو ظهرلك خطأ `Vite manifest not found` يبقى الـ build ما اتعملش.

## 5) نسخ ملفات المشروع

فك الضغط، وهتلاقي جوه فولدر `restaurant_system` الفولدرات دي:

```
app/  database/  resources/  routes/  README.md
```

انسخهم جوه فولدر المشروع (اللي عملته في الخطوة 1) ووافق على الاستبدال (Overwrite):

- على Windows: اسحب الفولدرات الأربعة وأفلتها في فولدر المشروع → Replace files in the destination.
- على Linux/macOS:

```bash
cp -r restaurant_system/app restaurant_system/database restaurant_system/resources restaurant_system/routes .
```

الملفات اللي بتستبدل ملفات Breeze الموجودة: `routes/web.php` و `resources/views/dashboard.blade.php`.

## 6) تشغيل الميجريشن

```bash
php artisan migrate
```

هيعمل جداول: `users`, `cache`, `jobs`, `categories`, `meals`.

## 7) تشغيل المشروع

```bash
php artisan serve
```

افتح: <http://127.0.0.1:8000>

---

## الملفات اللي اتضافت/اتعدلت

| الملف | إيه فيه |
| --- | --- |
| `app/Models/Category.php` | `$fillable` + `meals()` علاقة hasMany |
| `app/Models/Meal.php` | `$fillable` + `category()` علاقة belongsTo |
| `database/migrations/2026_12_28_000001_create_categories_table.php` | جدول `categories` |
| `database/migrations/2026_12_28_000002_create_meals_table.php` | جدول `meals` + `category_id` foreign key |
| `app/Http/Controllers/CategoryController.php` | `index()` / `store()` / `destroy()` |
| `app/Http/Controllers/MealController.php` | `index()` / `store()` / `destroy()` |
| `app/Http/Controllers/HomeController.php` | المنيو العام بـ eager loading |
| `routes/web.php` | المسارات المسماة + حماية `auth` |
| `resources/views/layouts/admin.blade.php` | اللayout المشترك (navbar + logout + `@yield('content')`) |
| `resources/views/admin/categories/index.blade.php` | فورم + جدول الكاتيجوريز |
| `resources/views/admin/meals/index.blade.php` | فورم + dropdown + جدول الوجبات |
| `resources/views/home.blade.php` | المنيو العام بالكاردز |
| `resources/views/dashboard.blade.php` | داشبورد بسيط بنفس اللayout |

## المسارات (Routes)

| Method | URL | Route name | الوظيفة |
| --- | --- | --- | --- |
| GET | `/` | `home` | المنيو العام |
| GET | `/dashboard` | `dashboard` | داشبورد (auth) |
| GET | `/admin/categories` | `categories.index` | عرض الكاتيجوريز (auth) |
| POST | `/admin/categories` | `categories.store` | إضافة كاتيجوري (auth) |
| DELETE | `/admin/categories/{category}` | `categories.destroy` | حذف كاتيجوري (auth) |
| GET | `/admin/meals` | `meals.index` | عرض الوجبات (auth) |
| POST | `/admin/meals` | `meals.store` | إضافة وجبة (auth) |
| DELETE | `/admin/meals/{meal}` | `meals.destroy` | حذف وجبة (auth) |

للتأكد إنهم مسجلين:

```bash
php artisan route:list
```

## الاختبار النهائي (زي ما المطلوب في الـ PDF)

1. `php artisan serve` وافتح `/register` → اعمل يوزر جديد → هيتحول للداشبورد.
2. من `Categories` ضيف كذا كاتيجوري (Pizza / Drinks / Desserts).
3. من `Meals` ضيف وجبات واختار لكل واحدة كاتيجوري.
4. افتح `/` → كل الوجبات ظاهرة بكاردز، وكل كارد فيه الاسم والسعر والكاتيجوري.
5. امسح وجبة من `Meals` → تتأكد إنها اختفت من الجدول ومن الصفحة العامة.
6. امسح كاتيجوري → **كل وجباته بتتحذف معاه** (ده بسبب `cascadeOnDelete` على الـ foreign key).
   وده اللي بيتأكد إن العلاقة بين الجدولين شغالة فعلاً.
7. اعمل Logout → جرّب تفتح `/admin/categories` → لازم يوديك على `/login`.

## لو حصلت مشكلة

- **`could not find driver`**: فعّل امتداد `pdo_mysql` في `php.ini`.
- **`Vite manifest not found`**: شغّل `npm install && npm run build` جوه فولدر المشروع.
- **`Access denied for user 'root'`**: اتأكد من `DB_USERNAME` و `DB_PASSWORD` في `.env`، وبعد التعديل شغّل `php artisan config:clear`.
- **صفحة بيضاء أو 500**: بص على `storage/logs/laravel.log`، واتأكد إن فولدر `storage` و `bootstrap/cache` قابلين للكتابة.
- **`Class "App\Models\Category" not found`**: اتأكد إن الملفات اتنسخت في `app/Models` بالظبط، وشغّل `composer dump-autoload`.
