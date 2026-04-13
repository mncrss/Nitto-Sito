<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Session;
use App\Models\User;
use Illuminate\Http\Request;

class LoginController extends BaseController
{
    
    public function indice(){
        return view('indice');
    }
    
    public function login_form(){
        if(Session::get('user_id')){
            return redirect('homepage');
        }
        $error = Session::get('error');
        Session::forget('error');
        return view('login')->with('error', $error);
     }
 
    public function do_login(){
        if(Session::get('user_id')){
            return redirect('homepage');
        }
      
        if(strlen(request('username')) == 0 || strlen(request('password')) == 0){
            Session::put('error', 'vuoto');
            return redirect('login')->withInput();
        }

        $user = User::where('username', request('username'))->first();
        if(!$user || !password_verify(request('password'), $user->password)){
            Session::put('error', 'credenziali');
            return redirect('login')->withInput();
        }
        
        Session::put('user_id', $user->user_id);
        Session::put('username', $user->username);
        Session::put('immagine', $user->immagine);

        return redirect('homepage');
    }
 

    public function register_form(){
        if(Session::get('user_id')){
            return redirect('homepage');
        }
        
        $error = Session::get('error');
        Session::forget('error');
        return view('register')->with('error', $error);
    }

    public function do_register(Request $request){
        if(Session::get('user_id')){
            return redirect('homepage');
        }

        if(strlen(request('name')) == 0 || strlen(request('surname')) == 0 || strlen(request('email')) == 0 || strlen(request('username')) == 0 || strlen(request('password')) == 0 || strlen(request('confirm_password')) == 0){
            return redirect('register')->withInput();
        }else if(request('password') != request('confirm_password')){
            Session::put('error', 'password');
            return redirect('register')->withInput();
        }else if(User::where('username', request('username'))->first()){
            return redirect('register')->withInput();
        }else if(User::where('email', request('email'))->first()){
            return redirect('register')->withInput();
        }

        if ($request->hasFile('immagine')) {
            $image = $request->file('immagine');
    
            $allowedTypes = ['jpeg', 'png', 'jpg'];
            $fileExtension = $image->getClientOriginalExtension();
            if (!in_array($fileExtension, $allowedTypes)) {
                Session::put('error', 'formato');
                return redirect('register')->withInput();
            }
    
            if ($image->getSize() > 2097152) { 
                Session::put('error', 'dimensioni');
                return redirect('register')->withInput();
            }
    
            $imageName = $image->getClientOriginalName();
            $image->move(public_path('css/immagini'), $imageName);
    
            $immagine = 'css/immagini/' . $imageName;
        } else{
            $immagine = 'css/immagini/default.png'; 
        }

        $user = new User;
        $user->immagine = $immagine;
        $user->name = request('name');
        $user->surname = request('surname');
        $user->email = request('email');
        $user->username = request('username');
        $user->password = password_hash(request('password'), PASSWORD_BCRYPT);
        $user->save();

        Session::put('user_id', $user->user_id);
        Session::put('username', $user->username);
        Session::put('immagine', $user->immagine);
        return redirect('homepage');
    }

    public function logout(){
        Session::flush();
        return redirect('indice');
    }

    public function checkEmail(Request $request)
    {
        if (!$request->has('q')) {
            return response()->json('Non dovresti essere qui', 400);
        }

        $email = $request->query('q');
        
        $exists = User::where('email', $email)->exists();

        return response()->json(['exists' => $exists]);
    }

    public function checkUsername(Request $request)
    {
        if (!$request->has('q')) {
            return response()->json('Non dovresti essere qui', 400);
        }

        $username = $request->query('q');

        $exists = User::where('username', $username)->exists();

        return response()->json(['exists' => $exists]);
    }
}
