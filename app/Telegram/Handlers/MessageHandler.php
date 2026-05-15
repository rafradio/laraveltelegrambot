<?php

namespace App\Telegram\Handlers;

use Telegram\Bot\Objects\Update;
use Telegram\Bot\Laravel\Facades\Telegram;
use Telegram\Bot\FileUpload\InputFile;
use App\Models\TelegramUser;
use App\Services\YandexSpeechKitService;
use Illuminate\Support\Facades\Log;

class MessageHandler
{
    public function handle(Update $update): void
    {
        $message = $update->getMessage();
        if (!$message || !$message->getText()) {
            return;
        }

        $chatId = $message->getChat()->getId();
        $text = trim($message->getText());
        $firstName = $message->getChat()->getFirstName();

        TelegramUser::updateOrCreate(
            ['chat_id' => $chatId],
            ['name' => $firstName, 'username' => $message->getChat()->getUsername()]
        );

        Log::info("TTS запрос от {$chatId}: {$text}");

        $tts = new YandexSpeechKitService();
        $audioFile = $tts->synthesize($text);

        if ($audioFile && file_exists($audioFile)) {
            Telegram::sendAudio([
                'chat_id' => $chatId,
                'audio' => InputFile::create($audioFile, 'yandex_voice.mp3'),
                'caption' => 'Ваш текст озвучен',
            ]);

            @unlink($audioFile);
        } else {
            Telegram::sendMessage([
                'chat_id' => $chatId,
                'text' => 'Не удалось сгенерировать голос. Попробуйте текст короче.'
            ]);
        }
    }
}