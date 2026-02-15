<?php

declare(strict_types=1);

namespace Mpyw\LaravelLocalClassScope\PHPStan\Rules;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope as EloquentScope;
use Override;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Expr\StaticCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\Type\Constant\ConstantStringType;
use PHPStan\Type\Generic\GenericObjectType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeWithClassName;
use PHPStan\Type\VerbosityLevel;

/**
 * @implements Rule<Expr>
 */
final class ScopedMacroRule implements Rule
{
    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
    ) {}

    #[Override]
    public function getNodeType(): string
    {
        // Monitor Expr to target both StaticCall (::) and MethodCall (->)
        return Expr::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        // 1. Filter calls by name "scoped"
        if (! $node instanceof MethodCall && ! $node instanceof StaticCall) {
            return [];
        }

        if (! $node->name instanceof Identifier || $node->name->toLowerString() !== 'scoped') {
            return [];
        }

        // Delegate missing argument validation to built-in PHPStan rules
        if (! isset($node->getArgs()[0])) {
            return [];
        }

        // 2. Identify the caller Model type
        $callerModelType = $this->resolveCallerModelType($node, $scope);

        if ($callerModelType === null) {
            return [];
        }

        // 3. Resolve the Scope class passed as the first argument
        $scopeArgType = $scope->getType($node->getArgs()[0]->value);

        // Extract class names from class-string (::class) or instance (new Scope)
        $scopeClassNames = $scopeArgType->getObjectClassNames();
        if (empty($scopeClassNames)) {
            // Handle class-string (e.g., MyScope::class)
            if ($scopeArgType->isClassString()->yes()) {
                $scopeClassNames = $scopeArgType->getConstantStrings();
                $scopeClassNames = array_map(static fn (ConstantStringType $t): string => $t->getValue(), $scopeClassNames);
            }
        }

        foreach ($scopeClassNames as $scopeClassName) {
            if (! $this->reflectionProvider->hasClass($scopeClassName)) {
                continue;
            }

            $scopeClassReflection = $this->reflectionProvider->getClass($scopeClassName);

            // Ensure the class implements the Eloquent Scope interface
            if (! $scopeClassReflection->is(EloquentScope::class)) {
                continue;
            }

            // 4. Determine the required Model type from Scope::apply(Builder $builder, ...)
            $applyMethod = $scopeClassReflection->getMethod('apply', $scope);
            $parameters  = $applyMethod->getVariants()[0]->getParameters();

            // apply() has (Builder $builder, Model $model) so we check index 0
            if (! isset($parameters[0])) {
                continue;
            }

            // Extract generic type TModel from Builder<TModel>
            $requiredModelType = $this->getGenericModelType($parameters[0]->getType());

            if ($requiredModelType === null) {
                continue;
            }

            // 5. Check type compatibility
            // Verify if the required Model type in the Scope's apply() method
            // is compatible with the Model type being called
            if (! $requiredModelType->accepts($callerModelType, true)->yes()) {
                return [
                    RuleErrorBuilder::message(sprintf(
                        'Scope %s expects model %s, called on model %s.',
                        $scopeClassName,
                        $requiredModelType->describe(VerbosityLevel::typeOnly()),
                        $callerModelType->describe(VerbosityLevel::typeOnly()),
                    ))
                        ->identifier('scoped.modelMismatch')
                        ->build(),
                ];
            }
        }

        return [];
    }

    private function resolveCallerModelType(MethodCall|StaticCall $node, Scope $scope): ?Type
    {
        if ($node instanceof StaticCall) {
            // Case 1: User::scoped(...)
            if ($node->class instanceof Name) {
                $className = $scope->resolveName($node->class);

                return new ObjectType($className);
            }

            return null;
        }

        $varType = $scope->getType($node->var);

        // Case 2: User::query()->scoped(...)
        // Extract TModel from Builder<TModel> instance
        if ((new ObjectType(Builder::class))->isSuperTypeOf($varType)->yes()) {
            return $this->getGenericModelType($varType);
        }

        // Case 3: $this->scoped(...) or $user->scoped(...)
        // Use the Model type directly if the caller is a Model instance
        if ((new ObjectType(Model::class))->isSuperTypeOf($varType)->yes()) {
            return $varType;
        }

        return null;
    }

    /**
     * Extracts TModel from a type that is expected to be Builder<TModel>.
     */
    private function getGenericModelType(Type $type): ?Type
    {
        // The Builder type must contain class information to resolve its generic TModel
        // @phpstan-ignore phpstanApi.instanceofType
        if (! $type instanceof TypeWithClassName) {
            return null;
        }

        // Get Builder<TModel> ancestor
        $builderType = $type->getAncestorWithClassName(Builder::class);

        if ($builderType === null) {
            return null;
        }

        $ancestorClassReflection = $builderType->getClassReflection();

        if ($ancestorClassReflection === null) {
            return null;
        }

        // Extract TModel from Builder<TModel> if it is a generic type
        // @phpstan-ignore phpstanApi.instanceofType
        if ($builderType instanceof GenericObjectType) {
            $types = $builderType->getTypes();

            return $types[0] ?? null;
        }

        return null;
    }
}
