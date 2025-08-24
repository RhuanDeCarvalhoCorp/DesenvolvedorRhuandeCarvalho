<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    // Método para exibir o formulário de edição do perfil
    public function edit()
    {
        return view('profile.edit');
    }

    // Método para atualizar o nome do usuário
    public function updateName(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user->name = $request->name;
        $user->save();

        return redirect()->route('profile.edit')->with('status', 'Nome atualizado com sucesso!');
    }

    // Método para atualizar a senha do usuário
    public function updatePassword(Request $request)
    {
        $user = $request->user();

        // Valida se a senha atual está correta
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'A senha atual está incorreta.',
            ]);
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile.edit')->with('status', 'Senha alterada com sucesso!');
    }
}