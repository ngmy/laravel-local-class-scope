<?php

declare(strict_types=1);

use App\Models\Post;
use App\Models\Scopes\ActiveScope;
use App\Models\Scopes\AgeScope;
use App\Models\Scopes\AncientScope;
use App\Models\User;
use stdClass;

// 1. Static call: User::scoped(ActiveScope::class) -> No errors
User::scoped(ActiveScope::class);

// 2. Static call: User::scoped(new ActiveScope()) -> No errors
User::scoped(new ActiveScope);

// 3. Instance call: $user->scoped(ActiveScope::class) -> No errors
$user = new User;
$user->scoped(ActiveScope::class);

// 4. Instance call: $user->scoped(new ActiveScope()) -> No errors
$user = new User;
$user->scoped(new ActiveScope);

// 5. Query builder chaining: User::query()->scoped(ActiveScope::class) -> No errors
User::query()->scoped(ActiveScope::class);

// 6. Method chaining: User::scoped(ActiveScope::class)->scoped(AgeScope::class, '>', 18) -> No errors
User::scoped(ActiveScope::class)->scoped(AgeScope::class, '>', 18);

// 7. Different model: Post::scoped(ActiveScope::class) -> scoped.modelMismatch error
Post::scoped(ActiveScope::class);

// 8. Different model: Post::scoped(new ActiveScope()) -> scoped.modelMismatch error
Post::scoped(new ActiveScope);

// 9. Universal scope: Post::scoped(AncientScope::class) -> No errors
Post::scoped(AncientScope::class);

// 10. Universal scope: Post::scoped(new AncientScope()) -> No errors
Post::scoped(new AncientScope);

// 11. Invalid class: User::scoped(stdClass::class) -> argument.type error
User::scoped(stdClass::class);

// 12. Invalid class: User::scoped(new stdClass()) -> argument.type error
User::scoped(new stdClass);

// 13. Invalid scalar: User::scoped('invalid scope name') -> argument.type error
User::scoped('invalid scope name');

// 14. Invalid scalar: User::scoped(123) -> argument.type error
User::scoped(123);

// 15. No arguments: User::scoped() -> arguments.count error
User::scoped();
