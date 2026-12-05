<?php

use App\Http\Controllers\Documents\HrDocumentController;
use App\Http\Controllers\Documents\MemoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReplyController;
use App\Models\User;

Route::middleware(['auth'])->group(function () {

    // عرض الوثائق
    Route::get('/documents/inbox', [DocumentController::class, 'inbox'])->name('documents.inbox');
    Route::get('/documents/sent', [DocumentController::class, 'sent'])->name('documents.sent');
    Route::get('/documents/cc', [DocumentController::class, 'cc'])->name('documents.cc');
    Route::get('/documents/archive', [DocumentController::class, 'archive'])->name('documents.archive');
    Route::get('/documents/{document}/print', [DocumentController::class, 'print'])->name('documents.print');
    Route::post('/documents/{document}/reply', [ReplyController::class, 'store'])->name('documents.reply');

    // التوجيه لصفحات العرض - عرض أنواع مختلفة من الوثائق
    Route::get('/documents/show/hiring/{document}', [HrDocumentController::class, 'showHiring'])->name('documents.show.hiring');
    Route::get('/documents/show/end_of_service/{document}', [HrDocumentController::class, 'showEndOfService'])->name('documents.show.end_of_service');
    Route::get('/documents/show/permission/{document}', [HrDocumentController::class, 'showPermission'])->name('documents.show.permission');
    Route::get('/documents/show/memo/{document}', [MemoController::class, 'showMemo'])->name('documents.show.memo');
    Route::get('/documents/show/default/{document}', function (\App\Models\Document $document) {
        return view('documents.show_default', compact('document'));
    })->name('documents.show.default');
    Route::get('/documents/show/return_to_work/{document}', [HrDocumentController::class, 'showReturnToWork'])->name('documents.show.return_to_work');

    Route::get('/documents/view/{document}', [DocumentController::class, 'show'])
        ->whereNumber('document')
        ->name('documents.show');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])
        ->whereNumber('document');

    // ===================== إنشاء المذكرات =====================
    Route::get('/documents/memo/create', function () {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('documents.memo.create', compact('users'));
    })->name('documents.memo.create');
    Route::post('/documents/memo/store', [MemoController::class, 'storeMemo'])->name('documents.memo.store');

    // ===================== إنشاء وثائق الموارد البشرية =====================
    // 1. تعيين
    Route::get('/documents/hr/hiring', function () {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('documents.create_hiring', compact('users'));
    })->name('hr.hiring');
    Route::post('/documents/hr/hiring', [HrDocumentController::class, 'storeHrHiring'])->name('hr.hiring.store');

    // 2. إنهاء خدمة
    Route::get('/documents/hr/end-of-service', function () {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('documents.create_end_of_service', compact('users'));
    })->name('hr.end_of_service');
    Route::post('/documents/hr/end-of-service', [HrDocumentController::class, 'storeEndOfService'])->name('hr.end_of_service.store');

    // 3. إذن انصراف
    Route::get('/documents/hr/permission', function () {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('documents.create_permission_leave', compact('users'));
    })->name('hr.permission');
    Route::post('/documents/hr/permission', [HrDocumentController::class, 'storeHrPermission'])->name('hr.permission.store');

    // 4. طلب رجوع للعمل
    Route::get('/documents/hr/return-to-work', function () {
        $users = User::with('profile')
            ->where('role', '!=', 'admin')
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
        return view('documents.create_return_to_work', compact('users'));
    })->name('hr.return_to_work');
    Route::post('/documents/hr/return-to-work', [HrDocumentController::class, 'storeReturnToWork'])->name('hr.return_to_work.store');

});