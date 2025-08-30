<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;

class AdminController extends Controller
{
    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:Lecturer,Student'
        ]);

        // Auto-activate non-student (admin/lecturer) accounts
        $status = $validated['role'] === 'Student' ? 'INACTIVE' : 'ACTIVE';

        $user = User::create([
            'first_name' => $validated['name'],
            'last_name' => '',
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => $validated['role'],
            'email_verified_at' => now(),
            'status' => $status,
        ]);

        return response()->json(['message' => 'Account created successfully!']);
    }
}
