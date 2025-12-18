<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();
        $validator = Validator::make($request->all(), [
            'post_id' => 'required',
            'content' => 'required|string|max:255',
        ]);
        if ($string->fails()) {
           return respons->json([
            'success' => false,
            'data' => $validator->errors()
           ]);
        }
        $comment = Comment::create([
            'user_id' => $user->id,
            'post_id' => $request->post_id,
            'content' => $request->content
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil di buat',
            'data' => $comment
        ]);
    }

  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        Comment::destroy($id);
        return response()->json([
            'success' => true,
            'message' => 'Comment terhapus'
        ]);
    }
}
