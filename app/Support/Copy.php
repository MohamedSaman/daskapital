<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Helpers for client-supplied wording that may contain "[To confirm: ...]"
 * placeholders. Placeholders stay visible on the page, highlighted, until
 * the client supplies the real text.
 */
final class Copy
{
    private const PLACEHOLDER = '/\[To confirm:[^\]]*\]/';

    /** Escape the text and wrap each placeholder in a highlighted <mark>. */
    public static function mark(?string $text): HtmlString
    {
        return new HtmlString((string) preg_replace(self::PLACEHOLDER, '<mark class="to-confirm">$0</mark>', e((string) $text)));
    }

    /** The text with placeholders removed, for places a visitor never reads (structured data). */
    public static function withoutPlaceholders(?string $text): string
    {
        return trim((string) preg_replace('/\s+/', ' ', (string) preg_replace(self::PLACEHOLDER, '', (string) $text)));
    }
}
