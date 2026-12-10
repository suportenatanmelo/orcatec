<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name','email','password','role','active'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['password' => 'hashed', 'active' => 'boolean'];

    public function allowed(string $module, string $action): bool
    {
        if ($this->role === 'admin') return true;
        $v = ['view']; $all = ['view','create','edit'];
        $map = [
            'tecnico' => ['clients'=>$v,'devices'=>$all,'orders'=>$all,'products'=>$v,'docs'=>$v],
            'atendente' => ['clients'=>$all,'devices'=>$all,'orders'=>$all,'products'=>$v,'docs'=>$v,'finance'=>['view','create']],
        ];
        return in_array($action, $map[$this->role][$module] ?? []);
    }
}
