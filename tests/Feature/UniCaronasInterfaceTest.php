<?php

test('tela inicial renderiza visao de passageiro condutor filtros e criar rota fixa conforme documento', function () {
    $response = $this->get(route('home'));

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

test('tela inicial aceita parametro de modo condutor diretamente', function () {
    $response = $this->get(route('home', ['modo' => 'condutor']));

    $response->assertOk()
        ->assertSee('ROTA FIXA · SEMESTRE 2025.1')
        ->assertSee('Solicitações');
});

test('tela minhas viagens renderiza viagem em andamento botao de seguranca e abas de historico', function () {
    $response = $this->get(route('viagens'));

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
    $response = $this->get(route('chat'));

    $response->assertOk()
        ->assertSee('Chat da carona')
        ->assertSee('Carlos Mendes')
        ->assertSee('Estou saindo agora, chego em 10 minutos')
        ->assertSee('Casa-Campus 07:30');
});

test('tela meu perfil renderiza estatisticas meus veiculos e cadastrar veiculo', function () {
    $response = $this->get(route('perfil'));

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
        ->assertSee('Enviar para validação');
});

test('tela de cadastro institucional exibe campos do modelo relacional e regra rn01', function () {
    $response = $this->get(route('cadastro'));

    $response->assertOk()
        ->assertSee('Cadastro Institucional')
        ->assertSee('Exclusividade Acadêmica (RN01)')
        ->assertSee('IFES - Campus Serra')
        ->assertSee('marcos.alves@aluno.ifes.edu.br');
});
