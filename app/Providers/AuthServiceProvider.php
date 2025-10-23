<?php

namespace App\Providers;

use App\Models\MataKuliah;
use App\Models\Tugas;
use App\Policies\MataKuliahPolicy;
use App\Policies\TugasPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        MataKuliah::class => MataKuliahPolicy::class,
        Tugas::class => TugasPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
