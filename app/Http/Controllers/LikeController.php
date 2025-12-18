<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Like;
use Illuminate\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class LikeController extends Controller
{
   
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = JWTAuth::parseToken()->authenticate();
        $validator = Validator::make($request->all(), [
            'post_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()
            ]);
        }
        $like = Like::create([
            'user_id' => $user->id,
            'post_id' => $request->post_id
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Like Berhasil',
            'data' => $like
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        Like::destroy($id);

        return response()->json([
            'success' => true,
            'message' => 'Like terhapus'
        ]);
    }

}
