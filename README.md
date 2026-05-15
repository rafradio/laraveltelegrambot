# Telegram Voice Bot (Laravel + Yandex SpeechKit)

Краткое руководство по развёртыванию и настройке проекта.

## Основные этапы

1. Установить Laravel и пакет `irazasyed/telegram-bot-sdk`
2. Добавить GuzzleHTTP для внешних запросов (`composer require guzzlehttp/guzzle`)
3. Настроить подключение к MySQL в `.env` и выполнить миграции (`php artisan migrate`)
4. Поднять HTTPS-туннель на порт 8000 (`npx localtunnel --port 8000`)
5. Зарегистрировать вебхук в Telegram (`Telegram::setWebhook(['url' => 'https://<домен>/telegram/webhook'])`)
6. Исключить маршрут `/telegram/webhook` из CSRF-проверки
7. Реализовать обработку команд `/start` и `/time` с сохранением пользователей в БД
8. Получить API-ключ и Folder ID в Яндекс.Облаке (SpeechKit). Область действия yc.ai.speechkitTts.execute<br>
   роль в каталоге ai.speechkit-tts.user.
9. Создать сервис `YandexSpeechKitService` для синтеза речи
10. Настроить `MessageHandler` для обработки текстовых сообщений и отправки голосовых через `sendVoice`
11. Очистить очередь зависших обновлений при смене домена (`drop_pending_updates=true`)
12. Настроить прокси в `config/telegram.php` для стабильной работы Telegram API в РФ

## Быстрый запуск

- Запустить туннель: `npx localtunnel --port 8000`
- Проверить статус вебхука (через tinker): `Telegram::getWebhookInfo()` или с обращением к Api Telegram
- Запустить сервер разработки: `php artisan serve`
- Протестировать бота: отправить `/start` или произвольный текст в Telegram.
- Любое текстовое сообщение обрабатывается и возвращается его голосовая озвучка.