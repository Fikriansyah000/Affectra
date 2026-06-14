<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showForm()
    {
        $classes = Kelas::orderBy('nama')->get();
        return view('auth.register', compact('classes'));
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:siswa,guru',
        ];

        // Conditional validation for siswa
        if ($request->input('role') === 'siswa') {
            $rules['kelas'] = 'required|exists:classes,id';
            $rules['nis'] = 'required|string|max:20|unique:users,nis';
        }

        $validated = $request->validate($rules);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'class_id' => $validated['role'] === 'siswa' ? $validated['kelas'] : null,
            'nis' => $validated['role'] === 'siswa' ? $validated['nis'] : null,
        ]);

        Auth::login($user);

        if ($user->isGuru()) {
            return redirect('/teacher/dashboard');
        }

        return redirect('/student/dashboard');
    }
}
