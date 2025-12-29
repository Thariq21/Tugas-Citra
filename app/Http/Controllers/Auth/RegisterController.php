<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Validator untuk input register.
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'], // optional avatar
            'role' => ['nullable', 'string'],
        ]);
    }

    /**
     * Buat user baru setelah validasi.
     */
    protected function create(array $data)
    {
        $request = request();
        $fileavatar = $request->file('avatar');

        if ($fileavatar) {
            // Jika user upload avatar
            $namaavatar = time() . "_" . $fileavatar->getClientOriginalName();
            $upload_path = public_path('avatar/'); // simpan di public/avatar
            $fileavatar->move($upload_path, $namaavatar);
        } else {
            // Jika user tidak upload avatar, pakai default
            $namaavatar = 'default-avatar.png';
        }

        // Simpan user baru
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'avatar'=> $namaavatar,
            'role'=> $data['role'] ?? 'user', // default user
            'password' => Hash::make($data['password']),
        ]);
    }
}