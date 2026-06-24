<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $event_id
 * @property string $name
 * @property string $email
 * @property Carbon|null $reminded_3d_at
 * @property Carbon|null $reminded_24h_at
 * @property-read Event $event
 */
class EventAttendee extends Model
{
    protected $guarded = [];

    protected $casts = [
        'reminded_3d_at' => 'datetime',
        'reminded_24h_at' => 'datetime',
    ];

    /** @return BelongsTo<Event, $this> */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
