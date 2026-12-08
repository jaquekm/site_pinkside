<?php

namespace App\Services;

use App\Entities\User;
use App\Models\UsuarioModel;

class AuthService
{
    protected UsuarioModel $userModel;

    public function __construct(?UsuarioModel $userModel = null)
    {
        $this->userModel = $userModel ?? new UsuarioModel();
    }

    /**
     * Confere e-mail e senha. Devolve o usuário quando estão corretos, ou null.
     */
    public function authenticate(string $email, string $senha): ?User
    {
        $user = $this->userModel->getUser($email);

        if ($user && password_verify($senha, (string) $user->senha)) {
            return $user;
        }

        return null;
    }
}
