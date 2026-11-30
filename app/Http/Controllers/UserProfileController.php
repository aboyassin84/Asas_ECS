<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function index()
    {
        $users = User::with('profile')->where('role', '!=', 'admin')->get();
        return view('profile', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'official_name' => 'nullable|string|max:100',
            'job_title' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'branch' => 'nullable|string|max:100',
            'signature' => 'nullable|image|max:2048',
        ]);

        // حذف التوقيع القديم إذا تم رفع جديد
        if ($request->hasFile('signature') && $user->profile && $user->profile->signature_path) {
            Storage::disk('public')->delete($user->profile->signature_path);
        }

        // حفظ البيانات
        $profileData = $request->only('official_name', 'job_title', 'department', 'branch');

        if ($request->hasFile('signature')) {
            $path = $request->file('signature')->store('signatures', 'public');
            $profileData['signature_path'] = $path;
        }

        $user->profile()->updateOrCreate([], $profileData);

        return redirect()->back()->with('success', 'تم تحديث ملف ' . $user->name . ' بنجاح');
    }
}