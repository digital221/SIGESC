<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MailNotification extends Model
{
    protected $table = 'mail_notifications';

    protected $fillable = [
        'user_id',
        'to',
        'subject',
        'body',
        'status', // sent, failed, etc.
        'sent_at',
        'error_message',
    ];
}
