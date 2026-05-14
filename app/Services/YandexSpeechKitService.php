<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class YandexSpeechKitService
{
    protected Client $client;
    protected string $apiKey;
    protected string $folderId;
    protected string $voice;

    public function __construct()
    {
        $this->apiKey = config('services.yandex.api_key');
        $this->folderId = config('services.yandex.folder_id');
        $this->voice = config('services.yandex.voice', 'oksana');

        $this->client = new Client([
            'timeout' => 30,
            'connect_timeout' => 10,
        ]);
    }

    /**
     * Синтезирует текст в речь через Яндекс SpeechKit
     * @see https://cloud.yandex.ru/docs/speechkit/tts/http-api
     */
    public function synthesize(string $text, ?string $voice = null): ?string
    {
        $voice = $voice ?: $this->voice;
        $url = 'https://tts.api.cloud.yandex.net/speech/v1/tts:synthesize';

        try {
            // 🔥 Важно: form_params вместо json + правильный Content-Type
            $response = $this->client->post($url, [
                'headers' => [
                    'Authorization' => 'Api-Key ' . $this->apiKey,
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                // 🔥 form_params автоматически кодирует данные как application/x-www-form-urlencoded
                'form_params' => [
                    'text' => $text,
                    'lang' => 'ru-RU',
                    'voice' => $voice,
                    'format' => 'mp3',
                    'sampleRateHertz' => 48000,
                    'folderId' => $this->folderId,
                ],
                // 🔥 stream=true для бинарного ответа
                'stream' => true,
            ]);

            $tempDir = storage_path('app/temp');
            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0775, true);
            }

            $tempFile = $tempDir . '/voice_' . uniqid() . '.mp3';
            file_put_contents($tempFile, $response->getBody()->getContents());

            if (filesize($tempFile) > 0) {
                return $tempFile;
            }

            Log::warning('Yandex SpeechKit: пустой аудиофайл', ['text' => $text]);
            @unlink($tempFile);
            return null;

        } catch (\Throwable $e) {
            Log::error('Yandex SpeechKit error', [
                'message' => $e->getMessage(),
                'text' => $text,
                'voice' => $voice,
            ]);
            return null;
        }
    }
}