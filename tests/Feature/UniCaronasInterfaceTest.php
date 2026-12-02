<?php

use App\Models\Motorista;
use App\Models\Users;
use Illuminate\Support\Facades\DB;

beforeEach(function (): void {
    $schemaPath = database_path('schema_modelo_logico.sql');
    $schemaSql = (string) file_get_contents($schemaPath);
    $schemaSql = (string) preg_replace('/SET FOREIGN_KEY_CHECKS\s*=\s*[01];/i', '', $schemaSql);
    $schemaSql = str_replace('INT NOT NULL AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $schemaSql);
    $schemaSql = (string) preg_replace('/ALTER TABLE contrato_coletivo[\s\S]*?ON UPDATE CASCADE;/', '', $schemaSql);

    DB::statement('PRAGMA foreign_keys = ON');
    DB::unprepared($schemaSql);

    DB::insert(
        "INSERT INTO instituicao (nome, cnpj, email, ativa, uf, municipio, cep)
         VALUES ('IFES - Campus Serra', '10838653000106', 'contato@serra.ifes.edu.br', TRUE, 'ES', 'Serra', '29173087')"
    );
    DB::insert(
        "INSERT INTO curso (nome_curso, ativo, id_instituicao)
         VALUES ('Sistemas de Informação', TRUE, 1)"
    );

    $motorista = new Motorista;
    $motorista->cadastro([
        'nome' => 'Marcos Alves',
        'idade' => 22,
        'email_institucional' => 'marcos.alves@aluno.ifes.edu.br',
        'senha' => '12345678',
        'telefone' => '(27) 99812-4410',
        'sexo' => 'M',
        'matricula' => '202310492',
        'uf' => 'ES',
        'municipio' => 'Serra',
        'bairro' => 'Laranjeiras',
        'rua' => 'Residencial Alameda, Bloco B',
        'num_residencia' => '204',
        'cep' => '29165010',
        'id_curso' => 1,
        'eh_motorista' => true,
        'num_cnh' => '04512398761',
    ]);
    $motorista->cadastrarVeiculo(1, [
        'fabricante' => 'Honda',
        'modelo' => 'City',
        'cor' => 'Branco',
        'placa' => 'ABC-1D23',
        'ano' => 2021,
    ]);
    $motorista->disponibilizarCarona(1, [
        'vagas_disponiveis' => 2,
        'valor_total_estimado' => 26.00,
        'origem' => 'Residencial Alameda, Laranjeiras',
        'destino' => 'IFES - Campus Serra',
        'data' => '2026-06-12',
        'realizado' => false,
        'total_percorrido' => 11.4,
    ]);

    $passageiro = new Users;
    $idPass = $passageiro->cadastro([
        'nome' => 'João Silva',
        'idade' => 21,
        'email_institucional' => 'joao.silva@aluno.ifes.edu.br',
        'senha' => '12345678',
        'telefone' => '(27) 99999-1234',
        'sexo' => 'M',
        'matricula' => '202412345',
        'uf' => 'ES',
        'municipio' => 'Serra',
        'cep' => '29165010',
        'id_curso' => 1,
    ]);
    $passageiro->criarPedidoCarona($idPass, 1, 6.50);
});

function sessaoUsuarioTeste(): array
{
    return [
        'usuario_logado' => [
            'id_usuario' => 1,
            'nome' => 'Marcos Alves',
            'email_institucional' => 'marcos.alves@aluno.ifes.edu.br',
            'id_passageiro' => 1,
            'id_motorista' => 1,
        ],
    ];
}

test('rotas privadas redirecionam para login quando usuario nao esta autenticado', function () {
    $this->get(route('home'))->assertRedirect(route('login'));
    $this->get(route('viagens'))->assertRedirect(route('login'));
    $this->get(route('chat'))->assertRedirect(route('login'));
    $this->get(route('perfil'))->assertRedirect(route('login'));
    $this->get(route('consultas'))->assertRedirect(route('login'));
});

test('usuario autenticado redireciona de login e cadastro para tela inicial', function () {
    $this->withSession(sessaoUsuarioTeste())
        ->get(route('login'))
        ->assertRedirect(route('home'));

    $this->withSession(sessaoUsuarioTeste())
        ->get(route('cadastro'))
        ->assertRedirect(route('home'));
});

test('tela inicial renderiza dados reais do banco para passageiro e condutor', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('home'));

    $response->assertOk()
        ->assertSee('Olá, Marcos!')
        ->assertSee('Passageiro')
        ->assertSee('Condutor')
        ->assertSee('Qual é sua rotina?')
        ->assertSee('Residencial Alameda, Bloco B')
        ->assertSee('IFES - Campus Serra')
        ->assertSee('Rotas para o semestre')
        ->assertSee('Casa → Campus')
        ->assertSee('João Silva');
});

test('tela inicial aceita parametro de modo condutor diretamente quando autenticado', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('home', ['modo' => 'condutor']));

    $response->assertOk()
        ->assertSee('ROTA FIXA · CONTRATO #1')
        ->assertSee('Solicitações');
});

test('tela minhas viagens renderiza viagem real do banco botao de seguranca e abas de historico', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('viagens'));

    $response->assertOk()
        ->assertSee('Minhas viagens')
        ->assertSee('Agendadas')
        ->assertSee('Realizadas')
        ->assertSee('Canceladas')
        ->assertSee('IFES - Campus Serra')
        ->assertSee('Botão de Segurança')
        ->assertSee('Minha rotina semanal');
});

test('tela de chat renderiza contatos reais vinculados aos contratos do banco', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('chat'));

    $response->assertOk()
        ->assertSee('Chat da carona')
        ->assertSee('João Silva');
});

test('tela meu perfil renderiza dados reais do banco veiculo cadastrado e botao sair', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('perfil'));

    $response->assertOk()
        ->assertSee('Meu perfil')
        ->assertSee('Marcos Alves')
        ->assertSee('Sistemas de Informação')
        ->assertSee('Vínculo institucional ativo')
        ->assertSee('Meus veículos')
        ->assertSee('Honda City')
        ->assertSee('ABC-1D23')
        ->assertSee('1 de 3 veículos cadastrados')
        ->assertSee('Sair da conta');
});

test('tela de login renderiza formulario institucional e modal de redefinicao de senha', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertSee('Bem-vindo de volta')
        ->assertSee('Entrar no UniCaronas')
        ->assertSee('E-MAIL INSTITUCIONAL')
        ->assertSee('SENHA DE ACESSO')
        ->assertSee('Esqueci minha senha')
        ->assertSee('Redefinir senha')
        ->assertSee('Criar conta');
});

test('tela de cadastro institucional exibe instituicoes reais do banco senha e regra rn01', function () {
    $response = $this->get(route('cadastro'));

    $response->assertOk()
        ->assertSee('Criar conta')
        ->assertSee('Exclusividade Acadêmica (RN01)')
        ->assertSee('IFES - Campus Serra')
        ->assertSee('Sistemas de Informação')
        ->assertSee('CONFIRMAR SENHA')
        ->assertSee('Também quero atuar como Condutor')
        ->assertSee('NÚMERO DA CNH (11 DÍGITOS)')
        ->assertSee('Criar conta institucional');
});
