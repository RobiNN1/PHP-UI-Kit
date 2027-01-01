<?php
/**
 * This file is part of the UiKit.
 * Copyright (c) Róbert Kelčák (https://kelcak.com/)
 */

declare(strict_types=1);

namespace RobiNN\UiKit\Twig;

use RobiNN\UiKit\Config;
use RobiNN\UiKit\UiKit;
use RuntimeException;
use Twig\Environment;
use Twig\Error\Error;
use Twig\Error\LoaderError;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

class Twig {
    private Environment $twig;

    /**
     * Init TPL engine.
     *
     * @param array<string, string> $paths
     */
    public function init(UiKit $uikit, Config $config, array $paths = []): Environment {
        $loader = new FilesystemLoader($config->getFrameworkPath($config->getFramework()).'/templates/twig');

        $this->twig = new Environment($loader, [
            'cache' => $config->getCache(),
            'debug' => $config->getDebug(),
        ]);

        foreach ($paths as $namespace => $path) {
            try {
                $loader->addPath((string) realpath($path), $namespace);
            } catch (LoaderError $e) {
                echo $e->getMessage();
            }
        }

        if ($config->getDebug()) {
            $this->twig->addExtension(new DebugExtension());
        }

        $this->twig->addExtension(new TwigUiKitExtension($uikit));

        $this->twig->addGlobal('uikit_version', UiKit::VERSION);
        $this->twig->addGlobal('current_framework', $uikit->config->getFramework());

        return $this->twig;
    }

    /**
     * Render template.
     *
     * @param array<string, mixed> $data
     *
     * @throws RuntimeException If the template does not exist or contains an error.
     */
    public function render(string $tpl, array $data = [], bool $string = false): string {
        try {
            if ($string) {
                return $this->twig->createTemplate($tpl)->render($data);
            }

            return $this->twig->render($tpl.'.twig', $data);
        } catch (Error $e) {
            throw new RuntimeException($e->getMessage(), 0, $e);
        }
    }
}
