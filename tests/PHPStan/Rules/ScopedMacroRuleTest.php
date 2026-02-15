<?php

declare(strict_types=1);

namespace Mpyw\LaravelLocalClassScope\Tests\PHPStan\Rules;

use Mpyw\LaravelLocalClassScope\PHPStan\Rules\ScopedMacroRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<ScopedMacroRule>
 */
final class ScopedMacroRuleTest extends RuleTestCase
{
    #[Override]
    protected function getRule(): Rule
    {
        return new ScopedMacroRule($this->createReflectionProvider());
    }

    public function test_rule(): void
    {
        $this->analyse(
            [
                __DIR__.'/data/scoped-macro-rule.php',
            ],
            [
                [
                    'Scope App\Models\Scopes\ActiveScope expects model App\Models\Admin|App\Models\User, called on model App\Models\Post.',
                    33,
                ],
                [
                    'Scope App\Models\Scopes\ActiveScope expects model App\Models\Admin|App\Models\User, called on model App\Models\Post.',
                    36,
                ],
            ],
        );
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [
            __DIR__.'/../../../extension.neon',
        ];
    }
}
