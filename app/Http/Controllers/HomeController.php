<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use App\Models\User;
use App\Models\Recensione;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends BaseController
{
    public function indice(){
        return view('indice');
    }

    public function homepage(){
        if(!Session::get('user_id')){
            return redirect('login');
        }
        $username = Session::get('username');
        return view('homepage')->with('username', $username);
    }

    public function recensioni(){
        if(!Session::get('user_id')){
            return [];
        }

        $recensioni = DB::table('recensioni')->inRandomOrder()->take(4)->get();        
        return response()->json($recensioni);
    }

    public function do_recensioni(Request $request){
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }

        if(strlen($request->input('recensione')) == 0 || $request->input('rating') == 0){
            return redirect('homepage')->withInput();
        }

        $username = Session::get('username');
        $user = User::where('username', $username)->first();
        if (!$user) {
            return response()->json(['ok' => false, 'error' => 'Utente non trovato!']);
        }
        $immagine = $user->immagine;

        $recensione = new Recensione;
        $recensione->user_id = Session::get('user_id');
        $recensione->username = $username;
        $recensione->immagine = $immagine;
        $recensione->recensione = $request->input('recensione');
        $recensione->rating = $request->input('rating');

        if ($recensione->save()) {
            return response()->json(['ok' => true, 'status' => 1, 'message' => 'Recensione effettuata con successo!']);
        } else {
            return response()->json(['ok' => false,'status' => 0, 'message' => 'Errore durante il salvataggio della recensione.']);
        }
    }
}