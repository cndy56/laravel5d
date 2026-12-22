<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('user.index', [
            'users' => User::withCount('transactions')->orderBy('name')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('user.form', ['user' => new User]);
    }

    public function store(Request $request)
    {
        $this->simpan(new User, $this->validasi($request));

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('user.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $this->validasi($request, $user);

        // Cegah Admin mengunci dirinya sendiri dari menu Admin
        if ($user->id === Auth::id()) {
            $data['role'] = $user->role;
        }

        $this->simpan($user, $data);

        return redirect()->route('user.index')->with('success', 'User berhasil diubah.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('user.index')->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if ($user->transactions()->exists() || $user->stockMovements()->exists()) {
            return redirect()->route('user.index')
                ->with('error', 'User tidak bisa dihapus karena punya riwayat transaksi atau stok.');
        }

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }

    private function simpan(User $user, array $data): void
    {
        // Password kosong saat edit berarti tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Password otomatis di-hash oleh casts di model User.
        // forceFill dipakai karena role sengaja tidak masuk daftar Fillable.
        $user->forceFill($data)->save();
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::in(['admin', 'kasir'])],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]);
    }
}
