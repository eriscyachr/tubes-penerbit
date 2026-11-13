<?php

namespace App\Policies;

use App\Models\Penerbit;
use App\Models\User;

class PenerbitPolicy
{
    // Lihat daftar & detail: semua yang sudah login (admin, petugas)
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    public function view(User $user, Penerbit $penerbit): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Tambah: admin & petugas
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Ubah: admin & petugas
    public function update(User $user, Penerbit $penerbit): bool
    {
        return in_array($user->role, ['admin', 'petugas']);
    }

    // Hapus: hanya admin
    public function delete(User $user, Penerbit $penerbit): bool
    {
        return $user->role === 'admin';
    }
}
