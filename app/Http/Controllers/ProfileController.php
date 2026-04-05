<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller {
    public function edit() {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request) {
        $user = auth()->user();
        $request->validate([
            'name'     => ['required', 'regex:/^[A-Za-z\s]{3,}$/'],
            'email'    => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'min:6', 'confirmed'],
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function destroy(Request $request) {
        $user = auth()->user();
        auth()->logout();
        $user->delete();
        $request->session()->invalidate();
        return redirect()->route('login');
    }
}