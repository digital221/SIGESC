<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsNotification extends Model
{
    protected $table = 'sms_notifications';

    protected $fillable = [
        'user_id',
        'to',
        'body',
        'status', // sent, failed, etc.
        'sent_at',
        'error_message',
    ];
}
