<?php

use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminPrescriptionController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminRecordController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::view('/', 'home.index')->name('home');
Route::view('/services', 'services.index')->name('services');
Route::view('/doctors', 'doctors.index')->name('doctors');
Route::view('/contact', 'contact.index')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Simple location search proxy for frontend (uses Nominatim)
Route::get('/api/location-search', function (Request $request) {
    $q = trim($request->query('q', ''));
    if ($q === '') {
        return response()->json([]);
    }

    try {
        $resp = Http::withHeaders([
            'User-Agent' => config('app.name') . ' location-search',
        ])->get('https://nominatim.openstreetmap.org/search', [
            'q' => $q,
            'format' => 'json',
            'addressdetails' => 1,
            'limit' => 8,
        ]);

        if ($resp->failed()) {
            return response()->json(['error' => true, 'message' => 'Upstream service error'], 502);
        }

        $data = $resp->json();

        $results = collect($data)->map(function ($item) {
            return [
                'display_name' => $item['display_name'] ?? ($item['name'] ?? ''),
                'name' => $item['namedetails']['name'] ?? ($item['display_name'] ?? ($item['name'] ?? '')),
                'lat' => $item['lat'] ?? null,
                'lon' => $item['lon'] ?? null,
            ];
        })->values();

        return response()->json($results);
    } catch (\Exception $e) {
        return response()->json(['error' => true, 'message' => 'Unable to search locations'], 500);
    }
});

/*
|--------------------------------------------------------------------------
| User Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Auth Routes
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:web', 'not-admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/appointment', [AppointmentController::class, 'create'])->name('appointment');
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

    Route::get('/records', [RecordController::class, 'index'])->name('records.index');
    Route::post('/records/upload', [RecordController::class, 'upload'])->name('records.upload');

    Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::post('/prescriptions/refill', [PrescriptionController::class, 'requestRefill'])->name('prescriptions.refill');
    Route::post('/prescriptions/{prescription}/taken', [PrescriptionController::class, 'markTaken'])->name('prescriptions.taken');

    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/get', [MessageController::class, 'getMessages'])->name('messages.get');
    Route::get('/messages/{message}/attachment', [MessageController::class, 'downloadAttachment'])->name('messages.attachment');

    Route::post('/medication/taken', [MedicationController::class, 'markTaken'])->name('medication.taken');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/notifications', [NotificationController::class, 'userIndex'])->name('notifications.user');
    Route::post('/notifications/read-all', [NotificationController::class, 'userMarkAllRead'])->name('notifications.user.read-all');
    Route::delete('/notifications/delete-selected', [NotificationController::class, 'userDestroySelected'])->name('notifications.user.destroy-selected');
    Route::post('/notifications/{portalNotification}/read', [NotificationController::class, 'userMarkRead'])->name('notifications.user.read');
    Route::delete('/notifications/{portalNotification}', [NotificationController::class, 'userDestroy'])->name('notifications.user.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin profile
    Route::get('/profile', [AdminUserController::class, 'profile'])->name('profile');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/assignment', [AdminUserController::class, 'updateAssignment'])->name('users.assignment');
    Route::post('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');
    Route::post('/users/{user}/make-admin', [AdminUserController::class, 'makeAdmin'])->name('users.make-admin');
    Route::post('/users/{user}/remove-admin', [AdminUserController::class, 'removeAdmin'])->name('users.remove-admin');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}/assignment', [AdminAppointmentController::class, 'updateAssignment'])->name('appointments.assignment');
    Route::post('/appointments/{id}/approve', [AdminAppointmentController::class, 'approve'])->name('appointments.approve');
    Route::post('/appointments/{id}/decline', [AdminAppointmentController::class, 'decline'])->name('appointments.decline');
    Route::post('/appointments/{id}/complete', [AdminAppointmentController::class, 'complete'])->name('appointments.complete');
    Route::delete('/appointments/{id}', [AdminAppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [AdminMessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/get', [AdminMessageController::class, 'getMessages'])->name('messages.get');
    Route::patch('/messages/{user}/status', [AdminMessageController::class, 'updateStatus'])->name('messages.status');
    Route::get('/messages/{message}/attachment', [AdminMessageController::class, 'downloadAttachment'])->name('messages.attachment');
    Route::get('/records', [AdminRecordController::class, 'index'])->name('records.index');
    Route::get('/records/export', [AdminRecordController::class, 'exportCsv'])->name('records.export');
    Route::post('/records/bulk-action', [AdminRecordController::class, 'bulkAction'])->name('records.bulk-action');
    Route::patch('/records/{record}/assignment', [AdminRecordController::class, 'updateAssignment'])->name('records.assignment');
    Route::patch('/records/{record}/status', [AdminRecordController::class, 'updateStatus'])->name('records.update-status');
    Route::patch('/records/{record}/notes', [AdminRecordController::class, 'updateNotes'])->name('records.update-notes');
    Route::get('/prescriptions', [AdminPrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/prescriptions/export', [AdminPrescriptionController::class, 'exportCsv'])->name('prescriptions.export');
    Route::post('/prescriptions', [AdminPrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::post('/prescriptions/bulk', [AdminPrescriptionController::class, 'bulkStore'])->name('prescriptions.bulk');
    Route::post('/prescriptions/bulk-action', [AdminPrescriptionController::class, 'bulkAction'])->name('prescriptions.bulk-action');
    Route::patch('/prescriptions/{prescription}/assignment', [AdminPrescriptionController::class, 'updateAssignment'])->name('prescriptions.assignment');
    Route::patch('/prescriptions/{prescription}', [AdminPrescriptionController::class, 'update'])->name('prescriptions.update');
    Route::delete('/prescriptions/{prescription}', [AdminPrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
    Route::post('/prescriptions/{prescription}/refill/approve', [AdminPrescriptionController::class, 'approveRefill'])->name('prescriptions.refill.approve');
    Route::post('/prescriptions/{prescription}/refill/decline', [AdminPrescriptionController::class, 'declineRefill'])->name('prescriptions.refill.decline');
    Route::post('/prescriptions/{prescription}/refill/toggle', [AdminPrescriptionController::class, 'toggleRefillAvailable'])->name('prescriptions.refill.toggle');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');

    Route::get('/notifications', [NotificationController::class, 'adminIndex'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'adminMarkAllRead'])->name('notifications.read-all');
    Route::delete('/notifications/delete-selected', [NotificationController::class, 'adminDestroySelected'])->name('notifications.destroy-selected');
    Route::post('/notifications/{portalNotification}/read', [NotificationController::class, 'adminMarkRead'])->name('notifications.read');
    Route::delete('/notifications/{portalNotification}', [NotificationController::class, 'adminDestroy'])->name('notifications.destroy');
});
