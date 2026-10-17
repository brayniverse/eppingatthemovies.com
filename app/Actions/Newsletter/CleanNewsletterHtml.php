<?php

namespace App\Actions\Newsletter;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;
use Dom\XPath;

/**
 * Turn a Mailchimp email into HTML that is safe to show inside a public page.
 *
 * Emails are laid out with tables and inline styles, so the layout is flattened into a single
 * column that the page's own styles take over. Only an allowlist of tags and attributes is
 * kept, and Mailchimp's own furniture is removed: the preheader and footer, unsubscribe and
 * "view in browser" links, tracking pixels and any merge tags that were left unrendered.
 */
class CleanNewsletterHtml
{
    /**
     * Tags removed along with everything inside them.
     */
    private const array DROPPED_TAGS = [
        'script', 'style', 'noscript', 'template', 'iframe', 'object', 'embed', 'form', 'input',
        'button', 'select', 'textarea', 'link', 'meta', 'title', 'head', 'svg', 'math', 'video', 'audio',
    ];

    /**
     * Layout tags replaced by their contents, with cells becoming blocks so their text stays apart.
     */
    private const array UNWRAPPED_TAGS = ['table', 'thead', 'tbody', 'tfoot', 'tr', 'center', 'font'];

    private const array CELL_TAGS = ['td', 'th'];

    /**
     * The tags kept, with the attributes each may carry. Anything else is unwrapped.
     *
     * @var array<string, list<string>>
     */
    private const array ALLOWED = [
        'a' => ['href', 'title'],
        'img' => ['src', 'alt', 'width', 'height'],
        'p' => [], 'br' => [], 'hr' => [], 'div' => [], 'span' => [],
        'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [], 'sub' => [], 'sup' => [], 'small' => [],
        'blockquote' => [], 'ul' => [], 'ol' => [], 'li' => [], 'figure' => [], 'figcaption' => [],
    ];

    /**
     * Mailchimp's wrappers for the preheader and footer, across its classic and new templates.
     */
    private const string FURNITURE_XPATH = '//*[@id="templatePreheader" or @id="templateFooter"'
        .' or contains(concat(" ", normalize-space(@class), " "), " mcnPreviewText ")'
        .' or contains(concat(" ", normalize-space(@class), " "), " mcePreheader ")'
        .' or contains(concat(" ", normalize-space(@class), " "), " mceFooterSection ")'
        .' or contains(concat(" ", normalize-space(@class), " "), " footerContainer ")]';

    /**
     * Links that only make sense to the person the email was sent to.
     */
    private const string PERSONAL_LINK_PATTERN = '~list-manage\.com/(unsubscribe|profile|vcard|track)|campaign-archive\.com|mailchi\.mp/|\*\|[A-Z_]+\|\*|forward-to-friend~i';

    private const string MERGE_TAG_PATTERN = '/\*\|([^|]+)\|\*/';

    public function __invoke(string $html): string
    {
        $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
        $body = $document->body;

        if ($body === null) {
            return '';
        }

        $this->removeAll((new XPath($document))->query(self::FURNITURE_XPATH));
        $this->removeAll($body->querySelectorAll(implode(',', self::DROPPED_TAGS)));
        $this->removePersonalLinks($body);
        $this->removeTrackingPixels($body);
        $this->clean($body);
        $this->replaceMergeTags($document);
        $this->removeEmptyBlocks($body);

        return trim($body->innerHTML);
    }

    /**
     * @param  iterable<Node>  $nodes
     */
    private function removeAll(iterable $nodes): void
    {
        foreach (iterator_to_array($nodes) as $node) {
            $node->parentNode?->removeChild($node);
        }
    }

    private function removePersonalLinks(Element $body): void
    {
        foreach (iterator_to_array($body->querySelectorAll('a[href]')) as $link) {
            if (preg_match(self::PERSONAL_LINK_PATTERN, $link->getAttribute('href'))) {
                $link->remove();
            }
        }
    }

    private function removeTrackingPixels(Element $body): void
    {
        foreach (iterator_to_array($body->querySelectorAll('img')) as $image) {
            $isPixel = $image->getAttribute('width') === '1' || $image->getAttribute('height') === '1';

            if ($isPixel || ! $this->isWebUrl($image->getAttribute('src') ?? '')) {
                $image->remove();
            }
        }
    }

    /**
     * Strip disallowed attributes and unwrap or relabel disallowed tags, children first.
     */
    private function clean(Element $element): void
    {
        foreach (iterator_to_array($element->childNodes) as $child) {
            if (! $child instanceof Element) {
                if (! $child instanceof Text) {
                    $child->remove();
                }

                continue;
            }

            $this->clean($child);

            $tag = strtolower($child->localName);

            if (in_array($tag, self::CELL_TAGS, true)) {
                $child = $this->rename($child, 'div');
                $tag = 'div';
            }

            if (! array_key_exists($tag, self::ALLOWED) || in_array($tag, self::UNWRAPPED_TAGS, true)) {
                $child->replaceWith(...iterator_to_array($child->childNodes));

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                if (! in_array($attribute->name, self::ALLOWED[$tag], true)) {
                    $child->removeAttribute($attribute->name);
                }
            }

            if ($tag === 'a' && ! $this->isLinkUrl($child->getAttribute('href') ?? '')) {
                $child->removeAttribute('href');
            }
        }
    }

    private function rename(Element $element, string $tag): Element
    {
        $replacement = $element->ownerDocument->createElement($tag);
        $replacement->append(...iterator_to_array($element->childNodes));
        $element->replaceWith($replacement);

        return $replacement;
    }

    /**
     * Greetings read naturally without a name ("Hi there,"); every other merge tag is dropped.
     */
    private function replaceMergeTags(HTMLDocument $document): void
    {
        foreach ((new XPath($document))->query('//text()[contains(., "*|")]') as $text) {
            $text->data = preg_replace_callback(
                self::MERGE_TAG_PATTERN,
                fn (array $match) => $match[1] === 'FNAME' ? 'there' : '',
                $text->data,
            );
        }
    }

    /**
     * Remove blocks left with no text or image once the layout and furniture have gone.
     */
    private function removeEmptyBlocks(Element $body): void
    {
        do {
            $removed = 0;

            foreach (iterator_to_array($body->querySelectorAll('div, span, p, li, ul, ol, h1, h2, h3, h4, h5, h6, strong, b, em, i, u, a, figure, blockquote')) as $element) {
                if (trim(str_replace("\u{00A0}", ' ', $element->textContent)) === '' && $element->querySelector('img') === null) {
                    $element->remove();
                    $removed++;
                }
            }
        } while ($removed > 0);
    }

    private function isWebUrl(string $url): bool
    {
        return (bool) preg_match('~^https?://~i', $url);
    }

    private function isLinkUrl(string $url): bool
    {
        return $this->isWebUrl($url) || str_starts_with(strtolower($url), 'mailto:');
    }
}
