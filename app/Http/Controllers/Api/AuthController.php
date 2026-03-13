<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
     return   $this->authService->register($request->all());
    }
    public function login(Request $request)
    {
        return $this->authService->login($request->all());
    }
    public function me(Request $request)
    {
        return $this->authService->me($request->user());
    }
    public function logout( Request $request)
    {
       return  $this->authService->logout($request->user());
    }

     public function inactive()
     {
        return view('inactive');
     }

}

?>
