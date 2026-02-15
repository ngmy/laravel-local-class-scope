<?php

declare(strict_types=1);

namespace App\Models\Scopes;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Override;

class AgeScope implements Scope
{
    /**
     * @var mixed[]
     */
    protected array $parameters;

    public function __construct(mixed ...$parameters)
    {
        $this->parameters = $parameters;
    }

    /**
     * @param  Builder<contravariant User|Admin>  $query
     * @param  User|Admin  $model
     */
    #[Override]
    public function apply(Builder $query, Model $model): void
    {
        /** @var Builder<User|Admin> $query */
        $query->where('age', ...$this->parameters);
    }
}
