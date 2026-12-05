<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\Documents\HrDocumentController;
use App\Http\Controllers\Documents\MemoController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\BookTypeController;
use App\Http\Controllers\BookTransactionController;
use App\Http\Controllers\BookReturnController;
use App\Http\Controllers\ChatRoomController;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\PushController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('manifest.webmanifest', [PwaController::class, 'manifest'])->name('pwa.manifest');
Route::get('sw.js', [PwaController::class, 'serviceWorker'])->name('pwa.sw');
Route::get('/files/s', [DocumentController::class, 'signed'])->name('files.signed');

Route::middleware(['auth'])->group(function () {

    // الصفحة الرئيسية
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/reports/hr-dashboard', [ReportsController::class, 'hrDashboard'])->name('reports.hr_dashboard');
    Route::get('/reports/employees-performance', [ReportsController::class, 'employeesPerformance'])->name('reports.employees-performance');
    Route::get('/reports/employees-performance-debug', [ReportsController::class, 'employeesPerformance'])->name('reports.employees-performance-debug');
    Route::get('/reports/inspect-user/{userId}', [ReportsController::class, 'inspectUser'])->name('reports.inspect-user');


    // إدارة الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/user/{user}', [PermissionController::class, 'getUserPermissions'])->name('permissions.user');
    Route::put('/permissions/user/{user}/update', [PermissionController::class, 'updateUserPermissions'])->name('permissions.update-user');

    Route::get('/impersonation', [\App\Http\Controllers\ImpersonationController::class, 'index'])->name('impersonation.index');
    Route::post('/impersonation/stop', [\App\Http\Controllers\ImpersonationController::class, 'stop'])->name('impersonation.stop');
    Route::post('/impersonation/{user}', [\App\Http\Controllers\ImpersonationController::class, 'start'])->name('impersonation.start');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/status', [UserController::class, 'updateStatus'])->name('users.updateStatus');
    Route::get('/profiles', [UserProfileController::class, 'index'])->name('profiles.index');
    Route::put('/profiles/{user}', [UserProfileController::class, 'update'])->name('profiles.update');

    // صفحة اختيار نوع الوثيقة
    Route::get('/documents/create', function () {
        return view('documents.create');
    })->name('documents.create');

    Route::get('/download/{attachment}', [DocumentController::class, 'download'])->name('attachment.download');
    Route::get('/attachments/{attachment}/open', [DocumentController::class, 'open'])->name('attachments.open');
    Route::get('/media/{path}', [DocumentController::class, 'media'])->where('path', '.*')->name('files.media');

    // إشعارات غير مقروءة
    Route::get('/notifications/unread/count', function () {
    $userId = auth()->id();
    
    // ١. الوثائق العادية (Inbox)
    $documentIdsFromReceipts = \App\Models\DocumentReceipt::where('user_id', $userId)
        ->where('recipient_type', 'to')
        ->pluck('document_id');

    $unreadDocuments = \App\Models\Document::whereIn('id', $documentIdsFromReceipts)
        ->where('sender_id', '!=', $userId)
        ->whereDoesntHave('receipts', function($query) use ($userId) {
            $query->where('user_id', $userId)->whereNotNull('read_at');
        })
        ->count();

    // ٢. وثائق CC
    $unreadCCDocuments = \App\Models\Document::whereJsonUser('cc_recipients', $userId)
        ->whereDoesntHave('receipts', function($query) use ($userId) {
            $query->where('user_id', $userId)->whereNotNull('read_at');
        })
        ->count();

    // ٣. الردود (من الإشعارات)
    $unreadReplies = \App\Models\Notification::where('user_id', $userId)
        ->where('type', 'reply_received')
        ->whereNull('read_at')
        ->count();

    $chatInvites = \App\Models\Notification::where('user_id', $userId)
        ->whereIn('type', ['chat_invite', 'chat_added'])
        ->whereNull('read_at')
        ->latest()
        ->get();

    $validInvites = collect();
    foreach ($chatInvites as $invite) {
        $slug = $invite->data['slug'] ?? null;
        if (! $slug || ! \App\Models\ChatRoom::where('slug', $slug)->exists()) {
            $invite->update(['read_at' => now()]);
            continue;
        }
        $validInvites->push($invite);
    }
    $validChat = $validInvites->first();

    $chatPreview = '';
    if ($validChat) {
        $first = $validChat->data['title'] ?? 'غرفة شات';
        $chatPreview = 'دعوة لغرفة: '.$first;
    }

    return response()->json([
        'documents' => $unreadDocuments,
        'cc_documents' => $unreadCCDocuments,
        'replies' => $unreadReplies,
        'chats' => $validInvites->count(),
        'chat_url' => $validChat
            ? url('/chat-rooms/'.$validChat->data['slug'])
            : url('/chat-rooms'),
        'doc_preview' => $unreadDocuments > 0 ? "{$unreadDocuments} وثيقة جديدة" : "",
        'cc_preview' => $unreadCCDocuments > 0 ? "{$unreadCCDocuments} نسخة موجهة" : "",
        'reply_preview' => $unreadReplies > 0 ? "{$unreadReplies} رد جديد" : "",
        'chat_preview' => $chatPreview,
    ]);
})->name('notifications.unread.count');


Route::middleware(['auth'])->group(function () {
    Route::resource('reminders', ReminderController::class)->only([
        'index', 'store', 'update', 'destroy'
    ]);
    
    // إزالة التكرارات
    Route::get('/notifications', [ReminderController::class, 'notifications'])->name('reminders.notifications');
    Route::get('/upcoming', [ReminderController::class, 'getUpcomingReminders'])->name('reminders.upcoming');
    Route::get('/urgent', [ReminderController::class, 'getUrgentReminders'])->name('reminders.urgent');
    Route::post('/reminders/{id}/done', [ReminderController::class, 'markAsDone'])->name('reminders.done');
    Route::get('/appearance', [\App\Http\Controllers\AppearanceController::class, 'index'])->name('appearance.index');
    
});

// لوحة تحكم الإدارة العليا
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/documents-overview', [\App\Http\Controllers\Admin\DocumentOverviewController::class, 'index'])->name('documents.overview');
    Route::get('/documents-overview/{document}', [\App\Http\Controllers\Admin\DocumentOverviewController::class, 'show'])->name('documents.overview.show');
    Route::get('/documents-stats', [\App\Http\Controllers\Admin\DocumentOverviewController::class, 'stats'])->name('documents.stats');
});




    Route::resource('book-types', BookTypeController::class)->names([
        'index' => 'book-types.index',
        'store' => 'book-types.store',
        'update' => 'book-types.update',
        'destroy' => 'book-types.destroy',
    ]);

    Route::prefix('books')->group(function () {
        Route::get('/transactions', [BookTransactionController::class, 'index'])->name('book-transactions.index');
        Route::post('/receipt', [BookTransactionController::class, 'storeReceipt'])->name('book-transactions.receipt');
        Route::post('/delivery', [BookTransactionController::class, 'storeDelivery'])->name('book-transactions.delivery');
        
        // routes/web.php
    Route::get('/book-transactions/reports', [BookTransactionController::class, 'reports'])->name('book-transactions.reports');
    Route::get('/book-transactions/print/{id}', [BookTransactionController::class, 'print'])->name('book-transactions.print');
    Route::get('/book-transactions/print-bulk', [BookTransactionController::class, 'printBulk'])->name('book-transactions.print-bulk');
    
    // إرجاع الدفاتر
    Route::get('/book-returns', [BookReturnController::class, 'index'])->name('book-returns.index');
    Route::post('/book-returns/return', [BookReturnController::class, 'store'])->name('book-returns.store');
    Route::get('/book-returns/stats', [BookReturnController::class, 'getStats'])->name('book-returns.stats');
    
    });

    Route::post('/push/subscribe', [PushController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushController::class, 'unsubscribe'])->name('push.unsubscribe');
    Route::post('/push/notifications/{id}/delivered', [PushController::class, 'delivered'])->name('push.delivered');
    Route::post('/push/notifications/{id}/opened', [PushController::class, 'opened'])->name('push.opened');

    Route::get('/chat-rooms', [ChatRoomController::class, 'index'])->name('chat.rooms.index');
    Route::get('/chat-rooms/archive', [ChatRoomController::class, 'archive'])->name('chat.rooms.archive');
    Route::get('/chat-rooms/create', [ChatRoomController::class, 'create'])->name('chat.rooms.create');
    Route::post('/chat-rooms', [ChatRoomController::class, 'store'])->name('chat.rooms.store');
    Route::get('/chat-rooms/{room}', [ChatRoomController::class, 'show'])->name('chat.rooms.show');
    Route::get('/chat-rooms/{room}/messages', [ChatRoomController::class, 'messages'])->name('chat.rooms.messages');
    Route::post('/chat-rooms/{room}/messages', [ChatRoomController::class, 'send'])->name('chat.rooms.send');
    Route::get('/chat-rooms/{room}/messages/{message}/file', [ChatRoomController::class, 'attachment'])->name('chat.rooms.attachment');
    Route::post('/chat-rooms/{room}/members', [ChatRoomController::class, 'addMembers'])->name('chat.rooms.members');
    Route::post('/chat-rooms/{room}/extend', [ChatRoomController::class, 'extend'])->name('chat.rooms.extend');
    Route::post('/chat-rooms/{room}/close', [ChatRoomController::class, 'close'])->name('chat.rooms.close');

    // ✅ تحميل روتات الوثائق من ملف منفصل
    require __DIR__ . '/documents.php';
});

require __DIR__ . '/auth.php';