# 📅 Agenda Laravel

Migração completa do **Sistema de Agendamento em PHP puro** para **Laravel 11**.

> Desenvolvido por Jonas Berlanda — RA: 202510196

---

## 🔄 O que foi migrado

| Original (PHP puro)           | Laravel 11                                           |
|-------------------------------|------------------------------------------------------|
| `agenda.php` (3 classes)      | `CompromissoController`, `Api\CompromissoApiController`, `Compromisso` (Model) |
| Classe `Compromisso`          | `App\Models\Compromisso` + Eloquent ORM              |
| Classe `Banco` (JSON)         | Migration + SQLite/MySQL via Eloquent                |
| Classe `Agendamento`          | `CompromissoController` + `CompromissoRequest`       |
| `compromissos.json`           | Tabela `compromissos` no banco de dados              |
| `validar()` manual            | `App\Http\Requests\CompromissoRequest` (Form Request)|
| `index.html` (localStorage)   | Views Blade com layout compartilhado                 |

---

## 📁 Estrutura do Projeto

```
agenda-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── CompromissoController.php       ← CRUD Web (Views Blade)
│   │   │   └── Api/
│   │   │       └── CompromissoApiController.php ← API REST JSON
│   │   └── Requests/
│   │       └── CompromissoRequest.php           ← Validação
│   ├── Models/
│   │   └── Compromisso.php                      ← Model Eloquent
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   │   └── 2026_01_01_000000_create_compromissos_table.php
│   └── seeders/
│       └── DatabaseSeeder.php                   ← 3 compromissos iniciais
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php                        ← Layout principal
│   └── compromissos/
│       ├── index.blade.php                      ← Lista com filtros
│       ├── create.blade.php                     ← Formulário de criação
│       ├── edit.blade.php                       ← Formulário de edição
│       └── show.blade.php                       ← Detalhe do compromisso
├── routes/
│   ├── web.php                                  ← Rotas Web
│   └── api.php                                  ← Rotas API REST
├── public/
│   ├── index.php
│   └── .htaccess
├── .env.example
└── composer.json
```

---

## 🚀 Como instalar e rodar

### Requisitos
- PHP 8.2+
- Composer
- SQLite (padrão) **ou** MySQL/PostgreSQL

### Passo a passo

```bash
# 1. Instalar dependências
composer install

# 2. Copiar o .env e gerar a chave
cp .env.example .env
php artisan key:generate

# 3. Criar o banco SQLite (ou configure MySQL no .env)
touch database/database.sqlite

# 4. Rodar as migrations
php artisan migrate

# 5. Popular com os dados iniciais do compromissos.json
php artisan db:seed

# 6. Iniciar o servidor de desenvolvimento
php artisan serve
```

Acesse em: **http://localhost:8000**

---

## 🔌 Rotas da API REST

Mesmas rotas do `agenda.php` original, agora em `/api/compromissos`:

| Método   | URL                          | Ação                        |
|----------|------------------------------|-----------------------------|
| `GET`    | `/api/compromissos`          | Lista todos os compromissos |
| `GET`    | `/api/compromissos/{id}`     | Busca por ID                |
| `POST`   | `/api/compromissos`          | Cria novo compromisso       |
| `PUT`    | `/api/compromissos/{id}`     | Atualiza compromisso        |
| `DELETE` | `/api/compromissos/{id}`     | Remove compromisso          |

### Exemplo de payload (POST/PUT)

```json
{
  "titulo":    "Reunião de planejamento",
  "data":      "2026-04-15",
  "horario":   "09:00",
  "categoria": "trabalho",
  "descricao": "Reunião semanal com a equipe."
}
```

---

## 🌐 Rotas Web

| Método | URL                           | View                      |
|--------|-------------------------------|---------------------------|
| GET    | `/compromissos`               | Lista com filtros e busca |
| GET    | `/compromissos/create`        | Formulário de criação     |
| POST   | `/compromissos`               | Salva novo compromisso    |
| GET    | `/compromissos/{id}`          | Detalhe do compromisso    |
| GET    | `/compromissos/{id}/edit`     | Formulário de edição      |
| PUT    | `/compromissos/{id}`          | Salva edição              |
| DELETE | `/compromissos/{id}`          | Remove compromisso        |

---

## ✅ Funcionalidades mantidas

- [x] Cadastrar compromisso (título, data, horário, categoria, descrição)
- [x] Listar todos os compromissos
- [x] Buscar compromisso por ID (API)
- [x] Filtrar por categoria (client-side)
- [x] Busca por texto (client-side)
- [x] Editar compromisso existente
- [x] Excluir com confirmação
- [x] Validação dos campos obrigatórios
- [x] API REST com status codes corretos
- [x] Visual idêntico ao original (CSS preservado)
- [x] Relógio em tempo real
- [x] Toasts de feedback (flash messages)
- [x] Indicador de data (Hoje / Em breve / Passado)
