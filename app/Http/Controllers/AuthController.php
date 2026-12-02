<?php

namespace App\Http\Controllers;

use App\Models\Motorista;
use App\Models\Users;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuthController extends Controller
{
    /**
     * Exibe a tela de login institucional.
     */
    public function mostrarLogin(): View
    {
        return view('pages.auth.login');
    }

    /**
     * Autentica o usuário via SQL puro (Users::login) e inicia a sessão.
     */
    public function entrar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'email_institucional' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ], [
            'email_institucional.required' => 'Informe seu e-mail institucional.',
            'email_institucional.email' => 'Informe um e-mail válido.',
            'senha.required' => 'Informe sua senha de acesso.',
        ]);

        $users = new Users;
        $usuario = $users->login($dados['email_institucional'], $dados['senha']);

        if ($usuario === null) {
            return back()
                ->withInput($request->only('email_institucional'))
                ->withErrors([
                    'email_institucional' => 'E-mail institucional ou senha inválidos, ou vínculo inativo.',
                ]);
        }

        $request->session()->regenerate();
        $request->session()->put('usuario_logado', $usuario);

        return redirect()->route('home');
    }

    /**
     * Exibe a tela de cadastro institucional carregando instituições e cursos ativos.
     */
    public function mostrarCadastro(): View
    {
        return view('pages.cadastro', [
            'instituicoes' => $this->buscarInstituicoesECursos(),
        ]);
    }

    /**
     * Cadastra um novo usuário via SQL puro (Users::cadastro) e efetua login automático.
     */
    public function registrar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'idade' => ['required', 'integer', 'min:16', 'max:99'],
            'email_institucional' => ['required', 'email', 'max:100'],
            'senha' => ['required', 'string', 'min:8', 'confirmed'],
            'telefone' => ['required', 'string', 'max:20'],
            'sexo' => ['nullable', 'string', 'max:1'],
            'matricula' => ['required', 'string', 'max:30'],
            'uf' => ['required', 'string', 'size:2'],
            'municipio' => ['required', 'string', 'max:100'],
            'bairro' => ['nullable', 'string', 'max:100'],
            'rua' => ['nullable', 'string', 'max:150'],
            'num_residencia' => ['nullable', 'string', 'max:10'],
            'cep' => ['required', 'string', 'max:9'],
            'id_curso' => ['required', 'integer'],
            'eh_motorista' => ['nullable'],
            'num_cnh' => ['nullable', 'string', 'max:11'],
            'fabricante' => ['nullable', 'string', 'max:50'],
            'modelo' => ['nullable', 'string', 'max:50'],
            'cor' => ['nullable', 'string', 'max:30'],
            'placa' => ['nullable', 'string', 'max:8'],
            'ano' => ['nullable', 'integer', 'min:1995', 'max:2027'],
        ], [
            'senha.confirmed' => 'As senhas informadas não conferem.',
            'senha.min' => 'A senha deve ter pelo menos 8 caracteres.',
        ]);

        $ehMotorista = $request->boolean('eh_motorista');
        if ($ehMotorista && empty($dados['num_cnh'])) {
            return back()
                ->withInput($request->except('senha', 'senha_confirmation'))
                ->withErrors(['num_cnh' => 'Informe o número da CNH para se cadastrar como condutor.']);
        }

        $users = new Users;

        try {
            $idUsuario = $users->cadastro([
                'nome' => $dados['nome'],
                'idade' => (int) $dados['idade'],
                'email_institucional' => $dados['email_institucional'],
                'senha' => $dados['senha'],
                'telefone' => $dados['telefone'],
                'sexo' => $dados['sexo'] ?? null,
                'matricula' => $dados['matricula'],
                'uf' => strtoupper($dados['uf']),
                'municipio' => $dados['municipio'],
                'bairro' => $dados['bairro'] ?? null,
                'rua' => $dados['rua'] ?? null,
                'num_residencia' => $dados['num_residencia'] ?? null,
                'cep' => $dados['cep'],
                'id_curso' => (int) $dados['id_curso'],
                'eh_motorista' => $ehMotorista,
                'num_cnh' => $dados['num_cnh'] ?? null,
            ]);
        } catch (Throwable) {
            return back()
                ->withInput($request->except('senha', 'senha_confirmation'))
                ->withErrors([
                    'email_institucional' => 'Não foi possível concluir o cadastro. Verifique se o e-mail, matrícula ou CNH já existem.',
                ]);
        }

        if ($idUsuario === 0) {
            return back()
                ->withInput($request->except('senha', 'senha_confirmation'))
                ->withErrors(['id_curso' => 'Curso ou instituição inativa/inexistente (RN01).']);
        }

        $usuario = $users->login($dados['email_institucional'], $dados['senha']);

        if ($ehMotorista && ! empty($usuario['id_motorista']) && ! empty($dados['modelo']) && ! empty($dados['placa'])) {
            $motorista = new Motorista;
            $motorista->cadastrarVeiculo((int) $usuario['id_motorista'], [
                'fabricante' => $dados['fabricante'] ?: 'Não informado',
                'modelo' => $dados['modelo'],
                'cor' => $dados['cor'] ?: 'Não informada',
                'placa' => strtoupper($dados['placa']),
                'ano' => (int) ($dados['ano'] ?? date('Y')),
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('usuario_logado', $usuario);

        return redirect()->route('home');
    }

    /**
     * Encerra a sessão do usuário e redireciona para o login.
     */
    public function sair(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Você saiu da sua conta com segurança.');
    }

    /**
     * Busca instituições e cursos ativos via SQL (com fallback caso o banco ainda esteja vazio).
     *
     * @return list<array<string, mixed>>
     */
    private function buscarInstituicoesECursos(): array
    {
        try {
            $instituicoesDb = DB::select(
                'SELECT id_instituicao, nome, email, municipio, uf
                 FROM instituicao
                 WHERE ativa = TRUE
                 ORDER BY id_instituicao ASC'
            );

            $cursosDb = DB::select(
                'SELECT id_curso, nome_curso, id_instituicao
                 FROM curso
                 WHERE ativo = TRUE
                 ORDER BY id_curso ASC'
            );

            if (count($instituicoesDb) > 0) {
                $lista = [];

                foreach ($instituicoesDb as $inst) {
                    $cursosDaInst = [];
                    foreach ($cursosDb as $curso) {
                        if ((int) $curso->id_instituicao === (int) $inst->id_instituicao) {
                            $cursosDaInst[] = [
                                'id_curso' => (int) $curso->id_curso,
                                'nome_curso' => $curso->nome_curso,
                            ];
                        }
                    }

                    $partesEmail = explode('@', (string) $inst->email);
                    $dominio = isset($partesEmail[1]) ? '@'.$partesEmail[1] : '@instituicao.edu.br';

                    $lista[] = [
                        'id_instituicao' => (int) $inst->id_instituicao,
                        'nome' => $inst->nome,
                        'dominio' => $dominio,
                        'cursos' => $cursosDaInst,
                    ];
                }

                return $lista;
            }
        } catch (Throwable) {
            // Fallback para ambientes de teste sem tabelas criadas
        }

        return [
            [
                'id_instituicao' => 1,
                'nome' => 'IFES - Campus Serra',
                'dominio' => '@aluno.ifes.edu.br',
                'cursos' => [
                    ['id_curso' => 1, 'nome_curso' => 'Sistemas de Informação'],
                    ['id_curso' => 2, 'nome_curso' => 'Engenharia Mecânica'],
                    ['id_curso' => 3, 'nome_curso' => 'Engenharia de Controle e Automação'],
                ],
            ],
            [
                'id_instituicao' => 2,
                'nome' => 'UFES - Campus Goiabeiras',
                'dominio' => '@edu.ufes.br',
                'cursos' => [
                    ['id_curso' => 4, 'nome_curso' => 'Engenharia Civil'],
                    ['id_curso' => 5, 'nome_curso' => 'Ciência da Computação'],
                    ['id_curso' => 6, 'nome_curso' => 'Arquitetura e Urbanismo'],
                ],
            ],
            [
                'id_instituicao' => 3,
                'nome' => 'UVV - Universidade Vila Velha',
                'dominio' => '@aluno.uvv.br',
                'cursos' => [
                    ['id_curso' => 7, 'nome_curso' => 'Direito'],
                    ['id_curso' => 8, 'nome_curso' => 'Medicina Veterinária'],
                    ['id_curso' => 9, 'nome_curso' => 'Administração'],
                ],
            ],
            [
                'id_instituicao' => 4,
                'nome' => 'IFES - Campus Vitória',
                'dominio' => '@aluno.ifes.edu.br',
                'cursos' => [
                    ['id_curso' => 10, 'nome_curso' => 'Engenharia Elétrica'],
                    ['id_curso' => 11, 'nome_curso' => 'Engenharia Sanitária e Ambiental'],
                    ['id_curso' => 12, 'nome_curso' => 'Matemática'],
                ],
            ],
            [
                'id_instituicao' => 5,
                'nome' => 'UCL - Faculdade do Centro Leste',
                'dominio' => '@aluno.ucl.br',
                'cursos' => [
                    ['id_curso' => 13, 'nome_curso' => 'Engenharia de Produção'],
                    ['id_curso' => 14, 'nome_curso' => 'Sistemas de Informação'],
                    ['id_curso' => 15, 'nome_curso' => 'Análise e Desenvolvimento de Sistemas'],
                ],
            ],
        ];
    }
}
