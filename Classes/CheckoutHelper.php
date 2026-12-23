<?php

declare(strict_types=1);

namespace Plandalf\Neos;

use Neos\Eel\ProtectedContextAwareInterface;

class CheckoutHelper implements ProtectedContextAwareInterface
{
    public function allowsCallOfMethod($methodName): bool
    {
        return in_array($methodName, ['element', 'page'], true);
    }

    public function element(string $kind, object $node, array $settings, bool $editing): string
    {
        $fields = match ($kind) {
            'checkout' => ['link', 'label', 'mode', 'frame', 'size', 'timer', 'align', 'class'],
            'embed' => ['link', 'mode'],
            'timer' => ['timer', 'frame'],
        };
        $args = [];
        foreach ($fields as $field) {
            $args[$field] = $node->getProperty($field);
        }
        $host = $settings['host'] ?? '';
        if (!is_string($host) || !Markup::host($host)) {
            return $editing ? '<div>Check the Plandalf host in Settings.yaml.</div>' : '';
        }
        $markup = Markup::render($kind, $args, ($settings['mode'] ?? '') === 'test' ? 'test' : 'live');
        if (!$editing) {
            return $markup;
        }
        $title = ['checkout' => 'Buy button', 'embed' => 'Inline Checkout', 'timer' => 'Deadline timer'][$kind];
        $detail = $markup === ''
            ? ($kind === 'timer' ? 'Enter a valid Timer slug.' : 'Check the Checkout link and any Timer slug.')
            : htmlspecialchars($kind === 'timer' ? $args['timer'] : $args['link'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return "<div><strong>Plandalf $title</strong> $detail</div>";
    }

    public function page(string $html, array $settings, bool $editing): string
    {
        $host = $settings['host'] ?? '';
        $end = strripos($html, '</body>');
        if ($editing || !is_string($host) || !Markup::host($host) || $end === false
            || str_contains($html, '/js/plandalf-sdk.js')
            || (($settings['loadOnEveryPage'] ?? false) !== true
                && !preg_match('/<(button|div) [^>]*data-plandalf-(present|mount|promo)="/', $html))) {
            return $html;
        }
        return substr_replace($html, '<script async src="https://' . $host . '/js/plandalf-sdk.js"></script>', $end, 0);
    }
}
