<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Very small template renderer. Templates are plain PHP files under /templates.
 * A view is rendered inside the shared layout unless $layout is set to null.
 */
final class View
{
    private const TEMPLATE_DIR = BASE_PATH . '/templates';

    /**
     * Render a template within the layout and echo it.
     *
     * @param array<string, mixed> $data
     */
    public static function render(string $template, array $data = [], ?string $layout = 'layout'): void
    {
        $content = self::capture($template, $data);

        if ($layout === null) {
            echo $content;
            return;
        }

        // Expose $content + shared data to the layout.
        echo self::capture($layout, array_merge($data, ['content' => $content]));
    }

    /**
     * Render a template to a string.
     *
     * @param array<string, mixed> $data
     */
    public static function capture(string $template, array $data = []): string
    {
        $file = self::TEMPLATE_DIR . '/' . ltrim($template, '/') . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Template introuvable : {$template}");
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    /**
     * Escape a value for safe HTML output (XSS protection).
     */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
