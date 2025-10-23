<?php

namespace App\Policies;

use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class MataKuliahPolicy
{
    public function view(User $user, MataKuliah $mataKuliah): bool
    {
        return $user->id === $mataKuliah->user_id;
    }

    public function update(User $user, MataKuliah $mataKuliah): bool
    {
        return $user->id === $mataKuliah->user_id;
    }

    public function delete(User $user, MataKuliah $mataKuliah): bool
    {
        return $user->id === $mataKuliah->user_id;
    }

}