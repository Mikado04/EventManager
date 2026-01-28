<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $event_id
 * @property int $ticket_id
 * @property string $name
 * @property string $email
 * @property string $qr_code
 * @property bool $is_checked
 * @property \Illuminate\Support\Carbon|null $checked_in_at
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $user_id
 * @property int|null $checked_in_by
 * @property-read \App\Models\User|null $checkedInBy
 * @property-read \App\Models\Event $event
 * @property-read \App\Models\Ticket $ticket
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereCheckedInAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereCheckedInBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereEventId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereIsChecked($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereTicketId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Participant whereUserId($value)
 * @mixin \Eloquent
 */
class Participant extends Model

{
    protected $fillable = [
        'event_id',
        'ticket_id',
        'user_id',
        'name',
        'email',
        'qr_code',
        'status',
        'is_checked_in',
        'checked_in_at',  
        'checked_in_by',
    ];

    protected $casts = [
        'is_checked' => 'boolean',
        'checked_in_at' => 'datetime',
    ];
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
{
    return $this->belongsTo(User::class);
}

public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }
}
