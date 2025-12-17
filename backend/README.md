# Click&Go – Backend API

API Backend do sistema Click&Go, responsável pelo gerenciamento de usuários, autenticação e solicitações de viagens corporativas.

Desenvolvido em Laravel com autenticação JWT e controle de permissões via Policies.

---

## 🚀 Tecnologias Utilizadas

-   Laravel 10+
-   PHP 8.2+
-   PostgreSQL / MySQL
-   JWT Auth
-   Policies e Gates (Autorização)
-   Migrations & Seeders

---

## 📋 Funcionalidades

### Autenticação

-   Login com JWT
-   Cadastro de usuários
-   Retorno de usuário autenticado
-   Controle de sessão por token

### Solicitações de Viagem

-   Criar solicitação
-   Listar solicitações (usuário ou admin)
-   Visualizar detalhes
-   Cancelar solicitação (regras por status)
-   Aprovar solicitação (admin)

---

## ⚙️ Configuração de Ambiente

Crie o arquivo `.env` a partir do exemplo:

```bash
cp .env-example .env
```

Configure as variáveis de acordo com o seu ambiente.

## 🛠️ Instalação

```bash
cd backend

composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve

```

A API estará disponível em: http://localhost:8000

## 👤 Usuário Admin

Um usuário administrador é criado automaticamente via seeder:

-   Email: admin@clickgo.com.br
-   Senha: Admin@123

## 🔐 Autorização

-   Usuários comuns podem visualizar e cancelar apenas suas próprias solicitações
-   Usuários admin podem visualizar todas as solicitações
-   Apenas admin pode aprovar solicitações
-   Regras aplicadas via Policies
