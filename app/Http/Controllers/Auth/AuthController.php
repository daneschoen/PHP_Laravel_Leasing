<?php
namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController {
public function register(Request $r){
$user = User::create([
'name'=>$r->name,
'email'=>$r->email,
'password'=>Hash::make($r->password)
]);
return ['token'=>$user->createToken('api')->plainTextToken];
}

public function login(Request $r){
$user = User::where('email',$r->email)->first();
if(!$user || !Hash::check($r->password,$user->password)){
return response()->json(['error'=>'Invalid'],401);
}
return ['token'=>$user->createToken('api')->plainTextToken];
}
}
