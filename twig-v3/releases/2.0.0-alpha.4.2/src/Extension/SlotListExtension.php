<?php

declare(strict_types=1);

namespace Dsfr\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\Markup;
use Twig\TwigFunction;

final class SlotListExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('dsfr_slot_list', [$this, 'slotList']),
        ];
    }

    /**
     * Splits captured slot content into top-level items, one item per li.
     *
     * Other targets receive structured children (VNodes, TemplateRef, DOM elements);
     * Twig only has the rendered string, hence the re-parse. Comments and whitespace
     * nodes are dropped, meaningful text becomes an item — same contract as
     * normalizeSlotNodes in React and Vue.
     *
     * The fragment is parsed inside a div: at the root, libxml applies a content model
     * that wraps bare text in a p and absorbs the following nodes into it.
     *
     * @return list<Markup>
     */
    public function slotList(string|\Stringable|null $content): array
    {
        $html = trim((string) $content);

        if ($html === '') {
            return [];
        }

        $previous = libxml_use_internal_errors(true);
        $document = new \DOMDocument('1.0', 'UTF-8');
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->documentElement;

        if ($root === null) {
            return [];
        }

        $items = [];

        foreach ($root->childNodes as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                continue;
            }

            if ($node->nodeType === XML_TEXT_NODE && trim($node->textContent) === '') {
                continue;
            }

            $items[] = new Markup($document->saveHTML($node), 'UTF-8');
        }

        return $items;
    }
}
