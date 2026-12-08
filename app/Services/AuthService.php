<?php

namespace App\Services;

use App\Entities\User;
use App\Models\UsuarioModel;

class AuthService{

    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UsuarioModel();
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

    public function criarUsuario($email, $senha = null, $dados = [])
    {
        $user = new User();
        
        if (!empty($dados)) {
            
            $user->fill($dados);
        } else {
            // Use o email e senha fornecidos como argumentos.
            $user->email = $email;
            $user->senha = $senha;
        }
    
        if ($this->userModel->save($user)) {
            session()->setFlashdata('success', 'Login criado com sucesso');
            return redirect()->to('/livros');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }
    }
    
}
