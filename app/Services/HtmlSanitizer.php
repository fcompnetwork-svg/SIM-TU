<?php

declare(strict_types=1);

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike',
        'span', 'div', 'ul', 'ol', 'li', 'blockquote',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'hr', 'a', 'font',
    ];

    private const ALLOWED_ATTRS = ['style', 'colspan', 'rowspan', 'align', 'color', 'face', 'size', 'href'];

    public static function sanitize(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Jika plain text tanpa tag HTML, ubah baris baru ke paragraf
        if (! str_contains($html, '<')) {
            return nl2br(e($html));
        }

        $dom = new DOMDocument('1.0', 'UTF-8');
        $prevUseErrors = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="sanitizer-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($prevUseErrors);

        $root = $dom->getElementById('sanitizer-root');
        if (! $root) {
            return e(strip_tags($html));
        }

        self::cleanNode($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }

        return $result;
    }

    private static function cleanNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    $node->removeChild($child);
                    continue;
                }

                $attrsToRemove = [];
                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->name);
                    if (! in_array($attrName, self::ALLOWED_ATTRS, true)) {
                        $attrsToRemove[] = $attr->name;
                        continue;
                    }
                    if ($attrName === 'href' && ! preg_match('/^https?:\/\//i', trim($attr->value))) {
                        $attrsToRemove[] = $attr->name;
                    }
                    if ($attrName === 'style' && preg_match('/(expression\s*\(|url\s*\(|javascript:|@import|behavior\s*:|-moz-binding)/i', $attr->value)) {
                        $attrsToRemove[] = $attr->name;
                    }
                    if ($attrName === 'style' && preg_match('/(expression|javascript:|vbscript:|url\s*\()/i', $attr->value)) {
                        $attrsToRemove[] = $attr->name;
                    }
                }
                foreach ($attrsToRemove as $attrName) {
                    $child->removeAttribute($attrName);
                }

                self::cleanNode($child);
            }
        }
    }
}

