<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TelegramUser extends Model
{
    protected $fillable = ['chat_id', 'name', 'username'];

    public function agents(): BelongsToMany
    {
        return $this->belongsToMany(ElevenLabsAgent::class);
    }

    public function currentAgent()
    {
        return $this->agents()->first();
    }
}