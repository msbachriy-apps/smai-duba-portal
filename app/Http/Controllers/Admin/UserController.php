<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('id')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => User::ROLE_OPERATOR_TU, 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role' => ['required', 'string', Rule::in(array_keys(User::ROLE_LABELS))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $v['name'],
            'email' => $v['email'],
            'role' => $v['role'],
            'is_active' => $request->boolean('is_active'),
            'password' => Hash::make($v['password']),
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Akun operator berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in(array_keys(User::ROLE_LABELS))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $v['name'],
            'email' => $v['email'],
            'role' => $v['role'],
            'is_active' => $user->id === auth()->id() ? true : $request->boolean('is_active'),
        ];

        if (! empty($v['password'])) {
            $payload['password'] = Hash::make($v['password']);
        }

        $user->update($payload);

        return redirect()->route('admin.users.index')->with('success', 'Akun operator berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Akun operator berhasil dihapus.');
    }
}
