<?php

namespace App\Telegram\Commands;

use Telegram\Bot\Commands\Command;

class TimeCommand extends Command
{
    protected string $name = 'time';
    protected string $description = 'Показать текущее время';

    public function handle(): void
    {
        $time = now()->format('H:i:s');
        $this->replyWithMessage(['text' => "Текущее время: {$time}"]);
    }
}
