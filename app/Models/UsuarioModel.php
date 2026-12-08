<?php

namespace App\Models;

use App\Entities\User;
use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $primaryKey    = 'id';
    protected $returnType    = User::class;
    protected $allowedFields = ['nome', 'email', 'senha', 'created_at'];

    public function getUser(string $email): ?User
    {
        return $this->where('email', $email)->first();
    }
}
