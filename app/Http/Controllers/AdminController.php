<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Pega todos os usuários menos o próprio admin logado
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.users', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        // Inverte o status atual (se estava ativo, desativa; se estava inativo, ativa)
        $user->active = !$user->active;
        $user->save();

        return redirect()->back()->with('update', 'Status do usuário atualizado!');
    }
}