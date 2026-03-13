<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\PersonalAccessTokenResult;
use Exception;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthService
{
    public function register(array $data)
{
        $user=User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'active'=>$data['active']

        ]);
        $token=$user->createToken('authToken')->accessToken;

        return
        [
            'user'=> $user,
            'token'=> $token ,
        ];

        }

    public function login(array $data)
{
    try {
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        if (! $user->active) {
            return response()->json([
                'message' => 'Account inactive'
            ], 403);
        }

        $token = $user->createToken('api-token')->accessToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Login failed'
        ], 500);
    }
}
    public function me($user)
    {
        return  response()->json($user);
    }
    public function logout($user)
    {
        $user->token()->revoke();
        return response()->json([
            'message'=>'logged out successfully'
        ]);
    }
}
?>
