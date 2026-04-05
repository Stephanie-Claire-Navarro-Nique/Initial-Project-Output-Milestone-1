<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller {
    public function index(Request $request) {
        $search = $request->q;
        $staff = User::where('role', 'staff')
            ->when($search, fn($q) => $q->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
            }))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
        return view('staff.index', compact('staff', 'search'));
    }

    public function create() {
        return view('staff.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name'     => ['required', 'regex:/^[A-Za-z\s]{3,}$/'],
            'email'    => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'staff',
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff account created.');
    }

    public function edit(User $staff) {
        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff) {
        $request->validate([
            'name'  => ['required', 'regex:/^[A-Za-z\s]{3,}$/'],
            'email' => ['required', 'email', 'unique:users,email,' . $staff->id],
        ]);
        $staff->update($request->only('name', 'email'));
        return redirect()->route('staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(User $staff) {
        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff account deleted.');
    }
}