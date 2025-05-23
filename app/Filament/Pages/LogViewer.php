<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Request;

class LogViewer extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.log-viewer';

    public array $logs = [];
    public string $date;
    public ?string $level;

    public function mount()
    {
        $this->date = request()->get('date') ?? now()->format('Y-m-d');
        $this->level = request()->get('level') ?? null;
        $this->logs = $this->parseLogFile($this->date, $this->level);
    }

    public function parseLogFile($date, $filterLevel = null): array
    {
        $filePath = storage_path("logs/laravel-$date.log");

        if (!File::exists($filePath))
            return [];

        $content = File::get($filePath);
        $entries = preg_split('/\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\].*/', $content, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);
        preg_match_all('/\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\].*/', $content, $matches);
        $headers = $matches[0];

        $logs = [];
        foreach ($headers as $i => $header)
        {
            preg_match('/\[(.*?)\] (\w+)\.(\w+): (.*)/', $header, $parts);
            if (!$parts) continue;

            $timestamp = $parts[1];
            $env = $parts[2];
            $level = strtolower($parts[3]);
            $message = $parts[4];
            $full = $header . ($entries[$i] ?? '');

            if ($filterLevel && $filterLevel !== $level) continue;

            $logs[] = [
                'timestamp' => $timestamp,
                'level' => $level,
                'message' => $message,
                'full' => trim($full),
            ];
        }

        return array_reverse($logs); // Newest first
    }
}
