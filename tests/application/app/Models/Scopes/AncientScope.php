<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Override;

class AncientScope implements Scope
{
    #[Override]
    public function apply(Builder $query, Model $model): void
    {
        $query->where('created_at', '<', now()->minus(years: 2000));
    }
}
