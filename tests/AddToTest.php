<?php
/**
 * This file is part of the UiKit.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\UiKit\Tests;

use PHPUnit\Framework\TestCase;
use RobiNN\UiKit\AddTo;
use RobiNN\UiKit\UiKit;

final class AddToTest extends TestCase {
    protected function setUp(): void {
        AddTo::$tests = false;
        AddTo::$js = '';
        AddTo::$css = '';
    }

    protected function tearDown(): void {
        AddTo::$js = '';
        AddTo::$css = '';
    }

    public function testJs(): void {
        AddTo::js('addToTest()');
        AddTo::js('addToTest()'); // The same code is added only once.
        AddTo::js('Test()'); // It is only a part of the code above.

        $this->assertSame("addToTest()\nTest()", AddTo::$js);
    }

    public function testHeadIsCaseSensitive(): void {
        AddTo::head('<link href="AddTo.css">');
        AddTo::head('<link href="addto.css">');
        AddTo::head('<link href="addto.css">');

        $this->assertStringContainsString('<link href="AddTo.css"><link href="addto.css">', AddTo::getHeadTags());
        $this->assertSame(1, substr_count(AddTo::getHeadTags(), 'addto.css'));
    }

    public function testMinifyCss(): void {
        AddTo::css('.add-to :hover { color: #f00; } /* multi
            line */ .add-to:focus { top: 0; }');

        new UiKit()->layout('');

        $this->assertStringContainsString('<style>.add-to :hover{color:#f00}.add-to:focus{top:0}</style>', AddTo::getHeadTags());
    }
}
