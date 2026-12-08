<?php

namespace App\Controllers;

use App\Entities\User;
use App\Models\UsuarioModel;
use App\Services\AuthService;

class UserController extends BaseController
{
    protected UsuarioModel $usuarioModel;
    protected AuthService $authService;

    /**
     * Mensagens de validação em português.
     */
    protected array $validationMessages = [
        'nome' => [
            'required'   => 'Informe o nome.',
            'min_length' => 'O nome precisa ter pelo menos 3 caracteres.',
            'max_length' => 'O nome pode ter no máximo 100 caracteres.',
        ],
        'email' => [
            'required'    => 'Informe o e-mail.',
            'valid_email' => 'Informe um e-mail válido.',
            'max_length'  => 'O e-mail pode ter no máximo 100 caracteres.',
            'is_unique'   => 'Já existe um usuário com este e-mail.',
        ],
        'senha' => [
            'required'   => 'Informe a senha.',
            'min_length' => 'A senha precisa ter pelo menos 6 caracteres.',
        ],
    ];

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->authService  = new AuthService();
    }

    public function listar()
    {
        return view('usuario_view', [
            'usuarios' => $this->usuarioModel->orderBy('nome')->findAll(),
        ]);
    }

    public function criarUsuario()
    {
        if (! $this->request->is('post')) {
            return view('criar_usuario');
        }

        $rules = [
            'nome'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]|is_unique[usuarios.email]',
            'senha' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules, $this->validationMessages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $usuario = new User([
            'email'      => $this->request->getPost('email'),
            'nome'       => $this->request->getPost('nome'),
            'senha'      => password_hash($this->request->getPost('senha'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $this->usuarioModel->save($usuario)) {
            return redirect()->back()->withInput()->with('error', 'Erro ao criar o usuário. Por favor, tente novamente.');
        }

        // Quem já está logado volta para a lista; quem está se cadastrando vai para o login.
        if (session()->get('usuario_id')) {
            return redirect()->to('/usuarios')->with('success', 'Usuário criado com sucesso!');
        }

        return redirect()->to('/login')->with('success', 'Conta criada com sucesso! Faça login para continuar.');
    }

    public function editarUsuario($id)
    {
        $id      = (int) $id;
        $usuario = $this->usuarioModel->find($id);

        if (! $usuario) {
            return redirect()->to('/usuarios')->with('error', 'Usuário não encontrado.');
        }

        if (! $this->request->is('post')) {
            return view('editar_usuario', ['usuario' => $usuario]);
        }

        // A senha é opcional na edição: só é validada e trocada se for preenchida.
        $rules = [
            'nome'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[usuarios.email,id,{$id}]",
            'senha' => 'permit_empty|min_length[6]',
        ];

        if (! $this->validate($rules, $this->validationMessages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nome'  => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
        ];

        $novaSenha = (string) $this->request->getPost('senha');
        if ($novaSenha !== '') {
            $data['senha'] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }

        try {
            $this->usuarioModel->update($id, $data);
        } catch (\Throwable $e) {
            log_message('error', 'Erro ao atualizar usuário {id}: {message}', ['id' => $id, 'message' => $e->getMessage()]);

            return redirect()->back()->withInput()->with('error', 'Erro ao atualizar o usuário. Por favor, tente novamente.');
        }

        // Mantém o nome exibido no topo atualizado se o usuário editou a si mesmo.
        if ($id === (int) session()->get('usuario_id')) {
            session()->set('usuario_nome', $data['nome']);
        }

        return redirect()->to('/usuarios')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function login()
    {
        if (session()->get('usuario_id')) {
            return redirect()->to('/usuarios');
        }

        if (! $this->request->is('post')) {
            return view('login');
        }

        $email = (string) $this->request->getPost('email');
        $senha = (string) $this->request->getPost('senha');

        $usuario = $this->authService->authenticate($email, $senha);

        if (! $usuario) {
            return redirect()->back()->withInput()->with('error', 'E-mail ou senha inválidos.');
        }

        // Novo ID de sessão a cada login, para evitar fixação de sessão.
        session()->regenerate(true);
        session()->set([
            'usuario_id'   => $usuario->id,
            'usuario_nome' => $usuario->nome,
        ]);

        return redirect()->to('/usuarios');
    }

    public function deletarUsuario($id)
    {
        $id      = (int) $id;
        $usuario = $this->usuarioModel->find($id);

        if (! $usuario) {
            return redirect()->to('/usuarios')->with('error', 'Usuário não encontrado.');
        }

        try {
            $this->usuarioModel->delete($id);
        } catch (\Throwable $e) {
            log_message('error', 'Erro ao deletar usuário {id}: {message}', ['id' => $id, 'message' => $e->getMessage()]);

            return redirect()->to('/usuarios')->with('error', 'Erro ao deletar o usuário. Por favor, tente novamente.');
        }

        // Quem apaga a própria conta é desconectado.
        if ($id === (int) session()->get('usuario_id')) {
            return $this->encerrarSessao('Sua conta foi deletada.');
        }

        return redirect()->to('/usuarios')->with('success', 'Usuário excluído com sucesso.');
    }

    public function logout()
    {
        return $this->encerrarSessao('Você saiu do sistema.');
    }

    private function encerrarSessao(string $mensagem)
    {
        session()->remove(['usuario_id', 'usuario_nome']);
        session()->regenerate(true);

        return redirect()->to('/login')->with('success', $mensagem);
    }
}
