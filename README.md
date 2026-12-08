# كتابي | Kotobi

منصة ويب لبيع وتبادل الكتب المستعملة بين الطلاب.

## المميزات

- تسجيل حساب جديد مع التحقق من صحة البيانات.
- تسجيل الدخول والخروج باستخدام Sessions.
- تشفير كلمات السر بـ password_hash قبل تخزينها.
- عرض كل الكتب في الصفحة الرئيسية داخل كروت.
- صفحة تفاصيل لكل كتاب.
- إضافة كتاب جديد (العنوان، المؤلف، السعر، الفئة).
- تعديل وحذف الكتاب لصاحبه فقط.
- بحث بالاسم أو المؤلف، وفلتر بالفئة.
- تحقق من المدخلات على السيرفر بـ PHP وعلى المتصفح بـ JavaScript.
- تصميم متجاوب يشتغل على الموبايل.
- حماية من SQL Injection باستخدام Prepared Statements.

## التقنيات

| الجزء | التقنية |
| --- | --- |
| الواجهة | HTML5, CSS3, Vanilla JavaScript |
| السيرفر | PHP |
| قاعدة البيانات | MySQL + PDO |

## هيكل المشروع

```
kotobi/
├── index.php
├── book.php
├── add_book.php
├── edit_book.php
├── delete_book.php
├── register.php
├── login.php
├── logout.php
├── backend/
│   ├── db.php
│   └── functions.php
└── frontend/
    ├── style.css
    ├── validate.js
    └── images/
        └── logo.jpeg
```

## تشغيل المشروع

1. شغّل Apache و MySQL من XAMPP.
2. افتح phpMyAdmin واعمل قاعدة بيانات اسمها kotobi.
3. استورد ملف قاعدة البيانات.
4. حط فولدر المشروع جوه htdocs.
5. افتح http://kotobi.infinityfreeapp.com

## قاعدة البيانات

خمس جداول مترابطة: users و categories و books و requests و reviews.

- books مرتبط بـ users (صاحب الكتاب) وبـ categories.
- requests و reviews مرتبطة بـ books و users.

## أفكار للتطوير

- تحويل الحذف إلى POST مع CSRF token.
- رفع صورة غلاف لكل كتاب.
- نظام تقييمات للكتب.

---

إعداد: عبدالله محمود
