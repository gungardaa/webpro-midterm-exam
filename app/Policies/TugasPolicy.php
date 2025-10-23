<?php

namespace App\Policies;

use App\Models\Tugas;
use App\Models\User;

class TugasPolicy
{
    public function view(User $user, Tugas $tugas): bool
    {
        return $user->mataKuliah->contains($tugas->mata_kuliah_id);
    }

    public function update(User $user, Tugas $tugas): bool
    {
        return $tugas->mataKuliah && $user->id === $tugas->mataKuliah->user_id;
    }

    public function delete(User $user, Tugas $tugas): bool
    {
        return $tugas->mataKuliah && $user->id === $tugas->mataKuliah->user_id;
    }

}
