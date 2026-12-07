# FoodAVK — Sistema de Gerenciamento para Restaurantes

O **FoodAVK** é um sistema web de gerenciamento para restaurantes, desenvolvido para facilitar o controle de produtos, clientes, pedidos, estoque, fichas técnicas e vendas.

A plataforma possui uma área administrativa para gerenciamento do restaurante e uma área destinada aos clientes, com cardápio digital, carrinho e acompanhamento de pedidos.

---

## Funcionalidades implementadas

### Administração

- Dashboard administrativo com indicadores e resumo das vendas.
- Cadastro, edição, ativação e desativação de produtos.
- Gerenciamento de ingredientes.
- Controle de estoque e movimentações.
- Cadastro e gerenciamento de fichas técnicas.
- Cálculo automático do custo dos ingredientes por receita.
- Relatórios de vendas, pedidos, produtos e estoque.
- Exportação de relatórios em PDF e CSV.
- Gerenciamento de pedidos e atualização de seus status.
- Visualização da forma de pagamento informada pelo cliente.

### Pedidos e estoque

- Registro de pedidos realizados pelo cardápio.
- Cadastro de pedidos manualmente pela administração.
- Acompanhamento dos pedidos por status.
- Baixa automática dos ingredientes quando o pedido passa para o status **Em preparação**.
- Verificação de estoque disponível antes da baixa.
- Restauração dos ingredientes quando um pedido com estoque já baixado é cancelado.
- Histórico das movimentações de estoque vinculado aos pedidos.
- Proteção contra exclusão de produtos e ingredientes que possuem vínculos ou histórico.

### Fichas técnicas e custos

- Associação de ingredientes aos produtos.
- Cadastro do custo de compra por quilograma (kg), litro (L) ou unidade (un).
- Conversão automática de kg para g e de L para ml.
- Cálculo do custo individual dos ingredientes utilizados.
- Cálculo do custo total dos ingredientes de cada receita.
- Exibição do custo das receitas na listagem de fichas técnicas.

### Área do cliente

- Cadastro de contas de clientes.
- Login e autenticação.
- Página Minha Conta.
- Edição dos dados do perfil.
- Cardápio digital.
- Carrinho de compras.
- Finalização de pedidos.
- Preenchimento automático dos dados de clientes autenticados.
- Armazenamento do endereço de entrega na conta.
- Escolha entre retirada e entrega.
- Seleção da forma de pagamento: dinheiro, PIX ou cartão.
- Histórico de pedidos da própria conta.
- Visualização dos detalhes dos pedidos.
- Acompanhamento de pedidos.

### Pedidos sem login

O sistema também permite que visitantes realizem pedidos sem criar uma conta.

Os pedidos de visitantes não são associados automaticamente a contas de clientes. O histórico da área do cliente exibe somente os pedidos vinculados à conta autenticada.

---

## Tecnologias utilizadas

- **PHP 8.5**
- **Laravel 13**
- **MySQL / MariaDB**
- **HTML5**
- **CSS3**
- **JavaScript**
- **Tailwind CSS**
- **Node.js**
- **npm**
- **Composer**
- **Git e GitHub**

---

## Requisitos para executar o projeto

Antes de começar, instale:

- XAMPP, com Apache e MySQL/MariaDB.
- PHP 8.5 ou versão compatível com o Laravel 13.
- Composer.
- Node.js e npm.
- Git.

É necessário que as extensões PHP exigidas pelo Laravel e pelas dependências do projeto estejam habilitadas.

---

# Instalação e execução no Windows

## 1. Clonar o repositório

Abra o CMD ou terminal e execute:

```bash
git clone https://github.com/alvaro-73/FoodAVK.git
```

## 2. Entrar na pasta do projeto

```bash
cd FoodAVK
```

Se estiver utilizando o XAMPP, o projeto deve ficar dentro de:

```text
C:\xampp\htdocs\FoodAVK
```

## 3. Instalar as dependências do PHP

Execute:

```bash
composer install
```

Esse comando instala as dependências necessárias do Laravel.

## 4. Configurar o arquivo de ambiente

Crie o arquivo `.env` utilizando o arquivo de exemplo:

```cmd
copy .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

O arquivo `.env` contém as configurações locais do projeto. Não compartilhe esse arquivo nem envie suas credenciais ao GitHub.

## 5. Criar o banco de dados

1. Abra o XAMPP.
2. Inicie o Apache e o MySQL.
3. Acesse o phpMyAdmin:

```text
http://localhost/phpmyadmin
```

4. Crie um banco de dados com o nome:

```text
foodavk
```

Utilize a codificação `utf8mb4_unicode_ci`, se disponível.

## 6. Configurar a conexão com o banco

Abra o arquivo `.env` e configure:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodavk
DB_USERNAME=root
DB_PASSWORD=
```

Caso seu MySQL utilize outra senha ou usuário, ajuste os valores conforme sua instalação.

## 7. Executar as migrations

Com o banco de dados criado e configurado, execute:

```bash
php artisan migrate
```

Esse comando cria as tabelas necessárias para o funcionamento do sistema, incluindo as estruturas de usuários, clientes, produtos, pedidos, ingredientes, estoque e fichas técnicas.

**Importante:** se o banco já possuir dados, não utilize `php artisan migrate:fresh`, pois esse comando apaga as tabelas e os dados existentes.

## 8. Instalar as dependências do frontend

Execute:

```bash
npm install
```

Depois, gere os arquivos de frontend:

```bash
npm run build
```

O comando de build prepara os arquivos CSS e JavaScript utilizados pela aplicação.

## 9. Criar o link de armazenamento

Para permitir a exibição de imagens armazenadas no disco público, execute:

```bash
php artisan storage:link
```

Esse comando cria o link entre `storage/app/public` e `public/storage`.

## 10. Executar o sistema

Abra o XAMPP e verifique se os serviços Apache e MySQL estão iniciados.

Acesse o sistema pelo navegador:

```text
http://localhost/FoodAVK/public
```

**Não é necessário executar `php artisan serve` quando estiver utilizando o Apache do XAMPP.**

---

# Executando o projeto novamente

Depois que o projeto estiver instalado, para utilizá-lo novamente basta:

1. Abrir o XAMPP.
2. Iniciar Apache e MySQL.
3. Verificar se o banco `foodavk` está disponível.
4. Abrir o navegador.
5. Acessar:

```text
http://localhost/FoodAVK/public
```

Não é necessário executar novamente `composer install`, `npm install` ou as migrations a cada inicialização.

---

# Comandos úteis

| Comando | Finalidade |
|---|---|
| `composer install` | Instala dependências PHP |
| `npm install` | Instala dependências frontend |
| `npm run build` | Gera os arquivos de frontend |
| `php artisan migrate` | Executa migrations pendentes |
| `php artisan migrate:status` | Consulta o estado das migrations |
| `php artisan storage:link` | Cria o link de armazenamento |
| `php artisan route:list` | Lista as rotas da aplicação |
| `php artisan optimize:clear` | Limpa os caches do Laravel |
| `php artisan cache:clear` | Limpa o cache da aplicação |
| `php artisan config:clear` | Limpa o cache de configuração |

---

# Estrutura do projeto

```text
FoodAVK/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       └── Cliente/
│   └── Models/
│
├── bootstrap/
│
├── config/
│
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
│   ├── css/
│   ├── images/
│   ├── build/
│   └── index.php
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/
│       ├── cliente/
│       ├── cardapio/
│       └── layouts/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│
├── .env
├── .env.example
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

---

# Banco de dados

O sistema utiliza o banco de dados `foodavk`, com tabelas gerenciadas por migrations do Laravel.

Entre as principais estruturas estão:

- Usuários e autenticação.
- Clientes.
- Produtos.
- Ingredientes.
- Fichas técnicas e relacionamento entre produtos e ingredientes.
- Pedidos.
- Itens dos pedidos.
- Movimentações de estoque.

As migrations permitem criar e atualizar a estrutura do banco de maneira organizada.

---

# Observações importantes

- O sistema permite pedidos com ou sem autenticação.
- Os pedidos de clientes autenticados ficam vinculados às suas respectivas contas.
- A baixa automática de ingredientes depende da configuração das fichas técnicas.
- As quantidades das fichas técnicas devem utilizar a mesma unidade cadastrada para o estoque do ingrediente.
- As formas de pagamento disponíveis são registradas no pedido, mas ainda não representam uma integração com serviços de pagamento online.
- O custo calculado nas fichas técnicas considera os ingredientes cadastrados, não incluindo automaticamente despesas como energia, mão de obra, embalagens ou outros custos operacionais.
- Para executar o projeto em outro computador, é necessário configurar o `.env` e criar o banco de dados local.

---

# Repositório

GitHub: https://github.com/alvaro-73/FoodAVK

---

# Equipe

Projeto desenvolvido em colaboração por **Álvaro e Karol**.

---

**FoodAVK — Sistema de Gerenciamento para Restaurantes.**
