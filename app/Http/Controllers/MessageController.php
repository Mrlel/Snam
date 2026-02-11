<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;


class MessageController extends Controller
{
    public function store(Request $request){
        $validated = $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'sujet' => 'required|string|max:255',
            'message_s' => 'required|string',
        ]);

        Message::create([
            'nom_complet' => $validated['nom_complet'],
            'email' => $validated['email'],
            'sujet' => $validated['sujet'],
            'message_s' => $validated['message_s'],
            'status' => 'unread',
        ]);
        return redirect()->back()->with('success', 'Message envoyé avec succès');
    }

    public function index(){
        $messages = Message::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.messages', compact('messages'));
    }
    public function destroy($id){
        $message = Message::find($id);
        $message->delete();
        return redirect()->back()->with('success', 'Message supprimé avec succès');
    }
    
public function make_all_read()
{
    Message::where('status', 'unread')
        ->update(['status' => 'read']);

    return redirect()->back()
        ->with('success', 'Tous les messages non lus ont été marqués comme lus');
}

}
