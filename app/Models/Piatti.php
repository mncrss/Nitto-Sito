<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piatti extends Model{
    protected $table = 'piatti';
    public $timestamps=false;
    protected $fillable = ['nome', 'descrizione', 'img_url', 'tipologia', 'prezzo'];
}
