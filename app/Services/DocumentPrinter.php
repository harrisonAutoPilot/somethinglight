<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

class DocumentPrinter
{
    public function toPdf(string $html): string
    {
        $dir = storage_path('app/reports');
        File::ensureDirectoryExists($dir);

        if (! is_writable($dir)) {
            throw new RuntimeException('The PDF folder is not writable: '.$dir);
        }

        $id = uniqid('report-', true);
        $htmlPath = $dir.'/'.$id.'.html';
        $pdfPath = $dir.'/'.$id.'.pdf';
        $profile = $dir.'/'.$id.'-chrome';
        File::put($htmlPath, $html);

        $chrome = $this->chrome();
        $process = new Process([
            $chrome,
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

        $size = is_file($pdfPath) ? filesize($pdfPath) : 0;
        if (! $process->isSuccessful() || $size < 1000) {
            File::delete($pdfPath);
            $detail = trim($process->getErrorOutput().' '.$process->getOutput());
            throw new RuntimeException('Chrome at '.$chrome.' could not print the PDF. Exit '.$process->getExitCode().'. '.$detail);
        }

        return $pdfPath;
    }

    private function chrome(): string
    {
        $configured = config('services.chrome.path');
        $candidates = array_values(array_filter([
            is_string($configured) ? $configured : null,
            '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
            '/usr/bin/google-chrome',
            '/usr/bin/google-chrome-stable',
            '/usr/bin/chromium',
            '/usr/bin/chromium-browser',
            '/snap/bin/chromium',
        ]));

        foreach ($candidates as $path) {
            if (is_executable($path)) {
                return $path;
            }
        }

        $found = (new ExecutableFinder)->find('google-chrome')
            ?? (new ExecutableFinder)->find('google-chrome-stable')
            ?? (new ExecutableFinder)->find('chromium')
            ?? (new ExecutableFinder)->find('chromium-browser');

        if (is_string($found) && is_executable($found)) {
            return $found;
        }

        throw new RuntimeException('No Chrome or Chromium binary was found on this server.');
    }
}
