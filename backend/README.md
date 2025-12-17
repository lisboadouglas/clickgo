# Travel Order System

Este projeto implementa um sistema de gerenciamento de pedidos de viagem, utilizando Laravel 12.x para o backend, Vue.js 3.x para o frontend (a ser implementado posteriormente), PostgreSQL como banco de dados, e JWT para autenticação.

Estrutura do Projeto
Tecnologias Utilizadas:

Laravel 12.x (Backend)

Vue.js 3.x (Frontend - a ser implementado posteriormente)

PostgreSQL (Banco de Dados)

JWT (Autenticação)

Laravel Echo com WebSockets (Notificações em tempo real)

Queues (Assíncrono para Processamento de Eventos)

Instalação e Configuração

1. Clonar o repositório
   git clone <repository-url>
   cd <project-folder>

2. Configuração do Docker

Crie os containers com o Docker Compose.

docker-compose up -d

Acesse o container do backend:

docker compose exec backend bash

Instale as dependências do backend:

composer install

Instale as dependências do frontend (caso precise futuramente):

cd frontend
npm install

3. Configuração do Banco de Dados

No arquivo .env do backend, configure as variáveis do banco de dados:

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=clickgo
DB_USERNAME=clickgo
DB_PASSWORD=pass@12345

Execute as migrations para criar as tabelas no banco:

php artisan migrate

4. Configuração de Broadcasting (Laravel Echo)

Durante a instalação, o Laravel pedirá para escolher o driver de broadcasting. Neste caso, escolhemos o driver Laravel Reverb.

Verifique a configuração no arquivo config/broadcasting.php para garantir que o driver correto esteja selecionado.

5. Configuração do WebSocket

Configure o Laravel Echo no frontend (a ser implementado).

6. Autenticação JWT

Para autenticação, usamos o JWT para proteger as rotas do backend. O fluxo de autenticação é o seguinte:

O usuário se autentica via login com email e senha.

O backend retorna um token JWT.

O token é armazenado no frontend (pode ser no localStorage ou cookies).

Esse token é enviado nas requisições subsequentes para as rotas protegidas.

7. Envio de Notificações

A cada atualização de status de um pedido de viagem, uma notificação será enviada ao usuário. Para o envio de notificações, estamos utilizando o modelo de notificação do Laravel.

Notificação é enviada para o usuário após a atualização de status:

$order->user->notifications()->create([
    'type' => 'travel_order',
    'title' => 'Status do pedido atualizado',
    'message' => match($status) {
TravelOrderStatus::APPROVED => 'Seu pedido de viagem foi aprovado.',
TravelOrderStatus::REJECTED => 'Seu pedido de viagem foi rejeitado.',
TravelOrderStatus::CANCELLED => 'Seu pedido de viagem foi cancelado.',
default => 'O status do seu pedido de viagem foi atualizado.',
},
]);

8. Criando Pedidos e Atualizando Status

O TravelOrderController é responsável pelas seguintes ações:

index: Listar todos os pedidos de viagem do usuário.

store: Criar um novo pedido de viagem.

updateStatus: Atualizar o status de um pedido (admin pode atualizar, mas o próprio usuário não pode atualizar seu pedido se estiver aprovado).

cancel: Cancelar o pedido (somente admin pode cancelar pedidos que não estejam aprovados).

9. Policy de Segurança

As políticas de autorização (TravelOrderPolicy) estão configuradas para garantir que apenas administradores possam atualizar ou cancelar pedidos de viagem. Um usuário comum pode apenas visualizar e criar pedidos próprios.

10. Testes

O backend foi testado com Pest e PHPUnit. Todos os testes necessários foram implementados para garantir que:

Usuários possam se autenticar com JWT.

Ações de criação, listagem, atualização e cancelamento de pedidos de viagem sejam realizadas corretamente.

As permissões de segurança (policies) estejam funcionando conforme esperado.

Para rodar os testes, use o comando:

docker-compose exec backend php artisan test

Testes Implementados

AuthTest: Testa o fluxo de autenticação (login, refresh token, logout).

TravelOrderTest: Testa a criação de pedidos, listagem e atualização de status.

TravelOrderPolicyTest: Testa as permissões de atualização e cancelamento de pedidos.

TravelOrderServiceTest: Testa o serviço de pedidos de viagem.

TravelOrderEventTest: Testa se o evento de atualização de status dispara corretamente.

Conclusão

Este projeto foi construído para demonstrar uma implementação robusta de um sistema de pedidos de viagem com autenticação JWT, filas para tarefas assíncronas (futuro) e WebSockets para notificações em tempo real. A estrutura segue boas práticas de design como SOLID, DRY e TDD, garantindo código limpo, modular e testável.
