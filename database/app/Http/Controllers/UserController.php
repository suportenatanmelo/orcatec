<?php
namespace App\Http\Controllers;

use App\Models\{User};

class UserController extends CrudController
{
    protected string $model = User::class, $module = 'users', $route = 'users', $title = 'Usuários';
    protected array $search = ['name','email'], $columns = ['name','email','role'];

    protected function fields(?int $id): array
    {
        return [
            'name' => ['Nome','text','required|string|max:255'],
            'email' => ['E-mail','email','required|email|unique:users,email,'.$id],
            'password' => ['Senha','password',($id ? 'nullable' : 'required').'|string|min:8'],
            'role' => ['Perfil','select','required|in:admin,tecnico,atendente', ['admin'=>'Admin','tecnico'=>'Técnico','atendente'=>'Atendente']],
            'active' => ['Ativo','select','required|boolean', [1=>'Sim',0=>'Não']],
        ];
    }
}
