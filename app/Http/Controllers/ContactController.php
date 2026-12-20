<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function ValidationFormulaire(Request $request) {
        if ($request->sujet != "" && $request-> email != "" && $request->message != "" && filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
        $sujet = $request->sujet;
        $mail = $request->email;
        $message = $request->message;
        Contact::create(array(
            'sujet' => $sujet,
            'email' => $mail,
            'message' => $message
));
//return view('flash', []);
return redirect('/contact')->with('success', 'Message envoyé');
        }
        return redirect('/contact')->with('error', 'Votre Message n\'as pas pu être envoyé');
}
        public function main()
{
    return view('contact', []);
}

    }

