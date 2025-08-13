<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use App\Models\User;


// class AuthController extends Controller
// {
//     public function register(){
//         return view('auth.register');
//     }

//     public function registerPost(Request $request){
//         $request->validate([
//             'username' => 'required|string|max:50',
//             'email' => 'required|unique:users,email|email:dns',
//             'password'=> 'required|min:6|confirmed',
//         ]);
//         $user = new User();
//         $user->name = $request->username;
//         $user->email = $request->email;
//         $user->password = bcrypt($request->password);
//         if($user->save()){
//             return redirect('login')->with('success','User created successfully');
//         }
//         else{
//             return redirect('registerPost')->with('error','User creation failed');
//         }
//     }

//     public function login(){
//         return view('auth.login');
//     }

//     public function loginPost(Request $request){
//         $request->validate([
//             'email'=> 'required|email:dns',
//             'password'=> 'required|min:6'
//             ]);
//             $credentials = $request->only('email','password');
//             if(Auth::attempt($credentials)){
//                 return redirect('home')->with('success','login successful');
//             }
//             return back()->withErrors([
//                 'email' => 'Invalid email or password.'
//             ])->withInput();

//         }

//         public function logout(){
//             Auth::logout();
//             return redirect('login')->with('success','You logged out successfully');
//         }
// }

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email'=> 'required|string|email|unique:users',
            'password'=> 'required|string|min:6'
        ]);

        $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
        ]);

        $token = JWTAuth::fromuser($user);

        return response()->json([
            'token'=> $token,
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error'=> 'Invalid Credentials'], 401);
        }
        return $this->respondWithToken($token);
    }

    public function me()
    {
        $user = response()->json(auth()->user());
        return response()->json(['user'=>$user]);
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Logged out Successfully'],0);
    }

    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'token'=> $token,
            'token_type'=>'bearer',
            'expires_in'=>auth()->factory()->getTTL() *60
        ]);
    }
}