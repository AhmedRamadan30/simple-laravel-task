# Laravel Application Submission System

## Project Overview

This is a Laravel-based application submission system where registered users can submit applications containing personal information and file attachments.

## Implemented Requirements

### 1. Authentication System
- ✅ Used **Laravel Breeze** for authentication
- ✅ Users can register and login
- ✅ All application pages are protected with auth middleware

### 2. Application Form
The form includes the following fields:
- ✅ **Contact Email**: Email for contact
- ✅ **Contact Phone**: International phone format (e.g., +1234567890)
- ✅ **Date of Birth**: Birth date
- ✅ **Gender**: Gender selection (Male, Female, Other)
- ✅ **Country**: Country name
- ✅ **Files**: Multiple file uploads (images & PDFs only)
- ✅ **Comments**: Optional comments

### 3. AJAX Form Submission
- ✅ Form is submitted asynchronously via AJAX
- ✅ Success and error messages displayed without page reload
- ✅ Validation errors shown for each field

### 4. Email Notifications
- ✅ Email sent to admin upon application submission
- ✅ Email contains all application data
- ✅ All uploaded files attached to email
- ✅ PDF document with application details and user name attached

### 5. PDF Generation
- ✅ Used **Gpdf** library (https://github.com/omaralalwi/Gpdf) for PDF generation
- ✅ PDF contains all application information and user name

## Architecture

### 1. Repository Design Pattern
Implemented Repository Pattern to separate data access logic

**Benefits:**
- Separation of data access from business logic
- Easier testing
- Easy to change storage implementation
- Follows SOLID principles

### 2. Form Request Validation
Created `StoreApplicationRequest` for data validation with custom rules and messages

### 3. Service Layer
Created services for complex operations:
- **FileUploadService**: Handle file uploads
- **PdfGeneratorService**: Generate PDF documents

## Installation & Setup

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations
```bash
php artisan migrate
```

### 5. Create Storage Link
```bash
php artisan storage:link
```

### 6. Email Configuration
Update `.env`:
```env
# For development: use log driver
MAIL_MAILER=log

# Admin email for notifications
MAIL_ADMIN_EMAIL="admin@example.com"
```

### 7. Run Application
```bash
# Start server
php artisan serve

# In another terminal: run Vite
npm run dev
```

### 8. Access Application
Open browser at: `http://localhost:8000`

## Usage

### 1. Register
- Go to `/register`
- Fill in: Name, Email, Password
- Click Register

### 2. Login
- Go to `/login`
- Enter Email and Password
- Click Login

### 3. Submit Application
- Click "Applications" in navigation
- Click "New Application"
- Fill the form
- Click "Submit Application"

### 4. View Applications
- Click "Applications" in navigation
- View list of all your applications

## Technologies Used

### Backend
- **Laravel 11**
- **Laravel Breeze** for Authentication
- **Repository Pattern**
- **Form Request Validation**
- **Service Layer**

### Frontend
- **Blade Templates**
- **Tailwind CSS**
- **Alpine.js**
- **Vanilla JavaScript** for AJAX

### Packages
- **omaralalwi/gpdf** for PDF generation
- **laravel/breeze** for authentication

### Database
- **MySQL**

## Key Features

### 1. Transaction Safety
- Uses Database Transactions
- Automatic rollback on failure

### 2. File Cleanup
- Automatic cleanup of uploaded files on error
- Temporary PDF deletion after email sent

### 3. User Experience
- Loading spinner during submission
- Clear error messages per field
- Success message after submission
- Form reset after successful submission

### 4. Responsive Design
- Mobile-friendly interface
- Built with Tailwind CSS

## Security Features

- Authentication middleware
- Authorization checks
- Form validation
- CSRF protection
- Mass assignment protection
- File type and size validation

## Documentation

For detailed Arabic documentation, see [PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md)

## License

This is an educational project.

---

**Date:** October 8, 2025
