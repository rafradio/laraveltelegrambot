# Telegram Voice Bot (Laravel + Yandex SpeechKit)

Краткое руководство по развёртыванию и настройке проекта.

## Основные этапы

1. Установить Laravel и пакет `irazasyed/telegram-bot-sdk`
2. Добавить GuzzleHTTP для внешних запросов (`composer require guzzlehttp/guzzle`)
3. Настроить подключение к MySQL в `.env` и выполнить миграции (`php artisan migrate`)
4. Поднять HTTPS-туннель на порт 8000 (`npx localtunnel --port 8000`)
5. Зарегистрировать вебхук в Telegram <br>
   (например tinker `Telegram::setWebhook(['url' => 'https://<домен>/telegram/webhook'])`)<br>
   (или в браузере через обращение к api telegram)
6. Ник телеграм бота @radio2testbot
7. Исключить маршрут `/telegram/webhook` из CSRF-проверки
8. Реализовать обработку команд `/start` и `/time` с сохранением пользователей в БД
9. Получить API-ключ и Folder ID в Яндекс.Облаке (SpeechKit). Область действия yc.ai.speechkitTts.execute<br>
   роль в каталоге ai.speechkit-tts.user.
10. Создать сервис `YandexSpeechKitService` для синтеза речи
11. Настроить `MessageHandler` для обработки текстовых сообщений `sendMessage` и отправки голосовых через `sendVoice`
12. Пример конфигурации окружения в файле .env.example

## Быстрый запуск

- Запустить туннель: `npx localtunnel --port 8000`
- Проверить статус вебхука (через tinker): `Telegram::getWebhookInfo()` или через браузер с обращением к Api Telegram
- Запустить сервер разработки: `php artisan serve`
- Протестировать бота: отправить `/start` или произвольный текст в Telegram.
- Любое текстовое сообщение обрабатывается и возвращается его голосовая озвучка.