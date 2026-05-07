<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\LogsViewer;
use App\Livewire\Admin\UsersIndex;
use App\Livewire\Client\Company\CompanyWizard;
use App\Livewire\Client\Content\ContentEditor;
use App\Livewire\Client\Pages\PagesManager;
use App\Livewire\Client\Project\ProjectCreate;
use App\Livewire\Client\Project\ProjectInfoForm;
use App\Livewire\Client\Project\ProjectShow;
use App\Livewire\Client\Project\ProjectsIndex;
use Illuminate\Support\Facades\Route;

/* Page d'accueil */
Route::view('/', 'welcome')->name('home');

/* AUTH (publique) */
Route::middleware('guest')->group(function () {
    Route::get('login',     [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login',    [AuthenticatedSessionController::class, 'store']);
    Route::get('register',  [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password',  [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');

    Route::get('auth/google',          [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('auth/google/callback', [GoogleAuthController::class, 'callback']);
});

/* AUTH (logué) */
Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('profile',          [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',        [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('profile',       [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* DASHBOARD redirect intelligent */
Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    return auth()->user()->isDwc()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('client.dashboard');
})->name('dashboard');

/* CLIENT */
Route::middleware(['auth', 'verified'])->prefix('client')->name('client.')->group(function () {
    Route::view('/', 'client.dashboard')->name('dashboard');

    Route::get('company',   CompanyWizard::class)->name('company.edit');

    Route::get('projects',           ProjectsIndex::class)->name('projects.index');
    Route::get('projects/create',    ProjectCreate::class)->name('projects.create');
    Route::get('projects/{project}', ProjectShow::class)->name('projects.show');
    Route::get('projects/{project}/info',  ProjectInfoForm::class)->name('projects.info');
    Route::get('projects/{project}/pages', PagesManager::class)->name('projects.pages');

    Route::get('pages/{page}/edit', ContentEditor::class)->name('pages.edit');
});

/* ADMIN */
Route::middleware(['auth', 'verified', 'role:admin,collaborator'])
    ->prefix('admin')->name('admin.')->group(function () {
        Route::get('/',      AdminDashboard::class)->name('dashboard');
        Route::get('users',  UsersIndex::class)->name('users.index');
        Route::get('logs',   LogsViewer::class)->name('logs');
    });
