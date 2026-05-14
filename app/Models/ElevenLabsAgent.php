<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ElevenLabsAgent extends Model
{
    protected $fillable = ['agent_id', 'name', 'voice_id', 'system_prompt'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(TelegramUser::class);
    }
}