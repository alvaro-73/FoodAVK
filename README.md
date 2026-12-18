# 🍔 FoodAVK — Sistema de Gerenciamento de Restaurante

## 📌 Sobre o Projeto

O **FoodAVK** é um sistema web de gerenciamento de restaurante, desenvolvido como projeto acadêmico, com o objetivo de facilitar a administração de estabelecimentos alimentícios e melhorar a experiência dos clientes.

A plataforma permite que os clientes visualizem o cardápio, consultem produtos, adicionem itens ao carrinho, realizem pedidos e acompanhem seu andamento.

Além disso, possui uma área administrativa para gerenciar produtos, ingredientes, estoque, pedidos, clientes e relatórios.

### Principais funcionalidades

**Área do Cliente:**
- Visualização do cardápio;
- Consulta de produtos e categorias;
- Adição e remoção de produtos do carrinho;
- Realização de pedidos;
- Escolha entre entrega e retirada;
- Seleção da forma de pagamento;
- Cadastro e acesso de clientes;
- Edição dos dados do perfil;
- Preenchimento automático dos dados no checkout;
- Histórico e acompanhamento de pedidos.

**Área Administrativa:**
- Dashboard com indicadores do restaurante;
- Gerenciamento de produtos e categorias;
- Gerenciamento de clientes;
- Gerenciamento de pedidos;
- Gerenciamento de ingredientes;
- Controle de estoque;
- Movimentações de estoque;
- Baixa automática de ingredientes conforme as fichas técnicas;
- Restauração do estoque em pedidos cancelados, quando aplicável;
- Fichas técnicas dos produtos;
- Cálculo do custo dos ingredientes das receitas;
- Relatórios de vendas, pedidos, produtos e estoque;
- Exportação de relatórios em PDF e CSV.

---

## 👥 Integrantes

- **Ana Karoline da Silva Chagas — N3.L**
- **Alvaro Carvalho Pessoa — N1**

---

## 💻 Tecnologias Utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP 8.5.13 | Linguagem de programação |
| Laravel 13.45.0 | Framework de desenvolvimento web |
| MariaDB 10.11.19 | Banco de dados |
| HTML5 | Estruturação das páginas |
| CSS3 | Estilização |
| JavaScript | Interatividade |
| Blade | Sistema de templates do Laravel |
| Tailwind CSS | Estilização das interfaces |
| Composer | Gerenciamento de dependências PHP |
| Node.js e NPM | Dependências JavaScript |
| Vite | Compilação dos arquivos CSS e JavaScript |
| Git e GitHub | Controle de versão |

---

## ⚙️ Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

- PHP 8.4.1 ou superior;
- Composer;
- Node.js e NPM;
- MariaDB ou MySQL compatível;
- Git;
- Extensões PHP necessárias para o Laravel e para o MariaDB.

O Visual Studio Code é recomendado para editar e visualizar os arquivos.

---

# 🚀 Como Rodar o Projeto

O FoodAVK pode ser executado tanto no Windows quanto no Linux.

## 1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/alvaro-73/FoodAVK.git
```

Entre na pasta:

```bash
cd FoodAVK
```

## 2. Instalar as dependências do PHP

```bash
composer install
```

Esse comando instala as dependências necessárias para o funcionamento do Laravel.

## 3. Instalar as dependências do JavaScript

```bash
npm install
```

Esse comando instala as dependências utilizadas pelo Vite e pelo front-end.

## 4. Configurar o arquivo de ambiente

É necessário criar o arquivo `.env` a partir do modelo `.env.example`.

**Windows (PowerShell):**

```powershell
Copy-Item .env.example .env
```

**Linux:**

```bash
cp .env.example .env
```

## 5. Gerar a chave da aplicação

```bash
php artisan key:generate
```

Esse comando gera a chave de segurança necessária para o Laravel.

## 6. Configurar o banco de dados

O projeto utiliza **MariaDB**, com o banco de dados chamado `foodavk`.

Primeiro, inicie o serviço do MariaDB e crie o banco de dados:

```sql
CREATE DATABASE foodavk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois, abra o arquivo `.env` e configure os dados de conexão:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodavk
DB_USERNAME=root
DB_PASSWORD=
```

Caso seu banco utilize outro usuário ou senha, altere os valores conforme sua configuração.

Em seguida, execute as migrações:

```bash
php artisan migrate
```

Esse comando cria as tabelas necessárias para armazenar as informações do sistema.

## 7. Configurar o armazenamento de imagens

Execute:

```bash
php artisan storage:link
```

Esse comando cria o link simbólico necessário para disponibilizar os arquivos armazenados na pasta pública.

## 8. Compilar os arquivos do projeto

```bash
npm run build
```

Esse comando prepara os arquivos CSS e JavaScript para utilização na aplicação.

## 9. Iniciar o servidor

O Laravel possui um servidor local que pode ser utilizado nos dois sistemas operacionais.

Execute:

```bash
php artisan serve
```

Depois, acesse:

**http://127.0.0.1:8000**

---

# 🪟 Executando no Windows com XAMPP

O projeto também pode ser executado utilizando o XAMPP.

1. Instale o XAMPP com PHP e MariaDB.
2. Coloque a pasta `FoodAVK` dentro de `C:\xampp\htdocs`.
3. Inicie o Apache e o MySQL pelo painel do XAMPP.
4. Crie o banco de dados `foodavk` pelo phpMyAdmin.
5. Configure o arquivo `.env` conforme as informações do banco.
6. Abra o CMD dentro da pasta do projeto.
7. Execute as migrações e a compilação dos arquivos, caso ainda não tenha feito:

```bash
php artisan migrate
npm run build
```

Acesse pelo navegador:

**http://localhost/FoodAVK/public**

---

# 🐧 Executando no Linux (Ubuntu/Debian)

## 1. Atualizar os pacotes

```bash
sudo apt update
sudo apt upgrade -y
```

## 2. Instalar as dependências do sistema

```bash
sudo apt install php php-cli php-mysql php-xml php-mbstring php-curl php-zip php-bcmath php-gd unzip git mariadb-server -y
```

**Observação:** confira se a versão do PHP instalada atende ao requisito do projeto (PHP 8.4.1 ou superior).

Composer e Node.js/NPM também precisam estar instalados. Caso não estejam, instale versões compatíveis seguindo as instruções oficiais:

- Composer: https://getcomposer.org/download/
- Node.js: https://nodejs.org/

## 3. Iniciar o MariaDB

```bash
sudo systemctl enable --now mariadb
```

## 4. Criar o banco de dados

Acesse o MariaDB:

```bash
sudo mariadb
```

Execute:

```sql
CREATE DATABASE foodavk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois:

```sql
CREATE USER 'foodavk'@'localhost' IDENTIFIED BY 'sua_senha';
GRANT ALL PRIVILEGES ON foodavk.* TO 'foodavk'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

No arquivo `.env`, utilize:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodavk
DB_USERNAME=foodavk
DB_PASSWORD=sua_senha
```

Substitua `sua_senha` pela senha definida na criação do usuário.

## 5. Instalar as dependências do projeto

Dentro da pasta FoodAVK:

```bash
composer install
npm install
```

## 6. Configurar a aplicação

```bash
cp .env.example .env
php artisan key:generate
```

Configure o `.env` com os dados do MariaDB e execute:

```bash
php artisan migrate
php artisan storage:link
npm run build
```

## 7. Iniciar o sistema

```bash
php artisan serve
```

Acesse:

**http://127.0.0.1:8000**

---

## 📂 Estrutura do Projeto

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
│   └── seeders/
│
├── public/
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

O sistema possui interfaces específicas para clientes e administradores, facilitando a navegação e a utilização das funcionalidades.

---

## 🎯 Objetivo Final

O objetivo do FoodAVK é oferecer uma solução digital para restaurantes, reunindo funcionalidades de atendimento ao cliente e gerenciamento administrativo em uma única plataforma.

O projeto também proporciona a aplicação prática dos conhecimentos adquiridos durante o curso, envolvendo desenvolvimento web, banco de dados, organização de código e controle de versão com Git e GitHub.

---

**FoodAVK — Tecnologia e praticidade para o seu restaurante! 🍔**
