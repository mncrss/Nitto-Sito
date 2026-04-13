<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use App\Models\User;

class WhoController extends BaseController
{
    public function chisiamo(){
        if(!Session::get('user_id')){
            return redirect('login');
        }
        return view('chisiamo');
    }

    public function search($id)
    {
        if(!Session::get('user_id')){
            return response()->json(['ok' =>false, 'error' => 'Utente non autenticato!']);
        }
        
        $client_id = '6250146e6b5748fe9b91b5b621782d34';
        $client_secret = '085c2a1d074e40fcb3d46780992e5df6';
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, "https://accounts.spotify.com/api/token");
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
        $headers = array("Authorization: Basic ".base64_encode($client_id.":".$client_secret));
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        $token = json_decode($result)->access_token;

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, "https://api.spotify.com/v1/shows/" . $id);
        $headers = array("Authorization: Bearer ".$token);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        $podcast = json_decode($result);
       
        $output = [
            'nome' => $podcast->name,
            'descrizione' => $podcast->description,
            'immagine' => $podcast->images[0]->url,
            'episodi' => $podcast->total_episodes,
            'editore' => $podcast->publisher
        ];

        return response()->json($output);
    }
}