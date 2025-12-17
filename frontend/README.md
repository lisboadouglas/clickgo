# Sistema de Solicitação de Viagens

Frontend o CLick&Go, aplicação de gerenciamento de solicitações de viagens corporativas desenvolvido em Vue.js 3 com Composition API, Vite, Tailwind CSS e Pinia e integrado ao Backend Laravel.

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
│   │   ├── auth/            # Componentes de autenticação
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
│   ├── router/              # Configuração de rotas
│   │   └── index.js
│   ├── services/            # Serviços de API (mock)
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

O sistema possui dados mockados para testes. Use as seguintes credenciais:

**Usuário 1:**

- Email: `joao@example.com`
- Senha: `123456`

**Usuário 2:**

- Email: `maria@example.com`
- Senha: `123456`

## 🎨 Tema de Cores

O projeto utiliza um tema personalizado definido no Tailwind:

- **Primary (Azul)**: Ações principais, links, botões primários
- **Secondary (Cinza)**: Texto, backgrounds neutros
- **Success (Verde)**: Confirmações, status aprovado
- **Warning (Amarelo)**: Alertas, status pendente
- **Danger (Vermelho)**: Erros, cancelamentos, rejeições

## 📱 Responsividade

O sistema é totalmente responsivo e otimizado para:

- 📱 Mobile (320px+)
- 📱 Tablet (768px+)
- 💻 Desktop (1024px+)
- 🖥️ Wide screens (1280px+)

## 🔐 Autenticação e Segurança

- Rotas protegidas com guards do Vue Router
- Token JWT armazenado no localStorage
- Redirecionamento automático para login quando não autenticado
- Logout limpa todos os dados de sessão

## 🔄 Integração com Backend

Os serviços estão preparados para integração com backend real:

1. **authService.js** - Substituir funções mock por chamadas HTTP reais
2. **travelService.js** - Substituir funções mock por chamadas HTTP reais
3. Configurar base URL da API
4. Adicionar interceptors do Axios para token JWT

Exemplo de integração:

```javascript
// services/api.js
import axios from "axios";

const api = axios.create({
  baseURL: process.env.VITE_API_URL || "http://localhost:3000/api",
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api;
```

## 📄 Licença

Este projeto está sob a licença MIT.
