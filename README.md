# EduConnect — Sistema de Gestão Escolar

Base web responsiva para iniciar o EduConnect, construída com Laravel 12, PHP 8.2+, MySQL, Blade, Bootstrap 5 e Vite.

## Autenticação e acesso

- Página institucional com navegação responsiva e identidade visual em roxo, lilás e branco.
- Cadastro público cria somente contas de aluno. Administradores podem cadastrar professores; cada professor recebe um link para definir sua senha.
- Administradores são criados exclusivamente pelo comando interativo `php artisan educonnect:create-admin`. A senha é digitada sem exibição, confirmada e validada com no mínimo 12 caracteres, maiúsculas, minúsculas, número e símbolo. O comando não pode criar outro administrador depois da configuração inicial.
- Login, logout, limitação de tentativas e recuperação de senha usam os recursos de sessão e password broker do Laravel. As senhas são armazenadas pelo cast `hashed` do model `User`.
- Painéis de administrador, professor e aluno e as rotas privadas usam middleware de autenticação e autorização por papel.
- Não há cadastro público de professores ou administradores, credenciais padrão ou senhas fixas no código.

## Painel administrativo

O painel, protegido para administradores, oferece navegação para Dashboard, Alunos, Professores, Turmas, Disciplinas, Notas, Frequência, Relatórios, Calendário escolar e Configurações.

- Alunos: cadastro com dados escolares, listagem, visualização, edição e exclusão.
- Professores: cadastro, listagem, visualização, edição e exclusão. O professor recebe um link para definir a senha.
- Turmas: cadastro do ano letivo, associação de professores e matrícula de alunos.
- Disciplinas: cadastro e associação a turmas com indicação do professor responsável. O responsável precisa estar associado à turma.
- Notas: lançamento, consulta, edição e exclusão, com escala de 0 a 10 e validação de matrícula na turma.
- Frequência: registro diário de presença ou ausência para os alunos matriculados em uma turma.
- Calendário escolar: cadastro de eventos com data, horário, local e visibilidade para os professores.
- Dashboard e relatórios: totais, médias de notas, frequência e atividades recentes calculados com os dados persistidos no banco e filtrados pelo ano letivo configurado. Sem registros, as telas mostram estados vazios, sem estatísticas fictícias.
- Configurações: nome da escola e ano letivo usado nos painéis e relatórios.

As operações usam models, validação, transações e migrations do Laravel. Exclusões de turmas ou alunos também removem seus vínculos acadêmicos dependentes. Não há dados escolares fictícios pré-carregados; factories com dados de exemplo são usadas somente nos testes.

## Área do professor

O painel `/professor/painel` e suas rotas exigem o papel de professor. A página inicial exibe o nome, foto de perfil, turmas do ano letivo atual, disciplinas atribuídas, total de alunos, próximos eventos publicados e avisos das turmas.

- Turmas: consulta das turmas e listas de alunos às quais o professor está associado.
- Avaliações: lançamento, edição e histórico de notas somente nas disciplinas atribuídas ao professor. A nota deve estar entre 0 e 10, o aluno precisa estar matriculado na turma e a data não pode ser futura.
- Frequência: registro e consulta por turma e data. O envio precisa incluir todos os alunos matriculados naquela turma.
- Avisos: publicação, edição e exclusão dos próprios avisos para turmas associadas ao professor.
- Auditoria: notas e frequência guardam quem registrou e quem alterou; as operações e publicações também são registradas em `activity_logs`.
- Fotos: o administrador pode enviar ou substituir a foto no cadastro/edição do professor. As imagens ficam no disco público do Laravel.

As consultas e alterações são sempre limitadas às turmas e disciplinas associadas ao professor autenticado. O painel administrativo permite cadastrar os eventos que aparecem no calendário do professor.

## Área do aluno

O painel `/aluno/painel` é exclusivo para contas de aluno e consulta os dados do aluno autenticado, limitados às turmas e ao ano letivo atual. Apresenta matrícula e turmas, boletim por matéria com avaliações e média, média geral, índice de faltas, avisos das próprias turmas e próximos eventos escolares.

- A média de cada matéria é calculada a partir das notas registradas para o aluno nas turmas atuais.
- A média geral é a média simples das médias das matérias que já possuem notas; matérias sem avaliação não entram no cálculo.
- O índice de faltas é `faltas registradas ÷ registros de frequência × 100`. Sem registros, o painel informa que o índice ainda não está disponível.
- O painel é somente para consulta: não oferece operações para alterar notas, frequência ou dados acadêmicos.

## Instalação

Antes de começar, instale e inicie:

- PHP 8.2 ou superior, com `pdo_mysql`.
- Composer.
- Node.js e npm.
- MySQL 8 ou compatível, em execução.

No PowerShell, abra a pasta do projeto e instale as dependências. O bloco preserva um `.env` que já exista:

```powershell
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}
composer install
npm install
php artisan key:generate
```

## Configuração do `.env`

Abra o arquivo `.env` e ajuste as configurações de aplicação e banco de dados. Use o host, usuário e senha configurados no seu MySQL; não compartilhe nem versione esse arquivo.

```dotenv
APP_NAME=EduConnect
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=educonnect
DB_USERNAME=seu_usuario_mysql
DB_PASSWORD=sua_senha_mysql
```

Em produção, defina `APP_DEBUG=false` e use uma chave e credenciais seguras. `php artisan key:generate` preenche `APP_KEY`.

Para envio real de redefinição de senha e links de acesso, configure as variáveis `MAIL_*` com os dados do provedor SMTP. Em desenvolvimento, `MAIL_MAILER=log` registra as mensagens em `storage/logs/laravel.log` em vez de enviá-las.

## Criação do banco de dados

Conecte-se ao MySQL com uma conta autorizada a criar bancos e execute:

```sql
CREATE DATABASE educonnect CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Se o banco ou usuário tiver outro nome, atualize `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` no `.env` para corresponder.

## Migrations e configuração inicial

Na pasta do projeto, execute as migrations e crie o primeiro administrador:

```powershell
php artisan migrate
php artisan storage:link
php artisan educonnect:create-admin
```

As migrations criam as tabelas da aplicação no banco definido em `DB_CONNECTION` e `DB_*`. `storage:link` habilita a exibição das fotos de perfil. O comando de administrador solicita nome, e-mail, senha oculta e confirmação no terminal; não existe senha padrão. Guarde a senha com segurança, pois ela não é exibida nem recuperável pelo sistema.

## Iniciar e acessar o sistema

Para usar o servidor de desenvolvimento do Vite, abra dois terminais na pasta do projeto. No primeiro, inicie o Laravel:

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

No segundo, inicie o Vite:

```powershell
npm run dev -- --host 127.0.0.1
```

Alternativamente, gere os arquivos de produção com `npm run build` e execute apenas `php artisan serve --host=127.0.0.1 --port=8000`.

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000). Entre em `/login`; crie uma conta de aluno em `/cadastro`. O primeiro administrador acessa o painel em `/admin/painel` e pode cadastrar professores. Os painéis de professor e aluno são `/professor/painel` e `/aluno/painel`; cada rota privada verifica autenticação e papel.

## Etapas de configuração pendentes por ambiente

- Informar no `.env` credenciais válidas de um MySQL em execução e criar o banco antes de rodar `php artisan migrate`.
- Executar `php artisan educonnect:create-admin` uma vez para criar a conta administrativa inicial.
- Configurar SMTP em `MAIL_*` se for necessário enviar e-mails reais. Sem SMTP, as mensagens ficam no log local.

## Verificações

```powershell
php artisan test
npm run build
```
