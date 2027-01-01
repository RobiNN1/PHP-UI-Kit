<?php
/**
 * This file is part of the UiKit.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\UiKit\Tests;

use PHPUnit\Framework\TestCase;
use RobiNN\UiKit\Misc;

final class MiscTest extends TestCase {
    public function testArrayGet(): void {
        $array = [
            'alert' => [
                'colors' => [
                    'default' => 'alert-primary',
                    'success' => 'alert-success',
                ],
            ],
        ];

        $array_get = Misc::arrayGet($array, 'alert.colors.default');

        $this->assertSame('alert-primary', $array_get);
    }

    public function testArraySet(): void {
        $array = [
            'alert' => [
                'colors' => [
                    'default' => 'alert-primary',
                    'success' => 'alert-success',
                ],
            ],
        ];

        Misc::arraySet($array, 'alert.colors.default', 'blue');

        $expected = [
            'alert' => [
                'colors' => [
                    'default' => 'blue',
                    'success' => 'alert-success',
                ],
            ],
        ];

        $this->assertEqualsCanonicalizing($expected, $array);
    }

    public function testConvertFractions(): void {
        $this->assertSame(50, Misc::convertFractions(50));
        $this->assertEqualsWithDelta(50.0, Misc::convertFractions('50'), PHP_FLOAT_EPSILON);
        $this->assertSame(25, Misc::convertFractions('1/4'));
    }

    public function testSpaceLeft(): void {
        $this->assertSame(' test', Misc::space('test'));
    }

    public function testSpaceRight(): void {
        $this->assertSame('test ', Misc::space('test', true));
    }
}
