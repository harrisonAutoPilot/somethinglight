<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;

class DocumentPrinter
{
    public function toPdf(string $html): string
    {
        $dir = storage_path('app/reports');
        File::ensureDirectoryExists($dir);

        $id = uniqid('report-', true);
        $htmlPath = $dir.'/'.$id.'.html';
        $pdfPath = $dir.'/'.$id.'.pdf';
        $profile = $dir.'/'.$id.'-chrome';
        File::put($htmlPath, $html);

        $process = new Process([
            $this->chrome(),
            '--headless',
            '--disable-gpu',
            '--no-pdf-header-footer',
            '--hide-scrollbars',
            '--no-sandbox',
            '--user-data-dir='.$profile,
            '--virtual-time-budget=12000',
            '--print-to-pdf='.$pdfPath,
            'file://'.$htmlPath,
        ]);
        $process->setTimeout(25);
        $process->run();

        File::delete($htmlPath);
        File::deleteDirectory($profile);

        if (! $process->isSuccessful() || ! is_file($pdfPath) || filesize($pdfPath) < 1000) {
            File::delete($pdfPath);
            throw new RuntimeException('The PDF could not be prepared.');
        }

        return $pdfPath;
    }

    private function chrome(): string
    {
        $candidates = [
            '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
            '/usr/bin/google-chrome',
            '/usr/bin/google-chrome-stable',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
        ];

        foreach ($candidates as $path) {
            if (is_executable($path)) {
                return $path;
            }
        }

        throw new RuntimeException('The PDF could not be prepared.');
    }
}
