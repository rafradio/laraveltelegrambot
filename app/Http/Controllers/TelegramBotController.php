<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;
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
            Telegram::commandsHandler(true);
            return response('OK', 200);
        } catch (\Throwable $e) {
            Log::error('Telegram webhook error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response('Error', 500);
        }
    }
}
