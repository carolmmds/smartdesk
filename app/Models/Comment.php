<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ticket;

class Comment extends Model
{
    protected $fillable = ['ticket_id', 'message'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
