<?php
namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\{Client, Device, ServiceOrder};

class OrderController extends CrudController
{
    protected string $model = ServiceOrder::class, $module = 'orders', $route = 'orders', $title = 'Ordens de serviço';
    protected array $search = ['reported_defect','status'], $columns = ['id','client_id','status','total'];

    protected function fields(?int $id): array
    {
        $status = [];
        foreach (['aguardando_avaliacao','em_analise','aguardando_aprovacao','aguardando_peca','em_manutencao','concluido','entregue','cancelado'] as $s) $status[$s] = ucfirst(str_replace('_', ' ', $s));
        return [
            'id' => ['Nº','hidden','nullable'],
            'client_id' => ['Cliente','select','required|exists:clients,id', Client::pluck('name','id')],
            'device_id' => ['Aparelho','select',['required', Rule::exists('devices','id')->where('client_id', request('client_id'))], Device::with('client')->get()->mapWithKeys(fn ($d) => [$d->id => "{$d->brand} {$d->model} ({$d->client->name})"])],
            'status' => ['Status','select','required|in:'.implode(',', array_keys($status)), $status],
            'reported_defect' => ['Defeito relatado','textarea','required|string'],
            'requested_service' => ['Serviço','textarea','nullable|string'],
            'expected_completion' => ['Previsão','date','nullable|date'],
            'labor_cost' => ['Mão de obra','number','nullable|numeric|min:0'],
            'parts_cost' => ['Peças','number','nullable|numeric|min:0'],
            'discount' => ['Desconto','number','nullable|numeric|min:0'],
            'notes' => ['Observações','textarea','nullable|string'],
        ];
    }
}
