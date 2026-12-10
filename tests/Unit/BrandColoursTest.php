<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class BrandColoursTest extends TestCase
{
    /**
     * Retired brand colours that must not come back: the first wrong pair (audit 2.1, 2.2)
     * and the navy and teal palette replaced by sky blue in batch 13.
     */
    private const RETIRED_COLOURS = ['#0B3B60', '#14B8A6', '#123B5C', '#22B7A7', '#0F7F74', '#0D2D47'];

    /** Retired token and class names: no navy or teal brand colours, and no stock Tailwind teal. */
    private const RETIRED_NAMES = '/brand-navy|brand-teal|--color-hero\b|\bbg-hero\b|\bteal-\d{2,3}\b|colors\.(navy|teal)/i';

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    /** @return array<int, string> Absolute paths of the views, the CSS and the config files. */
    private static function scannedFiles(): array
    {
        $paths = [];

        foreach (['resources/views', 'resources/css', 'config'] as $dir) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(self::root().'/'.$dir, RecursiveDirectoryIterator::SKIP_DOTS));

            foreach ($files as $file) {
                if (preg_match('/\.(php|css)$/', $file->getFilename())) {
                    $paths[] = $file->getPathname();
                }
            }
        }

        return $paths;
    }

    public function test_no_view_css_or_config_file_uses_a_retired_brand_colour(): void
    {
        $offenders = [];

        foreach (self::scannedFiles() as $path) {
            foreach (file($path) as $number => $line) {
                foreach (self::RETIRED_COLOURS as $colour) {
                    if (stripos($line, $colour) !== false) {
                        $offenders[] = str_replace(self::root().'/', '', $path).':'.($number + 1)." uses {$colour}";
                    }
                }
            }
        }

        $this->assertSame([], $offenders, "Use the brand-primary / brand-accent / brand-tint theme colours instead:\n".implode("\n", $offenders));
    }

    public function test_no_navy_or_teal_token_or_class_names_remain(): void
    {
        $offenders = [];

        foreach (self::scannedFiles() as $path) {
            foreach (file($path) as $number => $line) {
                if (preg_match(self::RETIRED_NAMES, $line, $match)) {
                    $offenders[] = str_replace(self::root().'/', '', $path).':'.($number + 1)." uses {$match[0]}";
                }
            }
        }

        $this->assertSame([], $offenders, implode("\n", $offenders));
    }

    public function test_theme_defines_the_sky_brand_colours(): void
    {
        $css = file_get_contents(self::root().'/resources/css/app.css');

        $this->assertMatchesRegularExpression('/--color-brand-primary:\s*#0369A1;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-primary-dark:\s*#075985;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-accent:\s*#0284C7;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-tint:\s*#F0F9FF;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-tint-strong:\s*#E0F2FE;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-footer:\s*#075985;/i', $css);

        // Body text and the flag colours are unchanged.
        $this->assertMatchesRegularExpression('/--color-ink:\s*#0F2233;/i', $css);
        $this->assertMatchesRegularExpression('/--color-flag:\s*#A8361F;/i', $css);
        $this->assertMatchesRegularExpression('/--color-flag-bg:\s*#FBE6E2;/i', $css);
    }

    public function test_email_config_colours_match_the_theme(): void
    {
        // Read as text: the config file calls public_path(), which needs the app.
        $config = file_get_contents(self::root().'/config/daskapital.php');

        foreach (['primary' => '#0369A1', 'primary_dark' => '#075985', 'accent' => '#0284C7', 'tint' => '#F0F9FF', 'ink' => '#0F2233'] as $key => $hex) {
            $this->assertMatchesRegularExpression("/'{$key}' => '{$hex}',/", $config);
        }
    }
}
