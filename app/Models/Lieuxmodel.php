<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lieuxmodel extends Model
{
    use hasFactory;
    protected $table = 'lieux';

    protected $fillable = ['nom', 'latitude', 'longitude', 'type'];
}
