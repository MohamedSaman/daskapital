<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class BrandColoursTest extends TestCase
{
    /** Old, incorrect brand colours that must not come back (audit 2.1, 2.2). */
    private const RETIRED_COLOURS = ['#0B3B60', '#14B8A6'];

    public function test_no_blade_file_uses_the_retired_brand_colours(): void
    {
        $views = dirname(__DIR__, 2).'/resources/views';
        $offenders = [];

        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($views, RecursiveDirectoryIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            foreach (file($file->getPathname()) as $number => $line) {
                foreach (self::RETIRED_COLOURS as $colour) {
                    if (stripos($line, $colour) !== false) {
                        $offenders[] = str_replace($views.'/', '', $file->getPathname()).':'.($number + 1)." uses {$colour}";
                    }
                }
            }
        }

        $this->assertSame([], $offenders, "Use the brand-navy / brand-teal / brand-teal-deep theme colours instead:\n".implode("\n", $offenders));
    }

    public function test_theme_defines_the_brand_colours(): void
    {
        $css = file_get_contents(dirname(__DIR__, 2).'/resources/css/app.css');

        $this->assertMatchesRegularExpression('/--color-brand-navy:\s*#123B5C;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-teal:\s*#22B7A7;/i', $css);
        $this->assertMatchesRegularExpression('/--color-brand-teal-deep:\s*#0F7F74;/i', $css);
    }
}
