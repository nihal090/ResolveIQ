<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'customer_id',
        'assigned_to',
        'subject',
        'description',
        'priority',
        'status',
    ];

    // Ticket belongs to a customer
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // Ticket belongs to an assigned agent
    public function agent()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    // Ticket has many replies
    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }
    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }
}