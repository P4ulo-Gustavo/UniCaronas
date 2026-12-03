# UniCaronas — Sistema de Caronas Universitário

Aplicação web desenvolvida como Trabalho Prático da disciplina de **Banco de Dados** (**IFES — Campus Serra**) para conectar estudantes universitários (motoristas e passageiros) que compartilham trajetos entre suas residências e instituições de ensino.

Todo o acesso ao banco de dados é implementado em **SQL puro** (`DB::select`, `DB::insert`, `DB::update`, `DB::delete` e `DB::transaction`) sobre um esquema relacional normalizado em **MySQL 8+**, com integridade referencial `ON DELETE RESTRICT` e `ON UPDATE CASCADE`.

**Equipe:** Tárcio Fernandes, Paulo Gustavo, Gustavo da Paz, André Ulhoa, Rafael Pratti e Daniel Pratti.

---

## Tecnologias Utilizadas

| Camada | Tecnologia |
| --- | --- |
| Back-end | PHP `^8.3` + Laravel `^13.17` |
| Gerenciador PHP | Composer |
| Banco de Dados | MySQL 8+ (SQL puro via PDO) |
| Front-end | Blade + Tailwind CSS v4 + Vite 8 |
| Gerenciador JS | Node.js + npm |

---

## Pré-requisitos

Antes de rodar o projeto localmente, garanta que sua máquina tenha instalados:

1. **PHP 8.3 ou superior** com as extensões:
   - `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `bcmath`, `curl`
2. **Composer** (versão 2+)
3. **MySQL 8.0+** rodando localmente (serviço ativo na porta `3306`)
4. **Node.js 20+** e **npm** (necessários para compilar o Tailwind CSS v4 com Vite 8)
5. **Git** (opcional, para clonar o repositório)

### Verificar se tudo está instalado

Execute no terminal:

```bash
php -v
php -m | grep -i pdo_mysql
composer -V
node -v
npm -v
mysql --version
```

> **Dica de instalação rápida (PHP + Composer + Laravel):**
> - **Linux:** `/bin/bash -c "$(curl -fsSL https://php.new/install/linux)"` (ou instale via gerenciador da distro, ex.: `sudo apt install php php-cli php-mysql php-xml php-mbstring php-curl php-zip composer`)
> - **macOS:** `/bin/bash -c "$(curl -fsSL https://php.new/install/mac)"`
> - **Windows:** [Laravel Herd](https://herd.laravel.com/windows) ou Laragon / XAMPP com PHP 8.3+

---

## Como Rodar o Projeto Localmente

### 1. Clonar o repositório

```bash
git clone https://github.com/P4ulo-Gustavo/UniCaronas.git
cd UniCaronas
```

### 2. Instalar as dependências do Laravel e do front-end

```bash
composer install
npm install
```

### 3. Criar e configurar o arquivo `.env`

Crie um arquivo chamado `.env` na raiz do projeto com o conteúdo abaixo, ajustando `DB_USERNAME` e `DB_PASSWORD` para as credenciais do seu MySQL local:

```env
APP_NAME=UniCaronas
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=pt_BR
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=pt_BR

APP_MAINTENANCE_DRIVER=file

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=unicaronas
DB_USERNAME=unicaronas
DB_PASSWORD=sua_senha_aqui

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync

CACHE_STORE=file
```

> **Importante:** mantenha `SESSION_DRIVER=file` e `CACHE_STORE=file`. Como o banco `unicaronas` contém apenas as 9 tabelas do modelo relacional do trabalho (sem tabelas internas de sessão/cache do Laravel), o driver `file` evita erros ao iniciar a sessão.

Em seguida, gere a chave criptográfica da aplicação:

```bash
php artisan key:generate
```

### 4. Criar o banco de dados e importar os scripts SQL

> **Atenção:** este projeto **não usa `php artisan migrate`** para criar as tabelas de domínio. A estrutura e a carga inicial ficam nos scripts SQL puros em `database/`.

#### 4.1. Criar o banco e o usuário no MySQL

Acesse o MySQL como administrador (`sudo mysql` no Linux ou `mysql -u root -p`) e execute:

```sql
CREATE DATABASE IF NOT EXISTS unicaronas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'unicaronas'@'localhost' IDENTIFIED BY 'sua_senha_aqui';
CREATE USER IF NOT EXISTS 'unicaronas'@'127.0.0.1' IDENTIFIED BY 'sua_senha_aqui';

GRANT ALL PRIVILEGES ON unicaronas.* TO 'unicaronas'@'localhost';
GRANT ALL PRIVILEGES ON unicaronas.* TO 'unicaronas'@'127.0.0.1';
FLUSH PRIVILEGES;
```

*(Se preferir usar o usuário `root` localmente, basta criar o banco `unicaronas` e informar `DB_USERNAME=root` e sua senha no `.env`.)*

#### 4.2. Executar o esquema (DDL) e a carga inicial (DML)

No terminal, na raiz do projeto, importe os arquivos **nesta ordem**:

```bash
mysql -h 127.0.0.1 -u unicaronas -p unicaronas < database/schema_modelo_logico.sql
mysql -h 127.0.0.1 -u unicaronas -p unicaronas < database/carga_dados_unicaronas.sql
```

Isso criará as **9 tabelas** do modelo lógico (`instituicao`, `curso`, `usuario`, `motorista`, `passageiro`, `veiculo`, `contrato_coletivo`, `contrato_individual`, `carona`) e populará o banco com **228 registros** distribuídos em 5 instituições de ensino do Espírito Santo.

<details>
<summary><strong>Precisa zerar e recriar o banco?</strong> (clique para expandir)</summary>

```bash
mysql -h 127.0.0.1 -u unicaronas -p unicaronas -e "
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS carona, contrato_individual, contrato_coletivo, veiculo, passageiro, motorista, usuario, curso, instituicao;
SET FOREIGN_KEY_CHECKS = 1;
"
mysql -h 127.0.0.1 -u unicaronas -p unicaronas < database/schema_modelo_logico.sql
mysql -h 127.0.0.1 -u unicaronas -p unicaronas < database/carga_dados_unicaronas.sql
```

</details>

### 5. Compilar os assets do front-end

Para compilar o CSS (Tailwind v4) e o JavaScript (Vite) uma única vez:

```bash
npm run build
```

### 6. Subir o servidor local

**Opção A — Execução padrão (após `npm run build`):**

```bash
php artisan serve
```

**Opção B — Modo desenvolvimento com recarregamento automático (Laravel + Vite):**

```bash
composer run dev
```

*(Alternativamente, rode `php artisan serve` em um terminal e `npm run dev` em outro.)*

Abra o navegador em: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## Contas de Teste (Carga Inicial)

Todos os 50 usuários carregados por `database/carga_dados_unicaronas.sql` usam a mesma senha padrão de teste:

- **Senha padrão:** `12345678`

Alguns exemplos prontos para login:

| E-mail Institucional | Perfil | Instituição |
| --- | --- | --- |
| `marcos.alves@aluno.ifes.edu.br` | Motorista + Passageiro | IFES - Campus Serra |
| `ana.souza@aluno.ifes.edu.br` | Motorista + Passageiro | IFES - Campus Serra |
| `beatriz.oliveira@aluno.ifes.edu.br` | Passageiro | IFES - Campus Serra |
| `carlos.mendes@edu.ufes.br` | Motorista + Passageiro | UFES - Campus Goiabeiras |
| `pedro.henrique@aluno.uvv.br` | Motorista + Passageiro | UVV - Universidade Vila Velha |

Você também pode criar novas contas diretamente pela tela **`/cadastro`**, escolhendo um curso ativo e informando (opcionalmente) uma CNH para já se cadastrar como motorista.

---

## Funcionalidades e Rotas Principais

| Rota | Método(s) | Descrição |
| --- | --- | --- |
| `/login` | `GET`, `POST` | Autenticação institucional (valida usuário, curso e instituição ativos) |
| `/cadastro` | `GET`, `POST` | Cadastro de novo usuário (passageiro e, opcionalmente, motorista com CNH) |
| `/` | `GET` | Busca de caronas disponíveis com filtros por origem, destino e gênero do motorista |
| `/caronas` | `POST` | Criação de novo contrato coletivo de carona (somente motoristas) |
| `/caronas/{idContrato}` | `PUT`, `DELETE` | Edição e exclusão de contrato coletivo do motorista |
| `/viagens` | `GET` | Histórico de viagens como passageiro e caronas/rotas ofertadas como motorista |
| `/perfil` | `GET`, `PUT`, `DELETE` | Visualização, edição e exclusão da conta do usuário (e ativação como motorista via CNH) |
| `/veiculos` | `POST` | Cadastro de veículo vinculado ao motorista |
| `/veiculos/{idCarro}` | `DELETE` | Exclusão de veículo do motorista |
| `/logout` | `POST` | Encerramento da sessão |

---

## Estrutura do Projeto e Documentação SQL

```text
UniCaronas/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php          # Fluxo de login, cadastro e logout
│   │   └── UniCaronasController.php    # Telas principais e CRUDs da aplicação
│   └── Models/
│       ├── Users.php                   # Consultas e comandos SQL puros de usuário/passageiro
│       └── Motorista.php               # Consultas e comandos SQL puros de motorista/veículo/rota
├── database/
│   ├── schema_modelo_logico.sql        # DDL completo das 9 tabelas (ON DELETE RESTRICT)
│   └── carga_dados_unicaronas.sql      # Carga inicial com 228 registros
├── doc/
│   └── Scripts_SQL_UniCaronas.pdf      # PDF consolidado com todos os scripts SQL do sistema
├── resources/
│   ├── css/app.css                     # Estilos Tailwind CSS v4
│   ├── js/app.js                       # Interações de modais e interface
│   └── views/                          # Templates Blade (auth, pages, partials/modals)
└── routes/
    └── web.php                         # Definição das rotas web
```

---

## Solução de Problemas Comuns

- **`could not find driver` / `PDOException`:** a extensão `pdo_mysql` do PHP não está instalada ou habilitada. No Linux (Debian/Ubuntu), instale com `sudo apt install php-mysql` e reinicie o servidor; no Windows, descomente `extension=pdo_mysql` no arquivo `php.ini`.
- **`Table 'unicaronas.sessions' doesn't exist`:** verifique se no `.env` está definido `SESSION_DRIVER=file` e `CACHE_STORE=file`, depois limpe o cache de configuração com `php artisan config:clear`.
- **`Access denied for user` no MySQL:** confirme `DB_HOST=127.0.0.1`, `DB_USERNAME` e `DB_PASSWORD` no `.env`. Ao usar clientes gráficos como o DBeaver com MySQL 8+, ative a propriedade de driver `allowPublicKeyRetrieval=true`.
- **Página abre sem estilização (Tailwind não aparece):** execute `npm install && npm run build` ou deixe `npm run dev` rodando em paralelo com `php artisan serve`.
