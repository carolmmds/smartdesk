<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name', 'phone', 'email', 'cpf', 'cep', 'address'];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
