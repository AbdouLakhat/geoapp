<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    use hasFactory;
    protected $table = 'types';
    protected $fillable = ['libelle', 'image'];

}
