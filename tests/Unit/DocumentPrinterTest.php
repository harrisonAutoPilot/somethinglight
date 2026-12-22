<?php

namespace Tests\Unit;

use App\Services\DocumentPrinter;
use Tests\TestCase;

class DocumentPrinterTest extends TestCase
{
    public function test_printer_writes_a_pdf_when_chrome_is_available(): void
    {
        $path = app(DocumentPrinter::class)->toPdf('<html><body><h1>Calorie target</h1><p>1,661 kcal</p></body></html>');

        $this->assertFileExists($path);
        $this->assertGreaterThan(1000, filesize($path));
        $this->assertSame('%PDF', substr((string) file_get_contents($path), 0, 4));

        unlink($path);
    }
}
