# Click&Go – Sistema de Solicitação de Viagens

Click&Go é um sistema full stack para gerenciamento de solicitações de viagens corporativas, desenvolvido como teste técnico.

O projeto é composto por:

- **Backend** em Laravel (API REST com autenticação JWT e Policies)
- **Frontend** em Vue.js 3 (Vite, Tailwind CSS e Pinia)
- **Infraestrutura Dockerizada** para ambiente local

---

## 📁 Estrutura do Projeto

```
click-go/
├── backend/ # API Laravel
├── frontend/ # Frontend Vue.js
├── docker/ # Dockerfiles (backend e frontend)
├── docker-compose.yml # Orquestração dos serviços
├── .gitignore
└── README.md # Este arquivo
```

---

## 🚀 Tecnologias Utilizadas

### Backend

- PHP 8.2+
- Laravel 10
- JWT Authentication
- Policies (controle de permissões)
- PostgreSQL

### Frontend

- Vue.js 3 (Composition API)
- Vite
- Tailwind CSS
- Pinia
- Vue Router
- Axios

### Infraestrutura

- Docker
- Docker Compose
- PostgreSQL 16

---

## ⚙️ Pré-requisitos

- Docker
- Docker Compose

> Não é necessário instalar PHP, Node.js ou banco localmente.

---

## ▶️ Subindo o Projeto com Docker

### 1️⃣ Clonar o repositório

```bash
git clone <https://github.com/lisboadouglas/clickgo.git>
cd click-go
```

### 2️⃣ Configurar variáveis de ambiente

#### Backend

```bash
cp backend/.env-example backend/.env
```

Ajuste se necessário (DB, APP_URL, etc).

#### Frontend

```bash
cp frontend/.env-example frontend/.env
```

Ajuste se tiver alteração no .env do backend

### 3️⃣ Subir os containers

```bash
docker compose up -d --build
```

### 4️⃣ Instalar dependências e preparar o backend

```bash
docker compose exec backend composer install
docker compose exec backend php artisan key:generate
docker compose exec backend php artisan jwt:secret
docker compose exec backend php artisan migrate --seed
```

## 👤 Usuários de Teste

Após rodar os seeders, o sistema terá um usuário administrador disponível:

Usuário ADMIN

- Email: admin@clickgo.com.br

- Senha: Admin@123

Usuários comuns podem ser criados livremente pela interface de cadastro.

## 🌐 Acessos

### Frontend:

👉 http://localhost:5173

### Backend (API):

👉 http://localhost:8000

### Documentação backend POSTMAN

👉 https://www.postman.com/marketing-prime-dev/workspace/dsl/collection/14634687-f5c2c734-ceaa-4ed3-8824-c5386024fac9?action=share&creator=14634687

## 🔐 Autenticação e Permissões

- Autenticação via JWT

- Controle de acesso com Policies

- Usuários comuns:

  - Criam e cancelam solicitações pendentes

- Usuário ADMIN:

  - Visualiza todas as solicitações

  - Aprova ou cancela solicitações

## 📝 Licença

Este projeto está sob a licença MIT.
