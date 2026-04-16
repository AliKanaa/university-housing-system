# University Housing Management System 

نظام متكامل لإدارة السكن الجامعي، مبني باستخدام Laravel، ويخدم ثلاث فئات رئيسية: الطلاب، الموظفين، والدكاترة.

يركز المشروع على تبسيط دورة طلب السكن كاملة: من التسجيل والتحقق، مرورا باستكمال البيانات ورفع الوثائق، وحتى مراجعة الطلب من الإدارة وتوزيع السرير وإرسال إشعار القبول أو الرفض ومساعدة وزيادة الامان والتحقق للأدارة عن طؤيق ai عن طريق سحب البيانات من الهوية والجواز السفر ومقارنتها مع البيانات المدخلة .


An integrated university housing management system built with Laravel, serving three main user groups: students, employees, and faculty members.

The project streamlines the full housing request lifecycle, from registration and verification to profile completion and document upload, followed by administrative review, bed assignment, and acceptance or rejection notifications. It also improves security and verification for administrators through AI by extracting data from ID cards and passports and comparing it with user-submitted information.

## Project Overview

- Register and login flow with email verification support.
- OTP verification layer before allowing profile completion.
- Multi-step onboarding based on user type.
- Booking request creation with building eligibility checks.
- Document upload with optional OCR extraction for ID/passport images.
- Admin dashboard for filtering, reviewing, accepting/rejecting, and auto-assigning requests.

## Clean Code Practices Applied

تم تطوير المشروع بأسلوب يركز على وضوح الكود وقابليته للصيانة:

- Clear separation of concerns بين Routes وControllers وModels وMiddleware.
- Explicit validations في كل خطوة حرجة (OTP, profile, booking, documents, admin actions).
- Reusable Eloquent relationships بدل الاستعلامات العشوائية داخل الواجهات.
- Middleware-based guards للتحقق من اكتمال البروفايل والتحقق من صلاحيات الأدمن.
- Transaction handling داخل عمليات قبول/رفض الطلبات لضمان سلامة البيانات.
- Dedicated Mailable classes لفصل منطق الرسائل البريدية عن منطق الأعمال.

## Core Features

1. Authentication and Verification
- User registration/login via Laravel auth flow.
- OTP verification (6 digits) with expiration and resend support.

2. Profile and Student Data Completion
- Personal profile completion for all users.
- Additional academic data step for students.

3. Booking Workflow
- Create booking request based on current academic year.
- Building eligibility by user type and gender.
- Prevent duplicate active booking requests.

4. Document Management + OCR
- Multi-file upload (PDF/JPG/JPEG/PNG) with size validation.
- OCR extraction through external Python API endpoint.
- OCR confidence data saved with uploaded documents.

5. Admin Operations
- Dashboard statistics (requests, users, beds, buildings).
- Filtered request queues for students, employees, and doctors.
- Accept/reject requests with admin notes.
- Automatic bulk assignment for pending requests.

6. Email Notifications
- OTP email after registration.
- Acceptance email with building/room/bed details.
- Rejection email with admin reason.

## Roles and Access

| Role | Main Capabilities |
| --- | --- |
| Student | Complete profile + student info, submit booking, upload documents, track status |
| Employee | Complete profile, submit booking, upload documents, track status |
| Doctor | Complete profile, submit booking, upload documents, track status |
| Admin | Login to admin panel, review/filter requests, accept/reject, auto-assign beds |

## Request Lifecycle

1. User registers and signs in.
2. User verifies identity with OTP.
3. User completes profile (and student data if applicable).
4. User submits booking request.
5. User uploads required documents.
6. Admin reviews request and either:
- Accepts and assigns bed.
- Rejects with reason.
7. User receives status email notification.

## Key Routes

| Method | Route | Description |
| --- | --- | --- |
| GET | / | Landing page |
| GET/POST | /verify-otp | OTP verification |
| GET/POST | /profile/complete | Complete user profile |
| GET/POST | /student/complete | Complete student-only info |
| GET/POST | /booking/create, /booking/store | Create booking request |
| GET/POST | /documents/upload | Upload required documents |
| GET | /dashboard | User dashboard |
| GET/POST | /admin/* | Admin auth/dashboard/request management |

## Tech Stack

- Backend: PHP 8.2+, Laravel 12
- Database: MySQL (or any Laravel-supported DB)
- Frontend: Html,Css,js,Blade, Tailwind CSS, Alpine.js, Vite
- Mail: Laravel Mail + custom Mailables ,Gmail
- OCR Integration: External Python API (default URL: http://localhost:5000/extract)
- Testing: PHPUnit

## Project Structure

```text
app/
	Http/Controllers/        # User + Admin flows
	Http/Middleware/         # Access and profile checks
	Mail/                    # OTP/accept/reject emails
	Models/                  # Domain models and relations
routes/
	web.php                  # User-facing routes
	auth.php                 # Authentication routes
	admin.php                # Admin routes
database/migrations/       # Database schema
resources/views/           # Blade templates
```

## Local Setup

1. Clone the repository
```bash
git clone https://github.com/AliKanaa/university-housing-system.git
cd university-housing-system
```

2. Install dependencies
```bash
composer install
npm install
```

3. Create environment file
```bash
cp .env.example .env
php artisan key:generate
```

On Windows PowerShell, you can use:
```powershell
Copy-Item .env.example .env
php artisan key:generate
```

4. Configure .env
- Set database credentials.
- Set mail credentials (SMTP) if you want real email delivery.

5. Run migrations
```bash
php artisan migrate
```

6. Build and run
```bash
npm run dev
php artisan serve
```

7. Optional OCR service
- Run your Python OCR API on: http://localhost:5000/extract

## Testing

```bash
php artisan test
```

## Security Note

- The `.env` file is excluded via `.gitignore` and should never be committed.
- Keep credentials (DB, SMTP, API keys) only in environment variables.

## License

This project is for educational and demonstration purposes. You can add your preferred license (for example, MIT) before public distribution.
