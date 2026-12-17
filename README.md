# 🍔 FoodAVK — Sistema de Gerenciamento de Restaurante

## 📌 Sobre o Projeto

O **FoodAVK** é um sistema web de gerenciamento de restaurante, desenvolvido como projeto acadêmico, com o objetivo de facilitar a administração de estabelecimentos alimentícios e melhorar a experiência dos clientes.

A plataforma permite que os clientes visualizem o cardápio, consultem produtos, adicionem itens ao carrinho e acompanhem seus pedidos.

Além disso, possui uma área administrativa que permite gerenciar as principais informações do restaurante.

### Principais funcionalidades

**Área do Cliente:**
- Visualização do cardápio;
- Consulta de produtos e categorias;
- Adição e remoção de produtos do carrinho;
- Realização de pedidos;
- Acompanhamento do status dos pedidos;
- Cadastro e acesso de clientes.

**Área Administrativa:**
- Dashboard com visão geral do restaurante;
- Gerenciamento de produtos;
- Gerenciamento de categorias;
- Gerenciamento de clientes;
- Gerenciamento de pedidos;
- Gerenciamento de ingredientes;
- Consulta de relatórios;
- Atualização do status dos pedidos.

---

## 👥 Integrantes

- **Ana Karoline da Silva Chagas — N3.L**
- **Alvaro Carvalho Pessoa — N1**

---

## 💻 Tecnologias Utilizadas

As seguintes tecnologias foram utilizadas no desenvolvimento do projeto:

| Tecnologia | Utilização |
|---|---|
| PHP 8.5.13 | Linguagem de programação do sistema |
| Laravel 13.45.0 | Framework para desenvolvimento web |
| HTML5 | Estruturação das páginas |
| CSS3 | Estilização e identidade visual |
| JavaScript | Interatividade das páginas |
| Blade | Sistema de templates do Laravel |
| SQLite | Banco de dados |
| Composer | Gerenciamento de dependências PHP |
| Node.js e NPM | Gerenciamento de dependências JavaScript |
| Vite | Compilação dos arquivos CSS e JavaScript |
| Git e GitHub | Controle de versão e hospedagem do código |

---

## ⚙️ Pré-requisitos

Antes de executar o projeto, é necessário ter instalado na máquina:

- **PHP:** versão 8.4.1 ou superior;
- **Composer:** gerenciador de dependências do PHP;
- **Node.js:** versão compatível com o Vite;
- **NPM:** gerenciador de pacotes do Node.js;
- **Git:** para clonar o repositório;
- **SQLite:** banco de dados utilizado pelo projeto.

Também é recomendado utilizar o Visual Studio Code para visualizar e editar os arquivos do projeto.

---

## 🚀 Como Rodar o Projeto

Siga os passos abaixo para instalar e executar o FoodAVK em sua máquina.

### 1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/alvaro-73/FoodAVK.git
```

Entre na pasta do projeto:

```bash
cd FoodAVK
```

### 2. Instalar as dependências do PHP

Execute o comando:

```bash
composer install
```

Esse comando instala todas as dependências necessárias para o funcionamento do Laravel.

### 3. Instalar as dependências do JavaScript

Execute:

```bash
npm install
```

Esse comando instala as dependências utilizadas pelo Vite e pelos arquivos de front-end.

### 4. Configurar o arquivo de ambiente

Crie uma cópia do arquivo de configuração:

**Windows (PowerShell):**

```powershell
Copy-Item .env.example .env
```

### 5. Gerar a chave da aplicação

Execute:

```bash
php artisan key:generate
```

Esse comando gera a chave de segurança necessária para o funcionamento da aplicação Laravel.

### 6. Configurar o banco de dados

O projeto utiliza SQLite.

Crie o arquivo do banco de dados:

**Windows (PowerShell):**

```powershell
New-Item -ItemType File -Path .\database\database.sqlite -Force
```

No arquivo `.env`, configure:

```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Em seguida, execute as migrações:

```bash
php artisan migrate
```

Esse comando cria as tabelas necessárias para armazenar as informações do sistema.

### 7. Configurar o armazenamento de imagens

Execute:

```bash
php artisan storage:link
```

Esse comando cria o link simbólico necessário para disponibilizar os arquivos armazenados na pasta pública.

### 8. Compilar os arquivos do projeto

Execute:

```bash
npm run build
```

Esse comando prepara os arquivos CSS e JavaScript para utilização na aplicação.

### 9. Iniciar o servidor

Para iniciar o servidor local do Laravel, execute:

```bash
php artisan serve
```

Após iniciar, acesse o sistema pelo navegador:

**http://127.0.0.1:8000**

---

## 📂 Estrutura do Projeto

O projeto possui a seguinte estrutura principal:

```text
FoodAVK/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   └── Models/
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── database.sqlite
│
├── public/
│   ├── imagens/
│   ├── build/
│   └── storage/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

## 🎨 Identidade Visual

O FoodAVK possui uma identidade visual baseada em tons de bordô, vermelho e creme, buscando transmitir uma aparência moderna, organizada e agradável.

O sistema foi desenvolvido com interfaces específicas para clientes e administradores, facilitando a navegação e a utilização das funcionalidades.

---

## 🎯 Objetivo Final

O objetivo do FoodAVK é oferecer uma solução digital para restaurantes, reunindo funcionalidades de atendimento ao cliente e gerenciamento administrativo em uma única plataforma.

O projeto também proporciona a aplicação prática dos conhecimentos adquiridos durante o curso, envolvendo desenvolvimento web, banco de dados, organização de código e controle de versão com Git e GitHub.

---

**FoodAVK — Tecnologia e praticidade para o seu restaurante! 🍔**
