<?php
/**
 * This file is part of the UiKit.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\UiKit\Tests;

use PHPUnit\Framework\TestCase;
use RobiNN\UiKit\Tests\CustomComponets\RenderString;
use RobiNN\UiKit\UiKit;
use RuntimeException;
use Twig\Error\LoaderError;

final class UiKitTest extends TestCase {
    private UiKit $uikit;

    protected function setUp(): void {
        $this->uikit = new UiKit();
    }

    public function testGetFramework(): void {
        $this->assertSame('bootstrap5', $this->uikit->config->getFramework());
    }

    public function testFrameworkOptionsSetterGetter(): void {
        $this->uikit->setFrameworkOption('jquery', true);

        $this->assertTrue($this->uikit->getFrameworkOption('jquery'));
    }

    public function testCustomComponentIsNotSharedBetweenInstances(): void {
        $this->uikit->addComponent('not_shared', RenderString::class);

        $this->assertSame(RenderString::class, $this->uikit->getComponent('not_shared'));
        $this->assertNull(new UiKit()->getComponent('not_shared'));
    }

    public function testRenderMissingTemplate(): void {
        try {
            $this->uikit->render('missing');
            $this->fail('An exception was not thrown.');
        } catch (RuntimeException $runtimeException) {
            $this->assertStringContainsString('missing.twig', $runtimeException->getMessage());
            $this->assertInstanceOf(LoaderError::class, $runtimeException->getPrevious());
        }
    }

    public function testRenderInvalidTemplate(): void {
        $this->expectException(RuntimeException::class);

        $this->uikit->render('{{ alert( }}', [], true);
    }

    public function testAddSuggestions(): void {
        $this->assertSame('Did you mean "alert"?', $this->uikit->addSuggestions('alerrt'));
    }
}
