<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;
use Rector\Set\ValueObject\SetList;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Rector\TypeDeclaration\Rector\FunctionLike\ReturnTypeFromReturnNewRector;
use Rector\TypeDeclaration\Rector\FunctionLike\ReturnTypeFromStrictNativeCallRector;
use Rector\CodeQuality\Rector\If_\CombineIfRector;
use Rector\Strict\Rector\Declare_\DeclareStrictTypesRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->paths([
        __DIR__ . '/app',
        __DIR__ . '/database',
        __DIR__ . '/routes',
        __DIR__ . '/tests',
    ]);

    $rectorConfig->skip([
        __DIR__ . '/bootstrap',
        __DIR__ . '/storage',
        __DIR__ . '/vendor',
    ]);

    $rectorConfig->sets([
        SetList::STRICT_BOOLEANS,
        SetList::DEAD_CODE,
        SetList::EARLY_RETURN,
        SetList::TYPE_DECLARATION,
        SetList::CODE_QUALITY,
        SetList::CODING_STYLE,
        LevelSetList::UP_TO_PHP_82
    ]);

    $rectorConfig->rules([
        DeclareStrictTypesRector::class,
        ClassPropertyAssignToConstructorPromotionRector::class,
        ReturnTypeFromReturnNewRector::class,
        ReturnTypeFromStrictNativeCallRector::class,
        CombineIfRector::class,
    ]);
};
