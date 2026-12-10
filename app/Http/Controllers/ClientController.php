<?php
namespace App\Http\Controllers;

use App\Models\{Client};

class ClientController extends CrudController
{
    protected string $model = Client::class, $module = 'clients', $route = 'clients', $title = 'Clientes';
    protected array $search = ['name','cpf','phone','email'], $columns = ['name','cpf','phone'];

    protected function fields(?int $id): array
    {
        return [
            'name' => ['Nome','text','required|string|max:255'],
            'cpf' => ['CPF','text','nullable|string|max:255'],
            'phone' => ['Telefone','text','nullable|string|max:255'],
            'whatsapp' => ['WhatsApp','text','nullable|string|max:255'],
            'email' => ['E-mail','email','nullable|email'],
            'address' => ['Endereço','text','nullable|string|max:255'],
            'notes' => ['Observações','textarea','nullable|string'],
        ];
    }
}
