<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $user_id
 * @property string $sg_user_id
 * @property string $sg_api_secret
 * @property string $webhook_token
 * @property string|null $webhook_secret
 * @property string|null $telegram_bot_token
 * @property string|null $telegram_chat_id
 */
#[Fillable(['user_id', 'sg_user_id', 'sg_api_secret', 'webhook_token', 'webhook_secret', 'telegram_bot_token', 'telegram_chat_id', 'last_verified_at', 'status'])]
#[Hidden(['sg_api_secret', 'webhook_secret', 'telegram_bot_token'])]
class SproutGigsCredential extends Model
{
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'sg_api_secret' => 'encrypted',
            'webhook_secret' => 'encrypted',
            'telegram_bot_token' => 'encrypted',
            'last_verified_at' => 'datetime',
        ];
    }
}
