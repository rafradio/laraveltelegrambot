<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('eleven_labs_agent_telegram_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('telegram_user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('eleven_labs_agent_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['telegram_user_id', 'eleven_labs_agent_id'], 'tg_user_agent_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleven_labs_agent_telegram_user');
    }
};