<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Mentor;
use App\Models\Orangtua;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:siswa,mentor,orangtua',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // profile by role
        match ($request->role) {
            'siswa' => Siswa::create([
                'user_id' => $user->id,
                'nama_siswa' => $request->name,
                'email' => $request->email,
            ]),

            'mentor' => Mentor::create([
                'user_id' => $user->id,
                'nama_mentor' => $request->name,
                'email' => $request->email,
            ]),

            'orangtua' => Orangtua::create([
                'user_id' => $user->id,
                'nama_orangtua' => $request->name,
                'email' => $request->email,
            ]),
        };

        //  Auth::login($user);
        return redirect($this->redirectByRole($user->role));
    }

    private function redirectByRole(string $role):string
    {
        return match($role){
            'siswa' => route('siswa.dashboard'),
            'mentor' => route('mentor.dashboard'),
            'orangtua' => route('orangtua.dashboard'),
        };
    }
}
