<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

class PagePolicy
{
    public function view(User $user, Page $page): bool
    {
        return app(ProjectPolicy::class)->view($user, $page->project);
    }

    public function update(User $user, Page $page): bool
    {
        return app(ProjectPolicy::class)->update($user, $page->project);
    }

    public function delete(User $user, Page $page): bool
    {
        return app(ProjectPolicy::class)->update($user, $page->project);
    }
}
