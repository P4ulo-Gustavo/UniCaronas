<?php

use App\Models\Auth;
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
});

test('users implementa interface auth e realiza cadastro login leitura de dados e exclusao em sql', function () {
    $users = new Users;
    expect($users)->toBeInstanceOf(Auth::class);

    $idUsuario = $users->cadastro([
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
        'rua' => 'Residencial Alameda',
        'num_residencia' => '204',
        'cep' => '29165-010',
        'id_curso' => 1,
    ]);

    expect($idUsuario)->toBe(1);

    $autenticado = $users->login('marcos.alves@aluno.ifes.edu.br', '12345678');
    expect($autenticado)->not->toBeNull()
        ->and((int) $autenticado['id_usuario'])->toBe(1)
        ->and($autenticado['nome'])->toBe('Marcos Alves')
        ->and($autenticado)->not->toHaveKey('senha')
        ->and((int) $autenticado['id_passageiro'])->toBe(1);

    expect($users->login('marcos.alves@aluno.ifes.edu.br', 'senha-errada'))->toBeNull();

    $dados = $users->lerPropriosDados($idUsuario);
    expect($dados)->not->toBeNull()
        ->and($dados['instituicao'])->toBe('IFES - Campus Serra')
        ->and($dados['nome_curso'])->toBe('Sistemas de Informação');

    $excluidos = $users->excluirConta($idUsuario);
    expect($excluidos)->toBe(1)
        ->and($users->lerPropriosDados($idUsuario))->toBeNull();
});

test('motorista e users executam todas as consultas de relatorio e operacoes em sql puro', function () {
    $motorista = new Motorista;
    expect($motorista)->toBeInstanceOf(Users::class);

    $idUsuarioMotorista = $motorista->cadastro([
        'nome' => 'Carlos Mendes',
        'idade' => 24,
        'email_institucional' => 'carlos.mendes@aluno.ifes.edu.br',
        'senha' => '12345678',
        'telefone' => '(27) 99911-2233',
        'sexo' => 'M',
        'matricula' => '202110987',
        'uf' => 'ES',
        'municipio' => 'Serra',
        'cep' => '29165010',
        'id_curso' => 1,
        'eh_motorista' => true,
        'num_cnh' => '04512398760',
    ]);

    $sessaoMotorista = $motorista->login('carlos.mendes@aluno.ifes.edu.br', '12345678');
    $idMotorista = (int) $sessaoMotorista['id_motorista'];
    expect($idMotorista)->toBe(1);

    $idCarro = $motorista->cadastrarVeiculo($idMotorista, [
        'fabricante' => 'Honda',
        'modelo' => 'Honda City',
        'cor' => 'Branco',
        'placa' => 'ABC-1D23',
        'ano' => 2021,
    ]);

    expect($motorista->lerVeiculos($idMotorista))->toHaveCount(1);

    $oferta = $motorista->disponibilizarCarona($idMotorista, [
        'vagas_disponiveis' => 3,
        'valor_total_estimado' => 26.00,
        'origem' => 'Residencial Alameda',
        'destino' => 'IFES - Campus Serra',
        'data' => '2026-06-12',
        'realizado' => true,
        'total_percorrido' => 11.4,
    ]);

    $passageiro = new Users;
    $idUserPass1 = $passageiro->cadastro([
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

    $passageiro->cadastro([
        'nome' => 'Ana Souza',
        'idade' => 20,
        'email_institucional' => 'ana.souza@aluno.ifes.edu.br',
        'senha' => '12345678',
        'telefone' => '(27) 98888-4321',
        'sexo' => 'F',
        'matricula' => '202312678',
        'uf' => 'ES',
        'municipio' => 'Serra',
        'cep' => '29165010',
        'id_curso' => 1,
    ]);

    $idPedido = $passageiro->criarPedidoCarona($idUserPass1, $oferta['id_contrato'], 6.50);
    expect($idPedido)->toBe(1);

    expect($passageiro->lerCaronasBuscadas('Alameda'))->toHaveCount(1)
        ->and($passageiro->historicoViagensPassageiro($idUserPass1))->toHaveCount(1)
        ->and($passageiro->totalUsuariosPorInstituicao())->toHaveCount(1)
        ->and((int) $passageiro->totalUsuariosPorInstituicao()[0]['total_usuarios'])->toBe(3)
        ->and($passageiro->totalContratosPorStatus())->toHaveCount(1)
        ->and($passageiro->passageirosSemContrato())->toHaveCount(2)
        ->and($motorista->lerCaronasDadas($idMotorista))->toHaveCount(1)
        ->and($motorista->resumoKmPorMotorista())->toHaveCount(1)
        ->and($motorista->quantidadeVeiculosPorMotorista())->toHaveCount(1);

    $this->withSession([
        'usuario_logado' => [
            'id_usuario' => $idUsuarioMotorista,
            'nome' => 'Carlos Mendes',
            'email_institucional' => 'carlos.mendes@aluno.ifes.edu.br',
            'id_passageiro' => 1,
            'id_motorista' => $idMotorista,
        ],
    ])->get(route('consultas'))
        ->assertOk()
        ->assertSee('Consultas do Sistema')
        ->assertSee('Caronas dadas pelo motorista')
        ->assertSee('Passageiros cadastrados sem contrato individual');

    expect($motorista->excluirVeiculo($idMotorista, $idCarro))->toBe(1)
        ->and($motorista->lerVeiculos($idMotorista))->toHaveCount(0);
});

test('fluxo completo de cadastro login acesso protegido e logout funciona via sql', function () {
    $this->get(route('home'))->assertRedirect(route('login'));

    $this->post(route('cadastro.salvar'), [
        'nome' => 'Ana Souza',
        'idade' => 20,
        'email_institucional' => 'ana.souza@aluno.ifes.edu.br',
        'senha' => '12345678',
        'senha_confirmation' => '12345678',
        'telefone' => '(27) 98888-4321',
        'sexo' => 'F',
        'matricula' => '202312678',
        'uf' => 'ES',
        'municipio' => 'Serra',
        'bairro' => 'Laranjeiras',
        'rua' => 'Rua das Acácias',
        'num_residencia' => '45',
        'cep' => '29165010',
        'id_curso' => 1,
    ])->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Olá, Ana!');

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->get(route('home'))
        ->assertRedirect(route('login'));

    $this->post(route('login.autenticar'), [
        'email_institucional' => 'ana.souza@aluno.ifes.edu.br',
        'senha' => 'senha-incorreta',
    ])->assertSessionHasErrors('email_institucional');

    $this->post(route('login.autenticar'), [
        'email_institucional' => 'ana.souza@aluno.ifes.edu.br',
        'senha' => '12345678',
    ])->assertRedirect(route('home'));

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Olá, Ana!');
});
