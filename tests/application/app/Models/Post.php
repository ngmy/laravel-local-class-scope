<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Scopes\Concerns\ScopesActive;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use ScopesActive;
}
