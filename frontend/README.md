# Sistema de Solicitação de Viagens

Frontend doo CLick&Go, aplicação de gerenciamento de solicitações de viagens corporativas desenvolvido em Vue.js 3 com Composition API, Vite, Tailwind CSS e Pinia e integrado ao Backend Laravel.

## 🚀 Tecnologias Utilizadas

- **Vue.js 3** - Framework JavaScript progressivo
- **Vite** - Build tool e dev server ultrarrápido
- **Tailwind CSS 3** - Framework CSS utility-first
- **Vue Router** - Roteamento oficial do Vue
- **Pinia** - Gerenciamento de estado oficial do Vue
- **Axios** - Cliente HTTP (preparado para integração)

## 📋 Funcionalidades

### Autenticação

- ✅ Login de usuários
- ✅ Cadastro de novos usuários
- ✅ Proteção de rotas com autenticação
- ✅ Armazenamento de token JWT

### Dashboard

- ✅ Visualização de todas as solicitações de viagem
- ✅ Estatísticas em cards (Pendentes, Aprovadas, Rejeitadas, Total)
- ✅ Filtros por status e busca textual
- ✅ Tabela responsiva com informações detalhadas

### Solicitações de Viagem

- ✅ Criar nova solicitação com formulário completo
- ✅ Visualizar detalhes da solicitação
- ✅ Cancelar solicitações pendentes
- ✅ Badges de status (Pendente, Aprovada e Cancelada)

### UI/UX

- ✅ Design responsivo para mobile, tablet e desktop
- ✅ Loading spinners durante operações assíncronas
- ✅ Notificações toast para feedback ao usuário
- ✅ Modais para confirmações importantes
- ✅ Tema de cores personalizado (Primary, Secondary, Success, Warning, Danger)

## 🎨 Estrutura do Projeto

```
click-go/
├── public/                    # Arquivos públicos estáticos
├── src/
│   ├── assets/               # CSS e recursos estáticos
│   │   └── main.css         # Configuração do Tailwind
│   ├── components/
│   │   ├── common/          # Componentes reutilizáveis
│   │   │   ├── LoadingSpinner.vue
│   │   │   ├── ToastNotification.vue
│   │   │   ├── ModalDialog.vue
│   │   │   └── StatusBadge.vue
│   │   ├── layout/          # Componentes de layout
│   │   │   ├── MainLayout.vue
│   │   │   └── NavBar.vue
│   │   └── travel/          # Componentes de viagem
│   │       ├── TravelTable.vue
│   │       └── TravelFilters.vue
│   ├── composables/         # Composables reutilizáveis
│   │   └── useToast.js
|   ├── constants/           # Constants de status
|   |   ├── travelStatus.js
│   │   └── travelStatusMeta.js
│   ├── router/              # Configuração de rotas
│   │   └── index.js
│   ├── services/            # Serviços de API
│   │   ├── api.js
│   │   ├── authService.js
│   │   └── travelService.js
│   ├── stores/              # Stores Pinia
│   │   ├── authStore.js
│   │   └── travelStore.js
│   ├── utils/               # Funções utilitárias
│   │   └── formatters.js
│   ├── views/               # Páginas/Views
│   │   ├── LoginView.vue
│   │   ├── RegisterView.vue
│   │   ├── DashboardView.vue
│   │   ├── NewTravelView.vue
│   │   └── TravelDetailView.vue
│   ├── App.vue              # Componente raiz
│   └── main.js              # Ponto de entrada
├── .env-example
├── index.html               # HTML principal
├── package.json             # Dependências
├── vite.config.js           # Configuração do Vite
├── tailwind.config.js       # Configuração do Tailwind
└── postcss.config.js        # Configuração do PostCSS
```

## 🛠️ Instalação e Execução

### Pré-requisitos

- Node.js 16+
- npm ou yarn

### Instalação

```bash
cd frontend

# Instale as dependências
npm install
```

## ⚙️ Configuração de Ambiente

Antes de iniciar o projeto, é necessário configurar as variáveis de ambiente.

Crie um arquivo `.env` a partir do exemplo:

```bash
cp .env-example .env
```

- Variáveis disponíveis

```env
# URL base da API Backend

VITE_API_BASE_URL=http://localhost:8000/api

# Nome da aplicação

VITE_APP_NAME=ClickGo
```

Adicione corretamente a url do backend

### Desenvolvimento

```bash
# Inicie o servidor de desenvolvimento
npm run dev

# O aplicativo estará disponível em http://localhost:5173
```

### Build para Produção

```bash
# Crie o build de produção
npm run build

# Preview do build de produção
npm run preview
```

## 👤 Usuários de Teste

Registre novas contas e acesse.

Existe uma conta de usuário com regra de admin na seeder do backend

**Usuário ADMIN:**

- Email: `admin@clickgo.com.br`
- Senha: `Admin@123`

## 🔐 Autenticação e Segurança

- Rotas protegidas com guards do Vue Router
- Token JWT armazenado no localStorage
- Redirecionamento automático para login quando não autenticado
- Logout limpa todos os dados de sessão

## 📄 Licença

Este projeto está sob a licença MIT.
