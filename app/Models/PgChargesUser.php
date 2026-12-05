<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PgChargesUser extends Model
{
    use HasFactory;
    protected $table = 'pg_charges_users';
    protected $fillable = [
        'card_name',
        'pg_charges' ,
        'charges_type' ,
      
    ];
}
