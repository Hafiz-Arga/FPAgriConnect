<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Halaman Chat
    |--------------------------------------------------------------------------
    */

    public function index($id)
    {
        $user = Auth::user();

        if ($id == $user->id) {
            return redirect()->back();
        }

        $lawan = User::findOrFail($id);

        ChatMessage::where('pengirim_id', $id)
            ->where('penerima_id', $user->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        $chatRows = ChatMessage::where(function ($q) use ($user, $id) {
                $q->where('pengirim_id', $user->id)
                  ->where('penerima_id', $id);
            })
            ->orWhere(function ($q) use ($user, $id) {
                $q->where('pengirim_id', $id)
                  ->where('penerima_id', $user->id);
            })
            ->orderBy('id')
            ->get();

        $lastMessageId = $chatRows->max('id') ?? 0;

        return view('chat.index', compact(
            'lawan',
            'chatRows',
            'lastMessageId'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Kirim Pesan AJAX
    |--------------------------------------------------------------------------
    */

    public function send(Request $request, $id)
    {
        $request->validate([
            'pesan' => 'required|string'
        ]);

        $message = ChatMessage::create([
            'pengirim_id' => Auth::id(),
            'penerima_id' => $id,
            'pesan' => $request->pesan,
            'is_read' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Ambil Pesan Baru AJAX
    |--------------------------------------------------------------------------
    */

    public function messages(Request $request, $id)
    {
        $userId = Auth::id();

        $sinceId = $request->get('since_id', 0);

        $messages = ChatMessage::where(function ($q) use ($userId, $id) {
                $q->where('pengirim_id', $userId)
                  ->where('penerima_id', $id);
            })
            ->orWhere(function ($q) use ($userId, $id) {
                $q->where('pengirim_id', $id)
                  ->where('penerima_id', $userId);
            })
            ->where('id', '>', $sinceId)
            ->orderBy('id')
            ->get();

        ChatMessage::where('pengirim_id', $id)
            ->where('penerima_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true
            ]);

        return response()->json([
            'messages' => $messages,
            'last_id' => $messages->max('id') ?? $sinceId
        ]);
    }
}