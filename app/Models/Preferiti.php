<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preferiti extends Model{
    protected $table = 'preferiti';
    public $timestamps = false;
    protected $fillable = ['username', 'piatto_id', 'nome_piatto', 'img_url',  'descrizione','tipologia', 'prezzo'];
    
    public function user(){
        return $this->belongsTo('App\Models\User', 'username', 'username');
    }

    public function piatti()
    {
        return $this->hasMany('App\Models\Piatti');
    }
}