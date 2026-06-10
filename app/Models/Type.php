<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Lieuxmodel;

class Type extends Model
{
    use HasFactory;
    protected $table = 'types';
    protected $fillable = ['libelle', 'image'];
    public function lieux()
    {
        return $this->hasMany(Lieuxmodel::class, 'type_id');
    }
}
