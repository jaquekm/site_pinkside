<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Um registro da tabela "usuarios".
 *
 * @property int|null    $id
 * @property string|null $nome
 * @property string|null $email
 * @property string|null $senha  Hash gerado por password_hash()
 */
class User extends Entity
{
    protected $attributes = [
        'id'         => null,
        'nome'       => null,
        'email'      => null,
        'senha'      => null,
        'created_at' => null,
        'updated_at' => null,
    ];
    protected $dates = ['created_at', 'updated_at'];
    protected $casts = [
        'id' => '?integer',
    ];
}
