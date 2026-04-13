<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use App\Models\User;
use App\Models\Preferiti;
use App\Models\Prenotazioni;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB;

class ProfileController extends BaseController
{
    public function profile(){
        if(!Session::get('user_id')){
            return redirect('login');
        }

        $username = Session::get('username');
        $user = User::where('username', $username)->first();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'Utente non trovato!']);
        }
        $immagine = $user->immagine;

        return view('profile')->with(['username' => $username, 'immagine' => $immagine]);
    }

    public function mostra_prefe()
    {
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }

        $user_id = Session::get('user_id');
        $user = User::where('user_id', $user_id)->first();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'Utente non trovato!']);
        }

        $preferiti = Preferiti::where('user_id', $user->user_id)->get();
        return response()->json($preferiti);
    }


    public function mostra_preno()
    {
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }

        $user_id = Session::get('user_id');
        $user = User::where('user_id', $user_id)->first();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'Utente non trovato!']);
        }

        $prenotazioni = Prenotazioni::where('user_id', $user->user_id)->get();
        return response()->json($prenotazioni);
    }

    public function rimuovi_prefe(Request $request)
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
            $existingFavorite = DB::table('preferiti')->where('user_id', $user_id)->where('piatto_id', $piatto_id)->delete();
            return response()->json(['ok' => true, 'piatto_id' => $piatto_id]);
        }

        return response()->json(['ok' => false, 'error' => 'Piatto non trovato nei preferiti']);
    }
}