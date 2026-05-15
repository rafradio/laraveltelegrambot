<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Telegram\Handlers\MessageHandler;
use Illuminate\Support\Facades\Log;

class TelegramBotController extends Controller
{
    public function webhook(Request $request)
    {
        Log::info('Telegram webhook received', [
            'ip' => $request->ip(),
            'payload' => $request->all(),
        ]);

        try {
            $update = Telegram::getWebhookUpdate();
            $text = $update->getMessage()->getText() ?? '';

            if (str_starts_with($text, '/')) {
                Telegram::commandsHandler(true);
                return response('OK', 200);
            }

            (new MessageHandler())->handle($update);
            return response('OK', 200);

        } catch (\Throwable $e) {
            Log::error('Webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response('Error', 500);
        }
    }
}
