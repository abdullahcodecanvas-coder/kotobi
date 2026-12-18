<div align="center">

# 📚 كتابي | Kotobi

**منصة ويب لبيع وتبادل الكتب المستعملة بين الطلاب**

اعرض كتبك، دوّر على اللي محتاجه، وكوّن مكتبتك بسعر أقل.

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white)

</div>

---

## 🌟 نبذة عن المشروع

**كتابي** موقع بيسهّل على الطلاب بيع كتبهم المستعملة وشراء كتب غيرهم. أي طالب يقدر يسجّل حساب، يضيف كتبه بالسعر والفئة، ويتصفح كتب الآخرين بسهولة من أي جهاز.

## ✨ المميزات

**الحسابات والأمان**
- تسجيل حساب جديد مع التحقق من صحة البيانات.
- تسجيل الدخول والخروج باستخدام Sessions.
- تشفير كلمات السر بـ `password_hash` قبل تخزينها.
- حماية من SQL Injection باستخدام Prepared Statements.

**إدارة الكتب**
- عرض كل الكتب في الصفحة الرئيسية داخل كروت.
- صفحة تفاصيل لكل كتاب.
- إضافة كتاب جديد (العنوان، المؤلف، السعر، الفئة).
- تعديل وحذف الكتاب لصاحبه فقط.

**البحث والتصفح**
- بحث بالاسم أو المؤلف.
- فلتر حسب الفئة.
- تصميم متجاوب يشتغل على الموبايل.

**التحقق من المدخلات**
- على السيرفر بـ PHP، وعلى المتصفح بـ JavaScript.

## 🛠️ التقنيات المستخدمة

| الجزء | التقنية |
| --- | --- |
| الواجهة | HTML5, CSS3, Vanilla JavaScript |
| السيرفر | PHP |
| قاعدة البيانات | MySQL + PDO |
| بيئة التطوير | XAMPP |

## 📁 هيكل المشروع

```
kotobi/
├── index.php          # الصفحة الرئيسية
├── book.php           # تفاصيل الكتاب
├── add_book.php       # إضافة كتاب
├── edit_book.php      # تعديل كتاب
├── delete_book.php    # حذف كتاب
├── register.php       # إنشاء حساب
├── login.php          # تسجيل الدخول
├── logout.php         # تسجيل الخروج
├── backend/
│   ├── db.php         # الاتصال بقاعدة البيانات
│   └── functions.php  # دوال مساعدة
└── frontend/
    ├── style.css
    ├── validate.js
    └── images/
        └── logo.jpeg
```

## 🚀 تشغيل المشروع محليًا

1. شغّل **Apache** و **MySQL** من لوحة تحكم XAMPP.
2. افتح **phpMyAdmin** وأنشئ قاعدة بيانات باسم `kotobi`.
3. استورد ملف قاعدة البيانات (`.sql`) جوه القاعدة.
4. حط فولدر المشروع جوه مجلد `htdocs`.
5. افتح المتصفح على: `http://localhost/kotobi`

🌐 **النسخة المنشورة:** https://kotobi.infinityfreeapp.com/login.php
## 🗄️ قاعدة البيانات

المشروع بيعتمد على خمس جداول مترابطة:

| الجدول | الوظيفة |
| --- | --- |
| `users` | بيانات المستخدمين |
| `categories` | فئات الكتب |
| `books` | الكتب (مرتبط بـ `users` صاحب الكتاب وبـ `categories`) |
| `requests` | طلبات الشراء (مرتبط بـ `books` و `users`) |
| `reviews` | التقييمات (مرتبط بـ `books` و `users`) |

## 🔮 أفكار للتطوير

- [ ] تحويل الحذف إلى POST مع CSRF token.
- [ ] رفع صورة غلاف لكل كتاب.
- [ ] نظام تقييمات للكتب.

---

<div align="center">

صُنع بـ ❤️ بواسطة **CodeCanvas Abdullah**

</div>
