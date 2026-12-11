# سامانه مدیریت تربیت بدنی (PE Dashboard)

قالب HTML کامل و آماده برای مدیریت دانشجویان تربیت بدنی، کلاس‌ها، محاسبات بدنی و گزارش‌گیری.

استایل بر اساس پروژه [Graphic-land](https://github.com/ArefShojaei/Graphic-land) — Bootstrap 5 RTL + فونت وزیر.

## صفحات

### احراز هویت
| فایل | توضیح |
|------|-------|
| `index.html` | صفحه اصلی / لندینگ |
| `login.html` | ورود |
| `register.html` | ثبت‌نام |
| `forget-password.html` | بازیابی رمز عبور |

### پنل ادمین (`admin/`)
| فایل | توضیح |
|------|-------|
| `dashboard.html` | داشبورد با آمار و نمودار |
| `students.html` | لیست دانشجویان + فیلتر + خروجی CSV/Excel |
| `student-add.html` | افزودن دانشجو |
| `student-view.html` | مشاهده پروفایل دانشجو |
| `student-edit.html` | ویرایش دانشجو |
| `calculator.html` | محاسبات BMI / BMR / چربی / وزن ایده‌آل |
| `reports.html` | گزارش‌ها و خروجی |
| `classes.html` | مدیریت کلاس‌ها و گروه‌ها |
| `profile.html` | پروفایل ادمین + تغییر رمز |
| `settings.html` | تنظیمات سامانه |

## نحوه استفاده

1. فایل ZIP را باز کنید.
2. پوشه `pe-dashboard` را در یک وب‌سرور محلی (مثل Live Server در VS Code) یا مستقیم فایل‌ها را در مرورگر باز کنید.
3. از `index.html` یا `login.html` شروع کنید. دکمه ورود شما را به داشبورد می‌برد.

## تکنولوژی‌ها

- HTML5 + CSS3
- Bootstrap 5.3 (RTL)
- فونت وزیر (Vazir)
- Font Awesome 6
- Chart.js (نمودار داشبورد)
- جاوااسکریپت خالص (بدون فریمورک)

## نکات

- همه فرم‌ها شبیه‌سازی شده‌اند (بدون بک‌اند).
- خروجی CSV واقعاً فایل دانلود می‌کند.
- طراحی کاملاً ریسپانسیو و موبایل‌فرندلی.
- سایدبار در موبایل با دکمه همبرگر باز می‌شود.

## ساختار پوشه

```
pe-dashboard/
├── index.html
├── login.html
├── register.html
├── forget-password.html
├── README.md
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── admin/
    ├── dashboard.html
    ├── students.html
    ├── student-add.html
    ├── student-view.html
    ├── student-edit.html
    ├── calculator.html
    ├── reports.html
    ├── classes.html
    ├── profile.html
    └── settings.html
```

---
ساخته شده برای استفاده آموزشی و توسعه‌ی سریع پنل ادمین تربیت بدنی.
