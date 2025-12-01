<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Check login & pastikan hanya ADMIN yang boleh masuk.
     */
    protected function checkAuth()
    {
        // belum login → lempar ke login
        if (!session('user_id')) {
            return redirect()->route('login');
        }

        // sudah login tapi bukan admin → 403
        if (session('user_role') !== 'admin') {
            abort(403, 'Hanya admin yang boleh mengelola user.');
        }

        return null;
    }

    /**
     * LIST USER
     */
    public function index()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $users = User::orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * FORM CREATE USER
     */
    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        return view('admin.users.create');
    }

    /**
     * SIMPAN USER BARU
     */
    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $data = $request->validate([
            'name'     => 'required|string|max:191',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,user',
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('ok', 'User baru berhasil dibuat.');
    }

    /**
     * FORM EDIT USER
     */
    public function edit(User $user)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        return view('admin.users.edit', compact('user'));
    }

    /**
     * UPDATE USER
     */
    public function update(Request $request, User $user)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $rules = [
            'name'  => 'required|string|max:191',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,user',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'nullable|string|min:6|confirmed';
        }

        $data = $request->validate($rules);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->role  = $data['role'];

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('ok', 'User berhasil diperbarui.');
    }

    /**
     * HAPUS USER
     */
    public function destroy(User $user)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        // opsional: cegah admin menghapus dirinya sendiri
        if ($user->id == session('user_id')) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang dipakai.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('ok', 'User berhasil dihapus.');
    }
}
