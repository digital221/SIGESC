<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppNotification extends Model
{
    protected $table = 'whatsapp_notifications';

    protected $fillable = [
        'user_id',
        'to',
        'template',
        'body',
        'status', // sent, failed, etc.
        'sent_at',
        'error_message',
    ];
}
