<?php

namespace App\Telegram\Commands;

use Telegram\Bot\Commands\Command;
use Telegram\Bot\Keyboard\Keyboard;
use App\Models\TelegramUser;

class StartCommand extends Command
{
    protected string $name = 'start';
    protected string $description = 'Запуск бота';

    public function handle(): void
    {
        $chat = $this->getUpdate()->getMessage()->getChat();

        TelegramUser::updateOrCreate(
            ['chat_id' => $chat->getId()],
            [
                'name'     => $chat->getFirstName(),
                'username' => $chat->getUsername(),
            ]
        );

        $startButton = Keyboard::button(['text' => '/start']);
        $timeButton  = Keyboard::button(['text' => '/time']);

        $keyboard = Keyboard::make([
            'resize_keyboard' => true,
            'one_time_keyboard' => false,
        ])
        ->row([$startButton, $timeButton])
        ->setSelective(true);

        $this->replyWithMessage([
            'text' => 'привет',
            'reply_markup' => $keyboard,
        ]);
    }
}