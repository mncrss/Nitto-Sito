<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use Illuminate\Http\Request; 
use App\Models\User;
use App\Models\Piatti;
use App\Models\Preferiti;
use Illuminate\Support\Facades\DB;

class MenuController extends BaseController
{
    public function menu(){
        if(!Session::get('user_id')){
            return redirect('login');
        }
        return view('menu');
    }

    public function mostra_piatti(Request $request)
    {
        $tipologia = $request->query('tipologia');
        $piatti = DB::table('piatti')->where('tipologia', 'like', "%$tipologia%")->get();
        return response()->json($piatti);
    }

    public function add_prefe(Request $request)
    {
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }
        $user_id = Session::get('user_id');

        $piatto_id = $request->input('piatto_id');
        $nome = $request->input('nome_piatto');
        $immagine = $request->input('img_url');
        $descrizione = $request->input('descrizione');
        $prezzo = $request->input('prezzo');

        $existingFavorite = DB::table('preferiti')->where('user_id', $user_id)->where('piatto_id', $piatto_id)->exists();
        if($existingFavorite)
        {
            return response()->json(['ok' => false, 'error' => 'Piatto già presente nei preferiti']);
        }
        else
        {
            $piatto = new Preferiti;
            $piatto->user_id = $user_id;
            $piatto->piatto_id = $piatto_id;
            $piatto->nome_piatto = $nome;
            $piatto->img_url = $immagine;
            $piatto->descrizione = $descrizione;
            $piatto->prezzo = $prezzo;
            $piatto->save();

            return response()->json(['ok' => true]);
        }
    }

    public function vini($nome){
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }

        $api_key = 'c69c34e7147c439a9c4f83f55aa34ef5';
        $endpoint = 'https://api.spoonacular.com/food/wine/recommendation?wine='.$nome.'&number=4&apiKey='.$api_key;

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);             
    
        echo $response;
    }
}