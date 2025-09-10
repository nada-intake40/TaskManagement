<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\LoginResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ApiResponse;
use App\Services\AuthService;

class AuthController extends Controller
{
    use ApiResponse ;

    protected $auth;

    public function __construct(AuthService $auth)
    {
        $this->auth = $auth;
    }

    public function login(LoginRequest $request)
    {
        $input = $request->all();
        $result = $this->auth->login($input);

        if(! $result){
            return self::ResponseFail(message: "Invalid credentials" , statusCode: 401);
        }

        return self::ResponseSuccess(data: ["user" => new LoginResource($result['user']) , "token" => $result['access_token'] ] ,
                                             message: "Login Successfully" ,
                                             statusCode: 202);
    }

    public function logout(Request $request)
    {
        $this->auth->logout($request->user());        
        return self::ResponseSuccess(message: "You have been successfully logged out!", statusCode: 200);
    }

    public function listEmployees()
    {
        $output = $this->auth->getEmployees();
        return self::ResponseSuccess(data : ["employees" => $output ]);
    }
}
