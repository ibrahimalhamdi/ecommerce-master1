<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $addresses = Auth::user()->addresses()->latest()->get();
        return view('profile.edit', [
            'user' => $request->user(),
            'addresses' => $addresses,
        ]);
    }


    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = Auth::user(); // جلب المستخدم الحالي

        $user->fill($request->validated());

        if ($request->hasFile('avatar')) {
            // حذف القديمة لو موجودة
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }

            $avatar = $request->file('avatar');
            $filename = Str::random(40) . '.' . $avatar->getClientOriginalExtension();

            // خزّن في disk = public داخل مجلد avatars
            $avatar->storeAs('avatars', $filename, 'public');

            // خزّن فقط المسار النسبي في قاعدة البيانات
            $user->avatar = 'avatars/' . $filename;
        }


        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
