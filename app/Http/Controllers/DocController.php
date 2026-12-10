<?php
namespace App\Http\Controllers;

use App\Models\{TechnicalDoc};

class DocController extends CrudController
{
    protected string $model = TechnicalDoc::class, $module = 'docs', $route = 'docs', $title = 'Biblioteca técnica';
    protected array $search = ['title','brand','model'], $columns = ['title','brand','model'];

    protected function fields(?int $id): array
    {
        return [
            'title' => ['Título','text','required|string|max:255'],
            'brand' => ['Marca','text','nullable|string|max:255'],
            'model' => ['Modelo','text','nullable|string|max:255'],
            'type' => ['Tipo','text','nullable|string|max:255'],
            'url' => ['Link','url','nullable|url:http,https'],
            'description' => ['Descrição','textarea','nullable|string'],
        ];
    }
}
