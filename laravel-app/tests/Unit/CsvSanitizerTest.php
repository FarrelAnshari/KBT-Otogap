<?php

namespace Tests\Unit;

use App\Support\CsvSanitizer;
use PHPUnit\Framework\TestCase;

class CsvSanitizerTest extends TestCase
{
    public function test_prefixes_dangerous_formula_triggers(): void
    {
        $this->assertSame("'=CMD|'/C calc'!A0", CsvSanitizer::cell("=CMD|'/C calc'!A0"));
        $this->assertSame("'+SUM(1,2)", CsvSanitizer::cell('+SUM(1,2)'));
        $this->assertSame("'-2+3", CsvSanitizer::cell('-2+3'));
        $this->assertSame("'@SUM(A1:A2)", CsvSanitizer::cell('@SUM(A1:A2)'));
        $this->assertSame("'\t123", CsvSanitizer::cell("\t123"));
    }

    public function test_preserves_safe_strings_numbers_and_empty_values(): void
    {
        $this->assertSame('Budi Santoso', CsvSanitizer::cell('Budi Santoso'));
        $this->assertSame('75000', CsvSanitizer::cell(75000));
        $this->assertSame('', CsvSanitizer::cell(null));
        $this->assertSame('', CsvSanitizer::cell(''));
    }
}
