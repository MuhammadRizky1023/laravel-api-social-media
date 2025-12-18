<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function  getMessage(int $user_id)
    {
        $message = Message::where('user_id', $user_id)->get();
        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil ditangkap',
            'data' => $message
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $user = JWTAuth::parseToken()->authenticate();

       $validator = Validator::make($request->all(), [
            'receiver_id' => 'required',
            'message_content' => 'required|string|max:255'
        ]);
        if ($validator->fails()) {
           return response()->json([
            'success' => false,
            'message' => $validators->errors()
           ], 400);
        }
        $message = Message::create([
            'sender_id' => $user->id,
            'reciever_id' => $request->reciever_id,
            'message_content' => $request->message_content
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil terkirim',
            'data' => $message
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $message = Message::find($id);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil ditangkap',
            'data' => $message
        ]);
    }

  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        Message::destroy($id);
        
        return response()->json([
            'success' => true,
            'message' => 'Pesan terhapus'
        ]);
    }
}
