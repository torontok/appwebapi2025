<?php

namespace App\Http\Controllers;

use App\Models\TUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\TryCatch;
use Termwind\Components\Raw;
use Tymon\JWTAuth\Facades\JWTAuth;
class UserController extends Controller
{
    public function actionGetAll(){
        try{
            $listuser = TUser::all();
        return response()->json($listuser);
        }catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al cargar',
            'error'   => $e->getMessage()
        ], 500);
    }
        
    }
    public function actionInsert (Request $request){
    try {
        $tuser = new TUser();
        $tuser->idUser    = uniqid();
        $tuser->firstName = trim($request->input('firstName'));
        $tuser->surName   = trim($request->input('surName'));
        $tuser->email = trim($request->input('email'));
        $tuser->password = Hash::make(trim($request->input('password')));
        $tuser->createdAt = now();
        $tuser->updatedAt = now();
        $tuser->save();

        $token = JWTAuth::fromUser($tuser);
        return response()->json([
            'message' => 'Usuario creado correctamente',
            'token'    => $token
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al crear el usuario',
            'error'   => $e->getMessage()
        ], 500);
    }
    }

    public function actionLogin(Request $request){
        $credentials = $request->only('email', 'password');

        // 🔑 Usar el guard 'api'
        if (! $token = JWTAuth::attempt($credentials)) {
            return response()->json(['error' => 'Credenciales inválidas'], 401);
        }
        $expiresIn = JWTAuth::factory()->setTTL(5)->getTTL() * 60;
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => $expiresIn
        ]);
    }

    public function profile()
    {
        return response()->json(auth('api')->user());
    }

    // Logout
    public function logout()
    {
        JWTAuth::logout();
        return response()->json(['message' => 'Sesión cerrada']);
    }

    public function actionDelete($idUser){
        $tuser = TUser::find($idUser);
        $tuser -> delete();
        return response()->json([
            "message"=>"usuario eliminado"
        ]);
    }

    public function actionUpdate(Request $request,$idUser){
        $tuser = TUser::find($idUser);
        try{
            $tuser -> firstName = trim($request->input('firstName'));
            $tuser -> surName = trim($request->input('surName'));
            $tuser->emailUser = trim($request->input('emailUser'));
            $tuser->passUser = Hash::make(trim($request->input('passUser')));
            $tuser -> updatedAt = now();
            $tuser -> save();
            return response()->json([
                'message'=>'persona actualizada',
                'data'=>$tuser
            ]);
        }catch (\Exception $e) {
        return response()->json([
            'message' => 'Error al actualizar usuario',
            'error'   => $e->getMessage()
        ], 500);
    }

    }

    public function actionView($idUser){
        $tuser = TUser::find($idUser);
        return response()->json([
            'status'=>'succes',
            'data'=>$tuser
        ]);
    }
}
