<?php

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;


class AdminController extends Controller
{
    //
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|min:3|max:20',
            'last_name' => 'required|string|min:3|max:20',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|alpha_num|min:6|max:12|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'statusCode' => 422,
                'message' => $validator->errors()->first(),
                'data' => []
            ], 422);
        }

        try {
            $data = $request->only(['first_name', 'last_name', 'email']);
            $data['email'] = strtolower(trim($data['email']));
            $data['password'] = Hash::make($request->password);

            $admin = Admin::create($data);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Admin registered successfully!',
                'data' => $admin->only(['id', 'first_name', 'last_name', 'email']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'statusCode' => 500,
                'message' => 'Server error: ' . $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    public function login(Request $request)
    {
        
    }
}
