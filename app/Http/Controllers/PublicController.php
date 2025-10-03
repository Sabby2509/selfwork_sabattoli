<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public $users = [
        ['name'=>'Mario', 'surname'=>'Rossi', 'role'=>'Senior Manager'],
        ['name'=>'Serena', 'surname'=>'Verdi', 'role'=>'HR'],
        ['name'=>'Valter', 'surname'=>'Bianchi', 'role'=>'Developer']
    ];
    public function homepage() {
    return view('welcome');
}

public function aboutUs(){
    
    return view('about-us', ['users'=> $this->users]);
}

public function aboutUsDetail($name){
    foreach($this->users as $user){
        if($name == $user['name']){
            return view('about-us-detail', ['user'=>$user]);
        }
    }
}

public function contacts(){
    return view('contacts');
}

public function contactUs(Request $request){
    $user = $request->input('user');
    $email = $request->input('email');
    $message = $request->input('message');
    $userData = compact('user', 'email', 'message');


    try{
       Mail::to($email)->send(new ContactMail($userData));
    }catch(Exception $e){
        return redirect()->route('homepage')->with('emailError', 'errore, riprovare');
    }
     
    return redirect(route('homepage'))->with('emailSent', 'Hai inviato una email');
}

public function profile(){
    return view('user.profile');

}
}
