# AgendaPro

Aplicação web para organizar contatos pessoais e profissionais em uma agenda simples e visual. Cada contato pode ter telefone, e-mail, categoria, observações e foto.

> **Escopo:** o AgendaPro gerencia contatos; não é um calendário de compromissos ou agendamentos.

## Recursos

- Cadastro e acesso de usuários.
- Agenda de contatos com criação, consulta, edição e exclusão.
- Busca de contatos por nome ou e-mail.
- Categorias de contato: **Pessoal**, **Trabalho** e **Outros**.
- Foto e observações opcionais para cada contato.
- Painel com resumo dos contatos por categoria.
- Área administrativa para acompanhar usuários e ativar ou desativar contas.
- Edição de perfil, alteração de senha e recuperação de senha.

## Tecnologias

- PHP 8.3 ou superior
- Laravel 13
- SQLite como banco de dados padrão
- Composer
- Node.js e npm
- Blade, Vite e Tailwind CSS

## Requisitos

Antes de começar, instale:

- [PHP](https://www.php.net/) 8.3 ou superior, com as extensões exigidas pelo Laravel e pelo driver SQLite (`pdo_sqlite` e `sqlite3`).
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) e npm
- Git

## Instalação passo a passo

### 1. Acesse a pasta do projeto

```bash
cd agenda_pro
```

### 2. Prepare o ambiente e o banco SQLite

Copie o arquivo de configuração de exemplo:

```bash
cp .env.example .env
```

Crie o arquivo do banco de dados SQLite:

```bash
touch database/database.sqlite
```

No Windows PowerShell:

```powershell
Copy-Item .env.example .env
New-Item -ItemType File -Path database/database.sqlite -Force
```

Confira no `.env` se o banco está configurado para SQLite:

```dotenv
DB_CONNECTION=sqlite
```

### 3. Instale as dependências e configure a aplicação

```bash
composer run setup
```

O comando instala as dependências PHP e JavaScript, gera a chave da aplicação, executa as migrations e compila os arquivos de frontend.

### 4. Crie o link para as fotos

```bash
php artisan storage:link
```

### 5. Crie o usuário administrador de demonstração

```bash
php artisan db:seed
```

O seeder cria ou atualiza esta conta:

| E-mail | Senha |
|---|---|
| `admin@admin.com` | `admin123` |

**Importante:** essas credenciais são somente para desenvolvimento local. Troque a senha antes de disponibilizar a aplicação. Executar o seeder novamente redefine a senha para o valor configurado em `database/seeders/AdminSeeder.php`.

### 6. Inicie a aplicação

```bash
composer run dev
```

Acesse o endereço local exibido no terminal.

## Primeiro acesso

1. Entre com a conta de demonstração de administrador.
2. No painel, acesse **Gestão de Usuários** para ativar ou desativar contas.
3. Crie uma conta pela tela de cadastro para testar o fluxo de usuário.
4. Contas recém-cadastradas ficam inativas até serem ativadas por um administrador.
5. Depois da ativação, entre com a conta do usuário e adicione contatos à agenda.

Para cada contato, o nome, o telefone e a categoria são obrigatórios. E-mail, observações e foto são opcionais. Fotos podem ter até 2 MB.

## Comandos úteis

Executar os testes automatizados:

```bash
php artisan test
```

Compilar os arquivos de frontend:

```bash
npm run build
```

Executar as migrations pendentes:

```bash
php artisan migrate
```

Limpar o cache de configuração:

```bash
php artisan config:clear
```

## Estrutura do projeto

```text
app/
  Http/
    Controllers/
    Middleware/
  Models/
database/
  migrations/
  seeders/
resources/
  views/
  css/
  js/
routes/
  web.php
  auth.php
tests/
```

## Configuração adicional

As opções de ambiente ficam no arquivo `.env`, que não deve ser enviado ao Git. O projeto usa SQLite por padrão. Para configurar outro banco de dados ou um serviço de e-mail, ajuste as variáveis correspondentes no `.env` e consulte a documentação do Laravel.

## Contribuições

Contribuições são bem-vindas. Abra uma *issue* para relatar problemas ou sugerir melhorias. Para contribuir com código, envie um *pull request* descrevendo as alterações.
