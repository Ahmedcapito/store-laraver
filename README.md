# متجر إلكتروني - Laravel 12

مشروع متجر إلكتروني كامل مبني بـ Laravel 12، فيه:

- 🛍️ واجهة متجر عامة (عرض منتجات، بحث، فلترة بالأقسام، صفحة منتج، سلة مشتريات)
- 🔐 تسجيل دخول / إنشاء حساب لليوزرز
- 🧾 إتمام الشراء (Checkout) وتتبع الطلبات
- 🛠️ لوحة تحكم أدمن كاملة: إدارة المنتجات، الأقسام، الطلبات (تغيير الحالة)، والمستخدمين (ترقية/حذف)
- تصميم عربي RTL بـ Tailwind

---

## ⚠️ ملحوظة مهمة قبل ما تبدأ

المشروع اتكتب بالكامل يدويًا (كل الكود جاهز 100%)، لكن **متطلبات Laravel (vendor folder) لسه محتاجة تتحمل عن طريق Composer**، لأن بيئة الإنشاء اللي عملت بيها المشروع معندهاش اتصال بـ Packagist.org. يعني الخطوة الوحيدة الناقصة هي إنك تشغل الأوامر تحت دي على جهازك.

هتاخد دقيقتين بس.

---

## 🚀 خطوات التشغيل (على جهازك)

### 1. المتطلبات
- PHP >= 8.2
- Composer
- (اختياري) MySQL - المشروع مظبوط افتراضيًا يشتغل بـ **SQLite** فمش هتحتاج تظبط قاعدة بيانات خالص

### 2. تثبيت المكتبات
```bash
cd store-laravel
composer install
```

### 3. ملف الإعدادات (.env)
ملف `.env` موجود بالفعل ومظبوط على SQLite. لو الملف مش موجود لأي سبب:
```bash
cp .env.example .env
```

### 4. توليد مفتاح التطبيق
```bash
php artisan key:generate
```

### 5. تشغيل الميجريشن والبيانات التجريبية
```bash
php artisan migrate --seed
```
هيتعمل تلقائيًا:
- حساب أدمن: `admin@store.test` / `password`
- حساب يوزر تجريبي: `user@store.test` / `password`
- 4 أقسام و8 منتجات تجريبية

### 6. ربط مجلد الصور (لرفع صور المنتجات)
```bash
php artisan storage:link
```

### 7. تشغيل السيرفر
```bash
php artisan serve
```
افتح المتصفح على: **http://localhost:8000**

لوحة التحكم: **http://localhost:8000/admin** (سجل دخول بحساب الأدمن الأول)

---

## 🗂️ لو حابب تستخدم MySQL بدل SQLite

في ملف `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=store
DB_USERNAME=root
DB_PASSWORD=
```
واعمل الداتابيز الأول:
```sql
CREATE DATABASE store;
```
وبعدين نفس خطوات migrate/seed اللي فوق.

---

## 📁 هيكل المشروع (أهم الأجزاء)

```
app/Http/Controllers/          - الكونترولرز (المتجر + الأدمن)
app/Http/Controllers/Admin/    - كونترولرز لوحة التحكم
app/Http/Middleware/AdminMiddleware.php  - يحمي صفحات الأدمن
app/Models/                    - User, Product, Category, Order, OrderItem
database/migrations/           - كل جداول قاعدة البيانات
database/seeders/               - بيانات تجريبية (أدمن + منتجات)
resources/views/                - كل صفحات الـ Blade (متجر + أدمن)
routes/web.php                  - كل الروابط
```

## 🔑 صلاحيات المستخدمين
- عمود `role` في جدول `users` بياخد قيمة `admin` أو `user`.
- أي صفحة تحت `/admin` محمية بـ middleware اسمه `admin` (موجود في `app/Http/Middleware/AdminMiddleware.php`) بيتأكد إن `role = admin`.
- من لوحة تحكم "المستخدمين" تقدر ترقي أي يوزر لأدمن أو تلغي صلاحياته.

## 🛒 السلة
السلة شغالة بالـ Session (من غير جدول في قاعدة البيانات) - أبسط وأسرع للتسليم، وتفضل موجودة طول ما الجلسة شغالة.

## 💳 الدفع
مفيش بوابة دفع إلكتروني مربوطة - نظام الطلب حاليًا "الدفع عند الاستلام" (COD). لو محتاج تربط Stripe/Paymob قولّي وأضيفهملك.

---

## ❓ لو واجهتك أي مشكلة
- تأكد إن PHP و Composer متثبتين (`php -v` و `composer -v`)
- لو ظهر خطأ `SQLSTATE` تأكد إن ملف `database/database.sqlite` موجود (لو مش موجود: `touch database/database.sqlite`)
- لو الصور مش بتظهر بعد الرفع، تأكد إنك شغلت `php artisan storage:link`
