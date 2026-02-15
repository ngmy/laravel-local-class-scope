<?php

declare(strict_types=1);

namespace App\Models\Scopes\Concerns;

use App\Models\Admin;
use App\Models\Scopes\ActiveScope;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait ScopesActive
{
    /**
     * @param  Builder<User|Admin>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $this->scoped(ActiveScope::class);
    }
}
