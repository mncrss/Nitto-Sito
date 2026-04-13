<?php
namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use App\Models\Prenotazioni;
use Illuminate\Http\Request;

class PrenoController extends BaseController
{
    public function prenota()
    {
        if(!Session::get('user_id')){
            return redirect('login');
        }
        return view('prenota');
    }

    public function do_prenotazioni(Request $request)
    {
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }
        $nome = $request->input('nome');
        $cognome = $request->input('cognome');
        $data = $request->input('data');
        $ora = $request->input('ora');
        $info = $request->input('info');

        if (empty($info)) {
            $info = 'Nessuna informazione aggiuntiva fornita';
        }
            
        $prenotazione = new Prenotazioni;
        $prenotazione->user_id = Session::get('user_id');
        $prenotazione->nome = $nome;
        $prenotazione->cognome = $cognome;
        $prenotazione->data = $data;
        $prenotazione->ora = $ora;
        $prenotazione->info = $info;

        if ($prenotazione->save()) {
            return response()->json(['ok' => true, 'status' => 1, 'message' => 'Prenotazione effettuata con successo!']);
        } else {
            return response()->json(['ok' => false,'status' => 0, 'message' => 'Errore durante il salvataggio della prenotazione.']);
        }
    }
}
