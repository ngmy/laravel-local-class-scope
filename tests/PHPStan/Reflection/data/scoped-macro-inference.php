<?php

declare(strict_types=1);

use App\Models\Post;
use App\Models\Scopes\ActiveScope;
use App\Models\Scopes\AgeScope;
use App\Models\Scopes\AncientScope;
use App\Models\User;

use function PHPStan\Testing\assertType;

function test(): void
{
    // 1. Static call: User::scoped(ActiveScope::class) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(ActiveScope::class),
    );

    // 2. Static call: User::scoped(new ActiveScope()) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(new ActiveScope),
    );

    // 3. Instance call: $user->scoped(ActiveScope::class) -> Builder<User>
    $user = new User;
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        $user->scoped(ActiveScope::class),
    );

    // 4. Instance call: $user->scoped(new ActiveScope()) -> Builder<User>
    $user = new User;
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        $user->scoped(new ActiveScope),
    );

    // 5. Query builder chaining: User::query()->scoped(ActiveScope::class) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::query()->scoped(ActiveScope::class),
    );

    // 6. Method chaining: User::scoped(ActiveScope::class)->scoped(AgeScope::class, '>', 18) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(ActiveScope::class)->scoped(AgeScope::class, '>', 18),
    );

    // 7. Different model: Post::scoped(ActiveScope::class) -> Builder<Post>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\Post>',
        Post::scoped(ActiveScope::class),
    );

    // 8. Different model: Post::scoped(new ActiveScope()) -> Builder<Post>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\Post>',
        Post::scoped(new ActiveScope),
    );

    // 9. Universal model: Post::scoped(AncientScope::class) -> Builder<Post>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\Post>',
        Post::scoped(AncientScope::class),
    );

    // 10. Universal model: Post::scoped(new AncientScope()) -> Builder<Post>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\Post>',
        Post::scoped(new AncientScope),
    );

    // 11. Invalid class: User::scoped(stdClass::class) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(stdClass::class),
    );

    // 12. Invalid class: User::scoped(new stdClass()) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(new stdClass),
    );

    // 13. Invalid scalar: User::scoped('invalid scope name') -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped('invalid scope name'),
    );

    // 14. Invalid scalar: User::scoped(123) -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(123),
    );

    // 15. No arguments: User::scoped() -> Builder<User>
    assertType(
        'Illuminate\Database\Eloquent\Builder<App\Models\User>',
        User::scoped(),
    );
}
