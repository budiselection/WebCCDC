<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules()
    {
        return [
            'name'      => 'required|string|max:100',
            'username'  => 'required|string|max:30|unique:users,username',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|string|min:6|confirmed',
            'nim'       => 'nullable|string|max:15|unique:users,nim',
            'gender'    => 'required|in:L,P',
            'no_hp'     => 'required|string|max:15',
            'alamat'    => 'nullable|string',
            'role'      => 'required|in:Mahasiswa,Alumni,Umum',
        ];
    }
}