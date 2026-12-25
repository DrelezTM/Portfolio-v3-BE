<?php

namespace App\Support;

use DOMDocument;
use DOMElement;

class SvgSanitizer
{
    private const BLOCKED_ELEMENTS = [
        'script',
        'foreignobject',
        'iframe',
        'object',
        'embed',
        'link',
        'meta',
        'base',
        'animate',
        'set',
        'animatemotion',
        'animatetransform',
    ];

    /**
     * Sanitize raw SVG XML by removing active content, event handlers, and external references.
     */
    public static function clean(string $rawSvg): ?string
    {
        if (trim($rawSvg) === '') {
            return null;
        }

        $previousErrorState = libxml_use_internal_errors(true);
        $dom = new DOMDocument();
        $loaded = $dom->loadXML($rawSvg, LIBXML_NONET | LIBXML_NSCLEAN);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        if (!$loaded || !$dom->documentElement) {
            return null;
        }

        if (strtolower($dom->documentElement->localName ?? $dom->documentElement->nodeName) !== 'svg') {
            return null;
        }

        self::sanitizeNode($dom->documentElement);

        $output = $dom->saveXML($dom->documentElement);
        return $output !== false ? $output : null;
    }

    private static function sanitizeNode(DOMElement $element): void
    {
        // Iterate backwards over childNodes because we may remove elements
        for ($i = $element->childNodes->length - 1; $i >= 0; $i--) {
            $child = $element->childNodes->item($i);
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->localName ?? $child->nodeName);
                if (in_array($tag, self::BLOCKED_ELEMENTS, true)) {
                    $element->removeChild($child);
                    continue;
                }
                self::sanitizeNode($child);
            } elseif ($child && $child->nodeType === XML_PI_NODE) {
                $element->removeChild($child);
            }
        }

        if (!$element->hasAttributes()) {
            return;
        }

        $toRemove = [];
        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->nodeName);
            $localName = strtolower($attr->localName ?? $attr->nodeName);
            $value = preg_replace('/[\x00-\x20\x7f]+/', '', $attr->nodeValue ?? '');

            if (str_starts_with($name, 'on') || str_starts_with($localName, 'on')) {
                $toRemove[] = $attr->nodeName;
                continue;
            }

            if (in_array($localName, ['href', 'src', 'action', 'formaction'], true)) {
                if ($value !== '' && !str_starts_with($value, '#')) {
                    $toRemove[] = $attr->nodeName;
                }
                continue;
            }

            if ($localName === 'style') {
                if (preg_match('/javascript:|vbscript:|expression\s*\(|url\s*\(\s*["\']?\s*(?!#)/i', $attr->nodeValue ?? '')) {
                    $toRemove[] = $attr->nodeName;
                }
            }
        }

        foreach ($toRemove as $attrName) {
            $element->removeAttribute($attrName);
        }
    }
}
