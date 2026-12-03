<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CourseCatalogController;
use App\Http\Controllers\Employer;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\JobBoardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Student;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\VerificationController;
use App\Models\Course;
use App\Models\JobPosting;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Wazifiq — Web Routes
|--------------------------------------------------------------------------
|
| Public site → auth → role dashboards (student / instructor / employer /
| admin) → profile & notifications. Destructive or sensitive routes all
| live behind auth + role + permission checks enforced in controllers.
|
*/

/* ------------------------------------------------------------------
 | Public site
 *------------------------------------------------------------------ */

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/courses', [CourseCatalogController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseCatalogController::class, 'show'])->name('courses.show');

Route::get('/jobs', [JobBoardController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{jobPosting:slug}', [JobBoardController::class, 'show'])->name('jobs.show');
Route::post('/jobs/{jobPosting}/apply', [JobBoardController::class, 'apply'])
    ->middleware(['auth', 'active'])
    ->name('jobs.apply');

Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');

/* Certificate verification (public, no auth). */
Route::get('/verify', [VerificationController::class, 'index'])->name('verify.index');
Route::get('/verify/{code}', [VerificationController::class, 'show'])->name('verify.show')->where('code', '[0-9a-fA-F-]+');
Route::get('/verify/{certificate}/qr.svg', [VerificationController::class, 'qr'])->name('verify.qr');

/* ------------------------------------------------------------------
 | Authentication
 *------------------------------------------------------------------ */

Route::middleware('guest')->group(function () {
    Route::get('/login', [Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [Auth\AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [Auth\RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [Auth\RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/forgot-password', [Auth\PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [Auth\PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [Auth\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [Auth\NewPasswordController::class, 'store'])->name('password.update');
});

Route::post('/logout', [Auth\AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/* ------------------------------------------------------------------
 | Checkout & payments (authenticated)
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/checkout/{course:slug}', [CheckoutController::class, 'start'])->name('checkout.start');
    Route::get('/checkout/{payment}/manual', [CheckoutController::class, 'manual'])->name('checkout.manual');
    Route::post('/checkout/{payment}/notice', [CheckoutController::class, 'manualNotice'])->name('checkout.manual.notice');
    Route::get('/checkout/{payment}/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/{payment}/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
});

/* Stripe webhook — CSRF-exempt by design; signature-verified. */
Route::post('/stripe/webhook', StripeWebhookController::class)
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhook.stripe');

/* ------------------------------------------------------------------
 | Shared (any authenticated role)
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');

    /* Job applications (any signed-in user; role checked at job level). */
    Route::get('/my-applications', function () {
        $applications = auth()->user()->jobApplications()
            ->with(['jobPosting.organization'])
            ->latest('applied_at')
            ->paginate(10);

        return view('student.applications.index', compact('applications'));
    })->name('student.applications.index');

    /* Course reviews (enrolled students). */
    Route::post('/courses/{course:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

/* ------------------------------------------------------------------
 | Student dashboard
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active', 'role:student'])
    ->prefix('dashboard')
    ->name('student.')
    ->group(function () {
        Route::get('/', [Student\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/learning', [Student\LearningController::class, 'index'])->name('learning.index');
        Route::get('/learning/{course:slug}', [Student\LearningController::class, 'show'])->name('learning.show');
        Route::post('/learning/{course:slug}/lessons/{lesson}/complete', [Student\LearningController::class, 'complete'])->name('learning.complete');

        Route::get('/exams', [Student\ExamController::class, 'index'])->name('exams.index');
        Route::get('/exams/{exam}', [Student\ExamController::class, 'show'])->name('exams.show');
        Route::post('/exams/{attempt}/submit', [Student\ExamController::class, 'submit'])->name('exams.submit');
        Route::get('/exams/{attempt}/result', [Student\ExamController::class, 'result'])->name('exams.result');

        Route::get('/certificates', [Student\CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{certificate}', [Student\CertificateController::class, 'show'])->name('certificates.show');
    });

/* ------------------------------------------------------------------
 | Instructor dashboard
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active', 'role:instructor'])
    ->prefix('instructor')
    ->name('instructor.')
    ->group(function () {
        Route::get('/dashboard', [Instructor\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/courses', [Instructor\CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/create', [Instructor\CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [Instructor\CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [Instructor\CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [Instructor\CourseController::class, 'update'])->name('courses.update');
        Route::post('/courses/{course}/submit', [Instructor\CourseController::class, 'submit'])->name('courses.submit');
        Route::post('/courses/{course}/archive', [Instructor\CourseController::class, 'archive'])->name('courses.archive');
        Route::delete('/courses/{course}', [Instructor\CourseController::class, 'destroy'])->name('courses.destroy');

        Route::get('/courses/{course}/lessons', [Instructor\LessonController::class, 'index'])->name('courses.lessons.index');
        Route::post('/courses/{course}/lessons', [Instructor\LessonController::class, 'store'])->name('courses.lessons.store');
        Route::put('/courses/{course}/lessons/{lesson}', [Instructor\LessonController::class, 'update'])->name('courses.lessons.update');
        Route::delete('/courses/{course}/lessons/{lesson}', [Instructor\LessonController::class, 'destroy'])->name('courses.lessons.destroy');
        Route::post('/courses/{course}/lessons/{lesson}/move', [Instructor\LessonController::class, 'move'])->name('courses.lessons.move');

        Route::get('/courses/{course}/exams', [Instructor\ExamController::class, 'index'])->name('courses.exams.index');
        Route::post('/courses/{course}/exams', [Instructor\ExamController::class, 'store'])->name('courses.exams.store');
        Route::get('/exams/{exam}/edit', [Instructor\ExamController::class, 'edit'])->name('exams.edit');
        Route::put('/exams/{exam}', [Instructor\ExamController::class, 'update'])->name('exams.update');
        Route::post('/exams/{exam}/questions', [Instructor\ExamController::class, 'saveQuestions'])->name('exams.questions.save');
        Route::post('/exams/{exam}/publish', [Instructor\ExamController::class, 'publish'])->name('exams.publish');
        Route::post('/exams/{exam}/archive', [Instructor\ExamController::class, 'archive'])->name('exams.archive');
        Route::delete('/exams/{exam}', [Instructor\ExamController::class, 'destroy'])->name('exams.destroy');

        Route::get('/earnings', [Instructor\EarningsController::class, 'index'])->name('earnings.index');
        Route::get('/earnings/export', [Instructor\EarningsController::class, 'export'])->name('earnings.export');
    });

/* ------------------------------------------------------------------
 | Employer dashboard
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active', 'role:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', [Employer\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/jobs', [Employer\JobPostingController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/create', [Employer\JobPostingController::class, 'create'])->name('jobs.create');
        Route::post('/jobs', [Employer\JobPostingController::class, 'store'])->name('jobs.store');
        Route::get('/jobs/{jobPosting}/edit', [Employer\JobPostingController::class, 'edit'])->name('jobs.edit');
        Route::put('/jobs/{jobPosting}', [Employer\JobPostingController::class, 'update'])->name('jobs.update');
        Route::post('/jobs/{jobPosting}/withdraw', [Employer\JobPostingController::class, 'withdraw'])->name('jobs.withdraw');
        Route::post('/jobs/{jobPosting}/close', [Employer\JobPostingController::class, 'close'])->name('jobs.close');
        Route::post('/jobs/{jobPosting}/archive', [Employer\JobPostingController::class, 'archive'])->name('jobs.archive');
        Route::delete('/jobs/{jobPosting}', [Employer\JobPostingController::class, 'destroy'])->name('jobs.destroy');

        Route::get('/applications', [Employer\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('/applications/{application}', [Employer\ApplicationController::class, 'show'])->name('applications.show');
        Route::put('/applications/{application}/status', [Employer\ApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::get('/applications/{application}/cv', [Employer\ApplicationController::class, 'downloadCv'])->name('applications.cv');

        Route::get('/company', [Employer\CompanyController::class, 'edit'])->name('company.edit');
        Route::put('/company', [Employer\CompanyController::class, 'update'])->name('company.update');
    });

/* ------------------------------------------------------------------
 | Super Admin panel
 *------------------------------------------------------------------ */

Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
        Route::put('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
        Route::post('/users/{user}/toggle-active', [Admin\UserController::class, 'toggleActive'])->name('users.toggle');

        Route::get('/courses', [Admin\CourseController::class, 'index'])->name('courses.index');
        Route::post('/courses/{course}/approve', [Admin\CourseController::class, 'approve'])->name('courses.approve');
        Route::post('/courses/{course}/reject', [Admin\CourseController::class, 'reject'])->name('courses.reject');
        Route::post('/courses/{course}/unpublish', [Admin\CourseController::class, 'unpublish'])->name('courses.unpublish');
        Route::post('/courses/{course}/restore', [Admin\CourseController::class, 'restore'])->name('courses.restore');

        Route::get('/jobs', [Admin\JobController::class, 'index'])->name('jobs.index');
        Route::post('/jobs/{jobPosting}/approve', [Admin\JobController::class, 'approve'])->name('jobs.approve');
        Route::post('/jobs/{jobPosting}/reject', [Admin\JobController::class, 'reject'])->name('jobs.reject');
        Route::post('/jobs/{jobPosting}/close', [Admin\JobController::class, 'close'])->name('jobs.close');

        Route::get('/payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments/{payment}/confirm', [Admin\PaymentController::class, 'confirm'])->name('payments.confirm');
        Route::post('/payments/{payment}/refund', [Admin\PaymentController::class, 'refund'])->name('payments.refund');
        Route::get('/payments/export', [Admin\PaymentController::class, 'export'])->name('payments.export');

        Route::get('/certificates', [Admin\CertificateController::class, 'index'])->name('certificates.index');
        Route::post('/certificates/{certificate}/revoke', [Admin\CertificateController::class, 'revoke'])->name('certificates.revoke');
        Route::post('/certificates/{certificate}/restore', [Admin\CertificateController::class, 'restore'])->name('certificates.restore');

        Route::get('/roles', [Admin\AdminRoleController::class, 'index'])->name('roles.index');
        Route::put('/roles', [Admin\AdminRoleController::class, 'update'])->name('roles.update');

        Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        Route::get('/audit-logs', [Admin\AuditLogController::class, 'index'])->name('audit.index');
    });