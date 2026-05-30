
  Agenda Laravel v2
Migração completa de um Sistema de Agendamento desenvolvido em PHP puro para Laravel 11,
utilizando arquitetura MVC, Eloquent ORM, Form Requests, Migrations e API REST.
Desenvolvido por Jonas Berlanda — RA: 202510196
🔄 O que foi migrado
Original (PHP puro)
agenda.php
Laravel 11
Controllers Web e API
Classe Compromisso
Model Eloquent (
App\Models\Compromisso )
Arquivo JSON
Banco de dados SQLite/MySQL
CRUD manual
Resource Controllers
Validação manual
Form Request (
CompromissoRequest )
HTML estático
Views Blade
Rotas manuais
Rotas Web e API
Manipulação direta de dados Eloquent ORM
📁 Estrutura do Projeto
agenda-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CompromissoController.php
│   │   │   └── Api/
│   │   │       └── CompromissoApiController.php
│   │   └── Requests/
│   │       └── CompromissoRequest.php
│   │
│   ├── Models/
│   │   └── Compromisso.php
│   │
│   └── Providers/
│       
│
└── AppServiceProvider.php
1
├── database/
│   ├── migrations/
│   │   └── 2026_01_01_000000_create_compromissos_table.php
│   │
│   ├── seeders/
│   │   └── DatabaseSeeder.php
│   │
│   └── database.sqlite
│
├── resources/
│   └── views/
│       
├── layouts/
│       
│       
│       
│           
│           
│           
│           
│   
│
└── app.blade.php
└── compromissos/
├── index.blade.php
├── create.blade.php
├── edit.blade.php
└── show.blade.php
│
├── routes/
│   ├── web.php
│   └── api.php
│
├── public/
│   ├── index.php
│   └── .htaccess
│
├── storage/
├── bootstrap/
├── config/
├── composer.json
├── .env.example
└── README.md
🚀 Como instalar e executar
Requisitos
• 
• 
• 
• 
PHP 8.2+
Composer
SQLite (padrão) ou MySQL
Laravel 11
2
Passo a passo
1. Instalar as dependências
composer install
2. Copiar o arquivo de ambiente
cp .env.example .env
3. Gerar a chave da aplicação
php artisan key:generate
4. Configurar o banco de dados
Para SQLite:
touch database/database.sqlite
No arquivo 
.env :
DB_CONNECTION=sqlite
5. Executar as migrations
php artisan migrate
6. Popular o banco com dados iniciais
php artisan db:seed
7. Iniciar o servidor
php artisan serve
3
Acesse:
http://localhost:8000
🌐 Rotas Web
Método URL Ação
GET / Redireciona para compromissos
GET /compromissos Lista todos os compromissos
GET /compromissos/create Formulário de cadastro
POST /compromissos Salvar novo compromisso
GET /compromissos/{id} Exibir detalhes
GET /compromissos/{id}/edit Editar compromisso
PUT /compromissos/{id} Atualizar compromisso
DELETE /compromissos/{id} Excluir compromisso
🔌 API REST
Base URL:
/api/compromissos
Método Endpoint Descrição
GET /api/compromissos Listar todos
GET /api/compromissos/{id} Buscar por ID
POST /api/compromissos Criar compromisso
PUT /api/compromissos/{id} Atualizar compromisso
DELETE /api/compromissos/{id} Remover compromisso
4
Exemplo de Payload
{
}
"titulo": "Reunião de Planejamento",
"data": "2026-05-10",
"horario": "09:00",
"categoria": "trabalho",
"descricao": "Definição das metas da semana."
🧠 Arquitetura Utilizada
MVC (Model-View-Controller)
Model
• 
Views
• 
Compromisso.php
Blade Templates
Controllers
• 
• 
CompromissoController
CompromissoApiController
🛡️ Validação
Toda validação é realizada através de:
App\Http\Requests\CompromissoRequest
Campos obrigatórios:
• 
• 
• 
• 
• 
título
data
horário
categoria
descrição
5
�
� Banco de Dados
Tabela principal:
compromissos
Campos:
id
titulo
data
horario
categoria
descricao
created_at
updated_at
✅ Funcionalidades Implementadas
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
• 
Cadastro de compromissos
Listagem de compromissos
Visualização detalhada
Edição de compromissos
Exclusão de compromissos
API REST completa
Validação de formulários
Banco de dados com migrations
Seeders para carga inicial
Eloquent ORM
Layout Blade reutilizável
Resource Controllers
Rotas Web e API separadas
Redirecionamentos automáticos
Mensagens de sucesso após operações
🛠️ Tecnologias Utilizadas
• 
• 
• 
• 
• 
• 
PHP 8.2+
Laravel 11
Blade
Eloquent ORM
SQLite
Composer
6
• 
• 
• 
• 
HTML5
CSS3
Bootstrap
REST API
📚 Objetivo Acadêmico
Este projeto foi desenvolvido com o objetivo de demonstrar a migração de uma aplicação procedural
em PHP puro para uma arquitetura moderna baseada em Laravel, aplicando conceitos de:
• 
• 
• 
• 
• 
• 
• 
MVC
ORM
API REST
Validação de dados
Migrations
Seeders
Boas práticas de desenvolvimento
👨‍💻 Autor
Jonas Berlanda
RA: 202510196
Projeto desenvolvido para fins acadêmicos e de aprendizagem em Laravel 11.
