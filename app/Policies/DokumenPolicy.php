<?php

namespace App\Policies;

use App\Models\Dokumen;
use App\Models\User;

class DokumenPolicy
{
    public function view(User $user, Dokumen $dokumen): bool
    {
        return $user->role === 'admin' || (int) $dokumen->user_id === (int) $user->id;
    }

    public function download(User $user, Dokumen $dokumen): bool
    {
        return $this->view($user, $dokumen);
    }

    public function update(User $user, Dokumen $dokumen): bool
    {
        return $this->view($user, $dokumen);
    }

    public function delete(User $user, Dokumen $dokumen): bool
    {
        return $this->view($user, $dokumen);
    }
}
