<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\Page;
use App\Models\Project;
use App\Policies\CompanyPolicy;
use App\Policies\PagePolicy;
use App\Policies\ProjectPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Project::class => ProjectPolicy::class,
        Company::class => CompanyPolicy::class,
        Page::class    => PagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Super-admin bypass
        Gate::before(function ($user, $ability) {
            return $user->isAdmin() ? true : null;
        });
    }
}
