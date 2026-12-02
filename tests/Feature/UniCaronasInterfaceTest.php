<?php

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

test('tela inicial renderiza visao de passageiro condutor filtros e criar rota fixa apos login', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('home'));

    $response->assertOk()
        ->assertSee('Olá, Marcos!')
        ->assertSee('Passageiro')
        ->assertSee('Condutor')
        ->assertSee('Qual é sua rotina?')
        ->assertSee('Residencial Alameda, Bloco B')
        ->assertSee('Campus Central · UniCentro')
        ->assertSee('Rotas para o semestre')
        ->assertSee('Carlos Mendes')
        ->assertSee('R$ 6,50')
        ->assertSee('Mostrar 12 caronas')
        ->assertSee('Casa → Campus')
        ->assertSee('Gerenciar rota do semestre')
        ->assertSee('João Silva')
        ->assertSee('Publicar para o semestre');
});

test('tela inicial aceita parametro de modo condutor diretamente quando autenticado', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('home', ['modo' => 'condutor']));

    $response->assertOk()
        ->assertSee('ROTA FIXA · SEMESTRE 2025.1')
        ->assertSee('Solicitações');
});

test('tela minhas viagens renderiza viagem em andamento botao de seguranca e abas de historico', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('viagens'));

    $response->assertOk()
        ->assertSee('Minhas viagens')
        ->assertSee('Agendadas')
        ->assertSee('Realizadas')
        ->assertSee('Canceladas')
        ->assertSee('EM ANDAMENTO')
        ->assertSee('Chegada em 18 min')
        ->assertSee('Honda City · Branco · ABC-1D23')
        ->assertSee('Botão de Segurança')
        ->assertSee('Minha rotina semanal');
});

test('tela de chat interno renderiza conversas individuais e em grupo da rota', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('chat'));

    $response->assertOk()
        ->assertSee('Chat da carona')
        ->assertSee('Carlos Mendes')
        ->assertSee('Estou saindo agora, chego em 10 minutos')
        ->assertSee('Casa-Campus 07:30');
});

test('tela meu perfil renderiza estatisticas meus veiculos cadastrar veiculo e botao sair', function () {
    $response = $this->withSession(sessaoUsuarioTeste())
        ->get(route('perfil'));

    $response->assertOk()
        ->assertSee('Meu perfil')
        ->assertSee('Marcos Alves')
        ->assertSee('Vínculo institucional ativo')
        ->assertSee('Meus veículos')
        ->assertSee('1 de 3 veículos cadastrados')
        ->assertSee('Pronto para oferecer caronas')
        ->assertSee('Cadastrar veículo')
        ->assertSee('Chevrolet Onix')
        ->assertSee('Adicionar CRLV')
        ->assertSee('Enviar para validação')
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

test('tela de cadastro institucional exibe campos do modelo relacional senha e regra rn01', function () {
    $response = $this->get(route('cadastro'));

    $response->assertOk()
        ->assertSee('Criar conta')
        ->assertSee('Exclusividade Acadêmica (RN01)')
        ->assertSee('IFES - Campus Serra')
        ->assertSee('UCL - Faculdade do Centro Leste')
        ->assertSee('CONFIRMAR SENHA')
        ->assertSee('Também quero atuar como Condutor')
        ->assertSee('NÚMERO DA CNH (11 DÍGITOS)')
        ->assertSee('Criar conta institucional');
});
