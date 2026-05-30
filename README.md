# 📅 Agenda Laravel

> Sistema de agendamento de compromissos desenvolvido com **Laravel 11**, **SQLite** e interface web responsiva com **Blade**.
> Evolução de um sistema original em PHP puro com armazenamento em JSON — agora com banco de dados relacional, API REST e arquitetura MVC completa.

---

## ✨ Funcionalidades

- ✅ Criar compromissos com título, descrição, data, horário e categoria
- 📋 Listar todos os compromissos ordenados por data e horário
- 🔍 Visualizar detalhes de um compromisso específico
- ✏️ Editar compromissos existentes
- 🗑️ Excluir compromissos com confirmação
- 🏷️ Categorias: **Trabalho**, **Saúde**, **Pessoal** e **Outro**
- 🔎 Busca por título ou descrição (filtro em tempo real)
- 📊 Painel de estatísticas com contagem por categoria
- 🌐 API REST com suporte completo a CRUD via JSON

---

## 🛠️ Tecnologias

| Camada | Tecnologia |
|---|---|
| Backend | PHP 8.2+, Laravel 11 |
| Banco de dados | SQLite (padrão) / MySQL / PostgreSQL |
| Frontend | Blade Templates, HTML, CSS |
| Validação | Laravel Form Requests |
| ORM | Eloquent |
| API | Laravel API Resource Routes |
| Testes | PHPUnit 11 |

---

## 📁 Estrutura do Projeto

> `vendor/` e `composer.lock` são gerados pelo `composer install` e não estão no repositório.
> `database/database.sqlite` é criado manualmente antes de rodar as migrations.

```
agenda-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CompromissoController.php        # CRUD web (Blade)
│   │   │   └── Api/
│   │   │       └── CompromissoApiController.php # CRUD via API REST
│   │   └── Requests/
│   │       └── CompromissoRequest.php           # Validação centralizada
│   ├── Models/
│   │   └── Compromisso.php                      # Model Eloquent
│   └── Providers/
│       └── AppServiceProvider.php               # Service provider principal
├── bootstrap/
│   ├── app.php                                  # Inicialização do framework
│   └── cache/                                   # Cache gerado em runtime (git-ignored)
├── config/
│   ├── app.php                                  # Configurações gerais da aplicação
│   └── database.php                             # Configurações de banco de dados
├── database/
│   ├── database.sqlite                          # Criado manualmente (ver instalação)
│   ├── migrations/
│   │   └── ..._create_compromissos_table.php    # Estrutura da tabela
│   └── seeders/
│       └── DatabaseSeeder.php                   # Dados iniciais de exemplo
├── public/
│   ├── index.php                                # Ponto de entrada da aplicação
│   └── .htaccess                                # Reescrita de URL para Apache
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                    # Layout principal
│       └── compromissos/
│           ├── index.blade.php                  # Lista com busca e filtros
│           ├── create.blade.php                 # Formulário de criação
│           ├── edit.blade.php                   # Formulário de edição
│           └── show.blade.php                   # Detalhes do compromisso
├── routes/
│   ├── web.php                                  # Rotas web
│   ├── api.php                                  # Rotas da API REST
│   └── console.php                              # Comandos Artisan customizados
├── storage/                                     # Logs, cache e sessões (git-ignored)
│   ├── app/public/
│   ├── framework/
│   │   ├── cache/
│   │   ├── sessions/
│   │   └── views/
│   └── logs/
├── vendor/                                      # Gerado pelo Composer (não versionado)
├── .env                                         # Criado a partir do .env.example
├── .env.example                                 # Modelo de configuração de ambiente
├── .gitignore
└── composer.json                                # Dependências e metadados do projeto
```

---

## 🚀 Instalação e Configuração

### Pré-requisitos

- PHP 8.2 ou superior
- Composer
- SQLite (ou MySQL/PostgreSQL, se preferir)

### Passo a passo

**1. Clone o repositório**

```bash
git clone https://github.com/seu-usuario/agenda-laravel.git
cd agenda-laravel
```

**2. Instale as dependências**

```bash
composer install
```

**3. Configure o ambiente**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Configure o banco de dados**

Por padrão, o projeto usa SQLite. Basta criar o arquivo:

```bash
touch database/database.sqlite
```

> Para usar MySQL ou PostgreSQL, edite o `.env` com suas credenciais e altere `DB_CONNECTION`.

**5. Execute as migrations**

```bash
php artisan migrate
```

**6. (Opcional) Popule com dados de exemplo**

```bash
php artisan db:seed
```

**7. Inicie o servidor**

```bash
php artisan serve
```

Acesse em: [http://localhost:8000](http://localhost:8000)

---

## 🗄️ Banco de Dados

### Tabela `compromissos`

| Coluna | Tipo | Descrição |
|---|---|---|
| `id` | INTEGER (PK, auto-increment) | Identificador único |
| `titulo` | VARCHAR(120) — obrigatório | Título do compromisso |
| `descricao` | TEXT — opcional | Descrição detalhada |
| `data` | DATE — obrigatório | Data no formato `AAAA-MM-DD` |
| `horario` | TIME — obrigatório | Horário no formato `HH:MM` |
| `categoria` | ENUM(`trabalho`, `saude`, `pessoal`, `outro`) | Categoria do compromisso |
| `created_at` | TIMESTAMP | Data de criação (automático) |
| `updated_at` | TIMESTAMP | Data de atualização (automático) |

---

## 🔗 Rotas

### Web

| Método | URI | Ação |
|---|---|---|
| GET | `/` | Redireciona para a lista |
| GET | `/compromissos` | Lista todos os compromissos |
| GET | `/compromissos/create` | Formulário de criação |
| POST | `/compromissos` | Salva novo compromisso |
| GET | `/compromissos/{id}` | Detalhes de um compromisso |
| GET | `/compromissos/{id}/edit` | Formulário de edição |
| PUT | `/compromissos/{id}` | Atualiza compromisso |
| DELETE | `/compromissos/{id}` | Remove compromisso |

### API REST

**Base URL:** `/api/compromissos`

| Método | URI | Descrição |
|---|---|---|
| GET | `/api/compromissos` | Lista todos (JSON) |
| GET | `/api/compromissos/{id}` | Busca por ID (JSON) |
| POST | `/api/compromissos` | Cria novo compromisso |
| PUT | `/api/compromissos/{id}` | Atualiza compromisso |
| DELETE | `/api/compromissos/{id}` | Remove compromisso |

### Exemplo de payload (POST/PUT)

```json
{
  "titulo": "Reunião de planejamento",
  "descricao": "Alinhamento semanal com a equipe.",
  "data": "2026-06-10",
  "horario": "09:00",
  "categoria": "trabalho"
}
```

### Exemplo de resposta (GET)

```json
[
  {
    "id": 1,
    "titulo": "Reunião de planejamento",
    "descricao": "Alinhamento semanal com a equipe.",
    "data": "2026-06-10",
    "horario": "09:00",
    "categoria": "trabalho",
    "created_at": "2026-05-29T10:00:00.000000Z",
    "updated_at": "2026-05-29T10:00:00.000000Z"
  }
]
```

---

## ✅ Validações

Todos os campos são validados via `CompromissoRequest`:

| Campo | Regra |
|---|---|
| `titulo` | Obrigatório, string, máx. 120 caracteres |
| `data` | Obrigatório, formato `AAAA-MM-DD` |
| `horario` | Obrigatório, formato `HH:MM` |
| `categoria` | Opcional, deve ser: `trabalho`, `saude`, `pessoal` ou `outro` |
| `descricao` | Opcional, string, máx. 600 caracteres |

---

## 🧪 Testes

```bash
php artisan test
```

O projeto utiliza **PHPUnit 11** e está preparado para testes unitários e de feature.

---

## 📈 Contexto e Evolução

Este projeto é a **versão 2 (v2)** de um sistema originalmente desenvolvido em PHP puro.

| Versão Original (v1) | Esta versão (v2 — Laravel) |
|---|---|
| PHP puro (sem framework) | Laravel 11 com arquitetura MVC |
| Armazenamento em arquivo JSON | Banco de dados relacional (SQLite/MySQL) |
| Sem API | API REST completa |
| Validações manuais no código | Form Requests com regras declarativas |
| Sem ORM | Eloquent ORM |
| Interface HTML/CSS simples | Blade templates com filtros e busca |

---

## 📄 Licença

Este projeto está licenciado sob a licença **MIT**. Consulte o arquivo [LICENSE](LICENSE) para mais detalhes.

---

## 👤 Autor

Desenvolvido por **Jonas**

> Projeto acadêmico / portfólio — Sistema de Agendamento migrado para Laravel.
