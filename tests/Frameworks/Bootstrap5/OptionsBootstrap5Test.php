<?php
/**
 * This file is part of the UiKit.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\UiKit\Tests\Frameworks\Bootstrap5;

use RobiNN\UiKit\Tests\ComponentTestCase;

final class OptionsBootstrap5Test extends ComponentTestCase {
    public function testFluidContainerWithClass(): void {
        $this->assertSame('<div class="container-fluid custom">', $this->uikit->container_open(true, ['class' => 'custom'])->__toString());
    }

    public function testGridWithNumericString(): void {
        $this->assertSame('<div class="col-6">', $this->uikit->grid_open(['50'])->__toString());
    }

    public function testActiveAndDisabledButton(): void {
        $button = $this->uikit->button('Button', 'button', ['active' => true, 'disabled' => true])->__toString();

        $this->assertStringContainsString('class="btn btn-secondary active disabled"', $button);
    }

    public function testMenuDropdownWithTitleAtTheEnd(): void {
        $menu = $this->uikit->menu('test', [
            [['title' => 'Sub Item', 'link' => 'sub_link.php'], 'title' => 'Dropdown'],
        ])->__toString();

        $this->assertStringContainsString('<a class="dropdown-item" href="sub_link.php">Sub Item</a>', $menu);
    }

    public function testPaginationLinkWithEncodedCharacters(): void {
        $pagination = $this->uikit->pagination([1], ['link' => '?q=a%20b&p=%s', 'prev_next' => false])->__toString();

        $this->assertStringContainsString('href="?q=a%20b&amp;p=1"', $pagination);
    }

    public function testTextareaPlaceholder(): void {
        $textarea = $this->uikit->textarea('test', options: ['placeholder' => 'Write something'])->__toString();

        $this->assertStringContainsString('placeholder="Write something"', $textarea);
    }

    public function testButtonGroupItemClass(): void {
        $button_group = $this->uikit->button_group([
            'test' => ['title' => 'Button', 'class' => 'item', 'btn_options' => ['class' => 'option']],
        ], ['item_class' => 'all'])->__toString();

        $this->assertStringContainsString('class="btn btn-secondary all item option"', $button_group);
    }
}
