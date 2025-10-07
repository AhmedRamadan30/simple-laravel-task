# Laravel Application Submission System

## نظرة عامة على المشروع

هذا المشروع عبارة عن نظام Laravel لإدارة طلبات التقديم (Applications)، حيث يمكن للمستخدمين المسجلين تقديم طلبات تحتوي على معلومات شخصية وملفات مرفقة.

## المتطلبات الوظيفية المنفذة

### 1. نظام التسجيل والدخول
- ✅ تم استخدام **Laravel Breeze** لنظام المصادقة (Authentication)
- ✅ يمكن للمستخدمين التسجيل وتسجيل الدخول
- ✅ جميع صفحات التطبيق محمية بـ middleware للتأكد من تسجيل الدخول

### 2. نموذج تقديم الطلب (Application Form)
يحتوي النموذج على الحقول التالية:
- ✅ **Contact Email**: البريد الإلكتروني للتواصل
- ✅ **Contact Phone**: رقم الهاتف بصيغة دولية (مثل: +1234567890)
- ✅ **Date of Birth**: تاريخ الميلاد
- ✅ **Gender**: الجنس (Male, Female, Other)
- ✅ **Country**: الدولة
- ✅ **Files**: رفع ملفات متعددة (صور وملفات PDF فقط)
- ✅ **Comments**: تعليقات اختيارية

### 3. إرسال النموذج عبر AJAX
- ✅ يتم إرسال النموذج بشكل غير متزامن (AJAX)
- ✅ عرض رسائل النجاح والخطأ بدون إعادة تحميل الصفحة
- ✅ عرض أخطاء التحقق (Validation) لكل حقل

### 4. إرسال البريد الإلكتروني
- ✅ عند تقديم الطلب، يتم إرسال بريد إلكتروني إلى المدير (Admin)
- ✅ البريد يحتوي على جميع بيانات الطلب
- ✅ يتم إرفاق جميع الملفات المرفوعة مع البريد
- ✅ يتم إرفاق ملف PDF يحتوي على تفاصيل الطلب مع اسم المستخدم

### 5. توليد PDF
- ✅ تم استخدام مكتبة **Gpdf** (https://github.com/omaralalwi/Gpdf) لتوليد ملفات PDF
- ✅ ملف PDF يحتوي على جميع معلومات الطلب واسم المستخدم

## البنية المعمارية (Architecture)

### 1. Repository Design Pattern
تم استخدام Repository Pattern لفصل منطق التعامل مع البيانات:

```
app/
├── Repositories/
│   ├── Contracts/
│   │   └── ApplicationRepositoryInterface.php
│   └── ApplicationRepository.php
```

**الفوائد:**
- فصل منطق الوصول للبيانات عن منطق العمل (Business Logic)
- سهولة الاختبار (Testing)
- إمكانية تغيير طريقة التخزين بسهولة
- التزام بمبادئ SOLID

**تسجيل Repository في Service Provider:**
```php
// app/Providers/AppServiceProvider.php
$this->app->bind(ApplicationRepositoryInterface::class, ApplicationRepository::class);
```

### 2. Form Request Validation
تم إنشاء `StoreApplicationRequest` للتحقق من البيانات:

```php
// app/Http/Requests/StoreApplicationRequest.php
public function rules(): array
{
    return [
        'contact_email' => ['required', 'email', 'max:255'],
        'contact_phone' => ['required', 'string', 'regex:/^\+?[1-9]\d{1,14}$/'],
        'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
        'gender' => ['required', 'in:male,female,other'],
        'country' => ['required', 'string', 'max:255'],
        'comments' => ['nullable', 'string', 'max:2000'],
        'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
    ];
}
```

**الفوائد:**
- فصل منطق التحقق عن Controller
- رسائل خطأ مخصصة
- التحقق التلقائي قبل تنفيذ الـ Controller

### 3. Service Layer
تم إنشاء Services للتعامل مع العمليات المعقدة:

**FileUploadService:**
- رفع الملفات
- حذف الملفات
- الحصول على مسار الملفات

**PdfGeneratorService:**
- توليد PDF من البيانات
- حفظ PDF مؤقتاً
- حذف الملفات المؤقتة

### 4. Mailable Class
تم إنشاء `ApplicationSubmitted` لإرسال البريد الإلكتروني:

```php
// app/Mail/ApplicationSubmitted.php
public function attachments(): array
{
    // إرفاق PDF + الملفات المرفوعة
}
```

## هيكل قاعدة البيانات

### جدول users (من Laravel Breeze)
```sql
- id
- name
- email
- password
- timestamps
```

### جدول applications
```sql
- id
- user_id (Foreign Key → users.id)
- contact_email
- contact_phone
- date_of_birth
- gender (enum: male, female, other)
- country
- comments (nullable)
- files (JSON - مصفوفة الملفات المرفوعة)
- timestamps
```

## المسارات (Routes)

```php
// routes/web.php

// Laravel Breeze Authentication Routes
require __DIR__.'/auth.php';

// Protected Routes (Auth Required)
Route::middleware('auth')->group(function () {
    // عرض قائمة طلبات المستخدم
    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');
    
    // عرض نموذج تقديم طلب جديد
    Route::get('/applications/create', [ApplicationController::class, 'create'])
        ->name('applications.create');
    
    // حفظ الطلب (AJAX)
    Route::post('/applications', [ApplicationController::class, 'store'])
        ->name('applications.store');
});
```

## الملفات والمجلدات الرئيسية

### Controllers
```
app/Http/Controllers/
└── ApplicationController.php
```

### Requests
```
app/Http/Requests/
└── StoreApplicationRequest.php
```

### Models
```
app/Models/
├── User.php
└── Application.php
```

### Repositories
```
app/Repositories/
├── Contracts/
│   └── ApplicationRepositoryInterface.php
└── ApplicationRepository.php
```

### Services
```
app/Services/
├── FileUploadService.php
└── PdfGeneratorService.php
```

### Mail
```
app/Mail/
└── ApplicationSubmitted.php
```

### Views
```
resources/views/
├── applications/
│   ├── create.blade.php    # نموذج التقديم
│   └── index.blade.php     # قائمة الطلبات
├── emails/
│   └── application-submitted.blade.php  # قالب البريد الإلكتروني
└── pdf/
    └── application.blade.php            # قالب PDF
```

### Migrations
```
database/migrations/
└── 2025_10_07_214738_create_applications_table.php
```

## التثبيت والإعداد

### 1. تثبيت المتطلبات
```bash
composer install
npm install
```

### 2. إعداد البيئة
```bash
cp .env.example .env
php artisan key:generate
```

### 3. إعداد قاعدة البيانات
قم بتعديل `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task
DB_USERNAME=root
DB_PASSWORD=
```

### 4. تشغيل Migrations
```bash
php artisan migrate
```

### 5. إنشاء Storage Link
```bash
php artisan storage:link
```

### 6. إعداد البريد الإلكتروني
قم بتعديل `.env`:
```env
# للتطوير: استخدم log driver لحفظ الإيميلات في ملفات log
MAIL_MAILER=log

# بريد المدير الذي سيستقبل الإشعارات
MAIL_ADMIN_EMAIL="admin@example.com"

# للإنتاج: استخدم SMTP
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.mailtrap.io
# MAIL_PORT=2525
# MAIL_USERNAME=your_username
# MAIL_PASSWORD=your_password
```

### 7. تشغيل المشروع
```bash
# تشغيل السيرفر
php artisan serve

# في terminal آخر: تشغيل Vite للـ assets
npm run dev
```

### 8. الوصول للتطبيق
افتح المتصفح على: `http://localhost:8000`

## استخدام التطبيق

### 1. التسجيل
- اذهب إلى `/register`
- املأ البيانات: الاسم، البريد الإلكتروني، كلمة المرور
- اضغط Register

### 2. تسجيل الدخول
- اذهب إلى `/login`
- ادخل البريد الإلكتروني وكلمة المرور
- اضغط Login

### 3. تقديم طلب جديد
- من القائمة العلوية، اضغط على "Applications"
- اضغط "New Application" أو "Submit Your First Application"
- املأ النموذج:
  - Contact Email: بريد التواصل
  - Contact Phone: رقم بصيغة دولية (مثل: +201234567890)
  - Date of Birth: تاريخ الميلاد
  - Gender: اختر الجنس
  - Country: اسم الدولة
  - Files: اختر ملفات (صور أو PDF)
  - Comments: أي تعليقات إضافية (اختياري)
- اضغط "Submit Application"

### 4. عرض الطلبات السابقة
- من القائمة، اضغط "Applications"
- ستظهر قائمة بجميع طلباتك السابقة

## آلية عمل النظام

### 1. تقديم الطلب
```
User → AJAX Request → ApplicationController@store
                      ↓
              StoreApplicationRequest (Validation)
                      ↓
              FileUploadService (Upload Files)
                      ↓
              ApplicationRepository (Save to DB)
                      ↓
              PdfGeneratorService (Generate PDF)
                      ↓
              Mail::send (Send Email with Attachments)
                      ↓
              Success Response → User
```

### 2. معالجة الملفات
```php
// 1. رفع الملفات
$uploadedFiles = $this->fileUploadService->uploadFiles($request->file('files'));

// 2. حفظ معلومات الملفات في JSON
$application = $this->applicationRepository->create([
    'files' => $uploadedFiles, // Array of file info
    // ... other fields
]);

// 3. إرفاق الملفات مع البريد
Mail::to($adminEmail)->send(
    new ApplicationSubmitted($application, $pdfPath, $uploadedFiles)
);
```

### 3. توليد PDF
```php
// 1. تحويل Blade view إلى HTML
$html = view('pdf.application', ['application' => $application])->render();

// 2. توليد PDF باستخدام Gpdf
Gpdf::loadHtml($html)
    ->setPaper('a4', 'portrait')
    ->save($filePath);

// 3. إرفاق PDF مع البريد
// 4. حذف PDF المؤقت بعد الإرسال
```

## الحماية والأمان (Security)

### 1. Authentication
- جميع الصفحات محمية بـ `auth` middleware
- لا يمكن الوصول لنموذج التقديم بدون تسجيل دخول

### 2. Authorization
```php
// في StoreApplicationRequest
public function authorize(): bool
{
    return auth()->check(); // يجب أن يكون المستخدم مسجل دخول
}
```

### 3. Validation
- التحقق من صيغة البريد الإلكتروني
- التحقق من صيغة رقم الهاتف الدولي
- التحقق من تاريخ الميلاد (يجب أن يكون في الماضي)
- التحقق من نوع الملفات (صور وPDF فقط)
- التحقق من حجم الملفات (10MB كحد أقصى)

### 4. CSRF Protection
- جميع النماذج تحتوي على `@csrf` token
- Laravel يتحقق تلقائياً من صحة الـ token

### 5. Mass Assignment Protection
```php
// في Application Model
protected $fillable = [
    'user_id',
    'contact_email',
    // ... only allowed fields
];
```

## التقنيات المستخدمة

### Backend
- **Laravel 11**: Framework PHP
- **Laravel Breeze**: Authentication System
- **Repository Pattern**: Design Pattern للبنية المعمارية
- **Form Request Validation**: للتحقق من البيانات
- **Service Layer**: لفصل منطق العمل

### Frontend
- **Blade Templates**: Laravel Template Engine
- **Tailwind CSS**: Utility-first CSS Framework
- **Alpine.js**: Lightweight JavaScript Framework (من Breeze)
- **Vanilla JavaScript**: للـ AJAX requests

### Packages
- **omaralalwi/gpdf**: لتوليد ملفات PDF
- **laravel/breeze**: للمصادقة والتفويض

### Database
- **MySQL**: قاعدة البيانات الرئيسية

## معالجة الأخطاء (Error Handling)

### 1. في Controller
```php
try {
    DB::beginTransaction();
    
    // Upload files
    // Create application
    // Generate PDF
    // Send email
    
    DB::commit();
    return response()->json(['success' => true]);
    
} catch (\Exception $e) {
    DB::rollBack();
    
    // Clean up uploaded files
    if (!empty($uploadedFiles)) {
        $this->fileUploadService->deleteFiles($uploadedFiles);
    }
    
    return response()->json(['success' => false], 500);
}
```

### 2. في Frontend (AJAX)
```javascript
try {
    const response = await fetch('url', options);
    const data = await response.json();
    
    if (response.ok) {
        // Show success message
    } else {
        // Show validation errors
    }
} catch (error) {
    // Show general error message
}
```

## الميزات الإضافية

### 1. Transaction Safety
- استخدام Database Transactions لضمان سلامة البيانات
- في حالة فشل أي عملية، يتم التراجع عن جميع التغييرات

### 2. File Cleanup
- في حالة فشل حفظ البيانات، يتم حذف الملفات المرفوعة تلقائياً
- حذف ملفات PDF المؤقتة بعد إرسال البريد

### 3. User Experience
- Loading spinner أثناء إرسال النموذج
- رسائل خطأ واضحة لكل حقل
- رسالة نجاح بعد التقديم
- إعادة تعيين النموذج بعد التقديم الناجح

### 4. Responsive Design
- التصميم متجاوب على جميع الأجهزة
- استخدام Tailwind CSS للتصميم

## اختبار التطبيق

### 1. اختبار رفع الملفات
- جرب رفع صورة (JPG, PNG)
- جرب رفع PDF
- جرب رفع ملف غير مسموح به (يجب أن يظهر خطأ)
- جرب رفع ملف أكبر من 10MB (يجب أن يظهر خطأ)

### 2. اختبار Validation
- جرب إرسال النموذج فارغاً
- جرب إدخال بريد إلكتروني غير صحيح
- جرب إدخال رقم هاتف غير صحيح
- جرب إدخال تاريخ ميلاد في المستقبل

### 3. اختبار البريد الإلكتروني
- بعد تقديم طلب، تحقق من ملف الـ log:
```bash
storage/logs/laravel.log
```
- ابحث عن رسالة البريد المُرسلة

### 4. اختبار PDF
- تحقق من أن PDF يحتوي على جميع البيانات
- تحقق من أن اسم المستخدم ظاهر في PDF

## التطوير المستقبلي (Future Enhancements)

### 1. Admin Panel
- لوحة تحكم للمدير لعرض جميع الطلبات
- إمكانية قبول أو رفض الطلبات
- إحصائيات عن الطلبات

### 2. Notifications
- إشعارات للمستخدم عند تغيير حالة طلبه
- إشعارات في الـ dashboard

### 3. File Preview
- معاينة الملفات قبل الرفع
- معاينة الملفات المرفقة بالطلب

### 4. Advanced Features
- تصدير الطلبات إلى Excel
- بحث وتصفية متقدم
- نظام تعليقات على الطلبات
- تتبع حالة الطلب (Pending, Approved, Rejected)

### 5. Testing
- كتابة Unit Tests
- كتابة Feature Tests
- Integration Tests

### 6. Performance
- استخدام Queue لإرسال البريد الإلكتروني
- استخدام Cache للبيانات المتكررة
- تحسين استعلامات قاعدة البيانات

## المشاكل الشائعة وحلولها

### 1. خطأ في رفع الملفات
**المشكلة:** "The file exceeds the maximum allowed size"

**الحل:**
```php
// تحقق من php.ini
upload_max_filesize = 10M
post_max_size = 10M
```

### 2. خطأ في إرسال البريد
**المشكلة:** "Connection refused"

**الحل:**
- تأكد من إعدادات SMTP في `.env`
- للتطوير، استخدم `MAIL_MAILER=log`

### 3. خطأ في storage link
**المشكلة:** "The file does not exist"

**الحل:**
```bash
php artisan storage:link
```

### 4. خطأ في Database
**المشكلة:** "SQLSTATE[HY000] [1045] Access denied"

**الحل:**
- تحقق من بيانات قاعدة البيانات في `.env`
- تأكد من وجود قاعدة البيانات

## الخلاصة

هذا المشروع يوضح استخدام:
- ✅ **Laravel Breeze** للـ Authentication
- ✅ **Repository Pattern** للبنية المعمارية
- ✅ **Form Request Validation** للتحقق من البيانات
- ✅ **Service Layer** لفصل منطق العمل
- ✅ **Gpdf** لتوليد ملفات PDF
- ✅ **Mailable** لإرسال البريد الإلكتروني مع المرفقات
- ✅ **AJAX** للتفاعل بدون إعادة تحميل الصفحة
- ✅ **Transaction Safety** لضمان سلامة البيانات

## معلومات الاتصال

- **Developer**: [Your Name]
- **Email**: [Your Email]
- **Date**: October 8, 2025

---

**ملاحظة:** هذا المشروع تعليمي ويمكن تطويره أكثر حسب المتطلبات.
