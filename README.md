# FoodAVK — Sistema de Gerenciamento para Restaurantes

O **FoodAVK** é uma plataforma de gerenciamento para restaurantes, desenvolvida com o objetivo de facilitar o controle de produtos, clientes, pedidos, estoque e vendas.

## Funcionalidades previstas

- Cadastro e gerenciamento de produtos.
- Cardápio digital.
- Cadastro de clientes.
- Registro de pedidos.
- Acompanhamento de pedidos em andamento.
- Controle de estoque.
- Histórico de vendas.

## Tecnologias utilizadas

- PHP 8.5
- Laravel 13
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript
- Tailwind CSS
- Node.js
- Composer
- Git e GitHub

## Requisitos

Para executar o projeto localmente, é necessário ter instalado:

- XAMPP
- PHP 8.5 ou compatível com o Laravel 13
- Composer
- Node.js e npm
- Git

## Instalação

### 1. Clonar o repositório

```bash
git clone https://github.com/alvaro-73/FoodAVK.git
```

### 2. Entrar na pasta

```bash
cd FoodAVK
```

### 3. Instalar as dependências PHP

```bash
composer install
```

### 4. Configurar o ambiente

Crie o arquivo `.env` a partir do `.env.example`:

```bash
copy .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

### 5. Criar o banco de dados

No phpMyAdmin, crie um banco chamado `foodavk`.

Configure o arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodavk
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Executar as migrations

```bash
php artisan migrate
```

### 7. Instalar dependências do frontend

```bash
npm install
npm run build
```

### 8. Acessar pelo XAMPP

Inicie Apache e MySQL no XAMPP e acesse:

```text
http://localhost/FoodAVK/public
```

## Estrutura inicial

```text
FoodAVK/
├── app/
├── database/
├── public/
│   ├── css/
│   ├── images/
│   └── index.php
├── resources/
│   └── views/
│       ├── layouts/
│       ├── admin/
│       └── cliente/
├── routes/
├── storage/
├── tests/
├── vendor/
├── .env
├── artisan
└── composer.json
```

## Banco de dados

Banco utilizado: `foodavk`.

As migrations iniciais do Laravel já foram executadas. As tabelas específicas do restaurante serão desenvolvidas nas próximas etapas.

## Repositório

GitHub: https://github.com/alvaro-73/FoodAVK

## Equipe

Projeto desenvolvido em colaboração por Álvaro e Karol.

---

**FoodAVK — Sistema de Gerenciamento para Restaurantes.**