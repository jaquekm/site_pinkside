<?php

use App\Models\UsuarioModel;
use CodeIgniter\Security\Exceptions\SecurityException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Testes de ponta a ponta do cadastro, login e gestão de usuários.
 *
 * @internal
 */
final class UsuariosTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';

    private int $idAna;

    protected function setUp(): void
    {
        parent::setUp();

        // Nos testes que enviam formulários, o token CSRF é dispensado;
        // a proteção em si é verificada em testPostSemTokenCsrfEhRecusado().
        $this->desligarCsrf();

        $model       = new UsuarioModel();
        $this->idAna = (int) $model->insert([
            'nome'       => 'Ana Souza',
            'email'      => 'ana@example.com',
            'senha'      => password_hash('senha123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function desligarCsrf(): void
    {
        $filters                    = config('Filters');
        $filters->globals['before'] = array_values(array_diff($filters->globals['before'], ['csrf']));
    }

    private function logado(): array
    {
        return ['usuario_id' => $this->idAna, 'usuario_nome' => 'Ana Souza'];
    }

    // 1. Login

    public function testLoginComSenhaCorretaAbreSessao(): void
    {
        $result = $this->post('login', ['email' => 'ana@example.com', 'senha' => 'senha123']);

        $result->assertRedirectTo('/usuarios');
        $result->assertSessionHas('usuario_id', $this->idAna);
    }

    public function testLoginComSenhaErradaEhRecusado(): void
    {
        $result = $this->post('login', ['email' => 'ana@example.com', 'senha' => 'errada']);

        $result->assertSessionMissing('usuario_id');
        $result->assertSessionHas('error', 'E-mail ou senha inválidos.');
    }

    public function testTelaDeLoginTemFormularioDeVerdade(): void
    {
        $result = $this->get('login');

        $result->assertOK();
        $result->assertSee('<form action="' . base_url('login') . '"');
        $result->assertSee('<button type="submit" class="btn btn-primary w-100 mt-2">Entrar</button>');
        $result->assertDontSee('href="' . base_url('usuarios') . '" class="btn btn-primary">Login');
    }

    public function testLogoutEncerraSessao(): void
    {
        $result = $this->withSession($this->logado())->post('logout');

        $result->assertRedirectTo('/login');
        $result->assertSessionMissing('usuario_id');
    }

    // 2. Rotas protegidas

    public function testListaExigeLogin(): void
    {
        $this->get('usuarios')->assertRedirectTo('/login');
    }

    public function testEdicaoEExclusaoExigemLogin(): void
    {
        $this->get('editar_usuario/' . $this->idAna)->assertRedirectTo('/login');
        $this->post('usuario/deletar/' . $this->idAna)->assertRedirectTo('/login');

        $this->seeInDatabase('usuarios', ['id' => $this->idAna]);
    }

    public function testListaAbreParaQuemEstaLogado(): void
    {
        $result = $this->withSession($this->logado())->get('usuarios');

        $result->assertOK();
        $result->assertSee('ana@example.com');
    }

    // 3. Edição

    public function testEdicaoGuardaNovaSenhaCriptografada(): void
    {
        $this->withSession($this->logado())->post('editar_usuario/' . $this->idAna, [
            'nome'  => 'Ana Souza',
            'email' => 'ana@example.com',
            'senha' => 'novaSenha1',
        ])->assertRedirectTo('/usuarios');

        $usuario = (new UsuarioModel())->find($this->idAna);
        $this->assertNotSame('novaSenha1', $usuario->senha);
        $this->assertTrue(password_verify('novaSenha1', $usuario->senha));

        // E o login continua funcionando com a nova senha.
        $this->post('login', ['email' => 'ana@example.com', 'senha' => 'novaSenha1'])
            ->assertSessionHas('usuario_id', $this->idAna);
    }

    public function testEdicaoSemSenhaMantemASenhaAtual(): void
    {
        $this->withSession($this->logado())->post('editar_usuario/' . $this->idAna, [
            'nome'  => 'Ana Maria Souza',
            'email' => 'ana@example.com',
            'senha' => '',
        ])->assertRedirectTo('/usuarios');

        $usuario = (new UsuarioModel())->find($this->idAna);
        $this->assertSame('Ana Maria Souza', $usuario->nome);
        $this->assertTrue(password_verify('senha123', $usuario->senha));
    }

    // 4. Validação do cadastro

    public function testCadastroCriaUsuarioComSenhaCriptografada(): void
    {
        $this->post('registrar', [
            'nome'  => 'Bruno Lima',
            'email' => 'bruno@example.com',
            'senha' => 'segredo1',
        ])->assertRedirectTo('/login');

        $usuario = (new UsuarioModel())->getUser('bruno@example.com');
        $this->assertNotNull($usuario);
        $this->assertTrue(password_verify('segredo1', $usuario->senha));
    }

    public function testCadastroFeitoPorQuemEstaLogadoVoltaParaALista(): void
    {
        $this->withSession($this->logado())->post('registrar', [
            'nome'  => 'Bruno Lima',
            'email' => 'bruno@example.com',
            'senha' => 'segredo1',
        ])->assertRedirectTo('/usuarios');

        $this->seeInDatabase('usuarios', ['email' => 'bruno@example.com']);
    }

    public function testCadastroRecusaEmailRepetido(): void
    {
        $result = $this->post('registrar', [
            'nome'  => 'Outra Ana',
            'email' => 'ana@example.com',
            'senha' => 'segredo1',
        ]);

        $result->assertSessionHas('errors');
        $this->assertSame(1, (new UsuarioModel())->where('email', 'ana@example.com')->countAllResults());
    }

    public function testCadastroRecusaDadosInvalidos(): void
    {
        $result = $this->post('registrar', ['nome' => '', 'email' => 'nao-e-email', 'senha' => '123']);

        $result->assertSessionHas('errors');
        $this->assertSame(1, (new UsuarioModel())->countAllResults());
    }

    public function testBancoNaoAceitaEmailRepetido(): void
    {
        $this->expectException(\Throwable::class);

        (new UsuarioModel())->insert([
            'nome'       => 'Duplicada',
            'email'      => 'ana@example.com',
            'senha'      => 'x',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // 5. XSS

    public function testNomeComHtmlEhEscapadoNaLista(): void
    {
        (new UsuarioModel())->insert([
            'nome'       => '<script>alert(1)</script>',
            'email'      => 'xss@example.com',
            'senha'      => 'x',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $result = $this->withSession($this->logado())->get('usuarios');

        $result->assertDontSee('<script>alert(1)</script>');
        $result->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;');
    }

    public function testNomeComAspasEhEscapadoNaConfirmacaoDeExclusao(): void
    {
        (new UsuarioModel())->insert([
            'nome'       => 'Zé "x" onclick=alert(1)',
            'email'      => 'aspas@example.com',
            'senha'      => 'x',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $result = $this->withSession($this->logado())->get('usuarios');

        $this->assertStringContainsString(
            'data-confirmar="Excluir Zé &quot;x&quot; onclick=alert(1)? Essa ação não pode ser desfeita."',
            $result->response()->getBody()
        );
        $this->assertStringNotContainsString('"x" onclick', $result->response()->getBody());
    }

    // Visual

    public function testListaMostraQuemEstaLogadoEOMenu(): void
    {
        $result = $this->withSession($this->logado())->get('usuarios');

        $result->assertSee('1 pessoa cadastrada');
        $result->assertSee('>você</span>');
        $result->assertSee('<html lang="pt-BR">');
        $this->assertStringContainsString('<title>Usuários · PinkSide</title>', $result->response()->getBody());
        $result->assertSee('Sair</button>');
    }

    public function testPaginasPublicasNaoMostramMenuDeUsuarioLogado(): void
    {
        $result = $this->get('login');

        $result->assertSee('Criar conta');
        $result->assertDontSee('Sair</button>');
        $result->assertDontSee('Novo usuário');
    }

    // 6. CSRF e exclusão só por POST

    public function testExclusaoPorGetNaoExiste(): void
    {
        $this->expectException(\CodeIgniter\Exceptions\PageNotFoundException::class);

        $this->withSession($this->logado())->get('usuario/deletar/' . $this->idAna);
    }

    public function testExclusaoPorPostFunciona(): void
    {
        $outro = (int) (new UsuarioModel())->insert([
            'nome'       => 'Carlos Dias',
            'email'      => 'carlos@example.com',
            'senha'      => 'x',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->withSession($this->logado())->post('usuario/deletar/' . $outro)
            ->assertRedirectTo('/usuarios');

        $this->dontSeeInDatabase('usuarios', ['id' => $outro]);
    }

    public function testPostSemTokenCsrfEhRecusado(): void
    {
        $filters                    = config('Filters');
        $filters->globals['before'] = ['csrf'];

        $this->expectException(SecurityException::class);

        $this->withSession($this->logado())->post('usuario/deletar/' . $this->idAna);
    }

    public function testFormulariosLevamTokenCsrf(): void
    {
        $filters                    = config('Filters');
        $filters->globals['before'] = ['csrf'];

        $this->get('login')->assertSee('name="' . csrf_token() . '"');
    }
}
