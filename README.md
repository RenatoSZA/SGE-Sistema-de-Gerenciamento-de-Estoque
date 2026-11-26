# SGE - Sistema de Gerenciamento de Estoque

## Descrição
O Sistema de Gerenciamento de Estoque foi desenvolvido para auxiliar empresas no controle de produtos, entradas, saídas e organização do estoque de forma prática e eficiente. O sistema permite acompanhar a quantidade disponível de cada item, registrar movimentações e gerar maior controle sobre os produtos armazenados.

## Funcionalidades
- Cadastro de produtos
- Atualização de estoque
- Registro de entradas e saídas
- Consulta de produtos
- Controle de quantidade disponível
- Exclusão e edição de produtos
- Relatórios básicos de movimentação

## Tecnologias Utilizadas
- HTML / Blade
- CSS / Tailwind CSS / Vite
- JavaScript
- PHP 8.2+ / Laravel 12
- Livewire
- MySQL / SQLite

---

## ⚡ Como Executar via Script

O projeto possui automação completa via scripts para preparar todo o ambiente e iniciar a aplicação em computadores Windows sem ferramentas de desenvolvimento pré-instaladas.

### Arquivos de Automação

| Arquivo | Finalidade |
| :--- | :--- |
| **`instalar.bat`** | Ponto de entrada de 1 clique. Bypassa restrições do PowerShell e solicita permissão de Administrador quando necessário. |
| **`setup.ps1`** | Script PowerShell responsável por preparar dependências, compilar assets, configurar banco e iniciar o sistema. |
| **`iniciar.bat`** | Inicializador rápido para o dia a dia após a primeira configuração (não reexecuta o setup, apenas sobe o servidor e abre o navegador). |

### Passo a Passo para a Primeira Execução

1. **Baixar ou clonar o projeto** para qualquer pasta da máquina.
2. Dê **2 cliques no arquivo `instalar.bat`**.
3. Se o Windows exibir a janela de Controle de Conta de Usuário (UAC), clique em **Sim** (necessário para o `winget` instalar os softwares no sistema).
4. O script executará automaticamente todas as etapas:
   - **Instalação de Dependências de Sistema:** Verifica e instala silenciosamente via `winget`:
     - **Git**
     - **PHP 8.3**
     - **Composer**
     - **Node.js LTS** (com NPM)
   - **Configuração do PHP (`php.ini`):** Habilita as extensões necessárias para o Laravel (`pdo_mysql`, `pdo_sqlite`, `sqlite3`, `curl`, `fileinfo`, `mbstring`, `openssl`, `zip`).
   - **Variáveis de Ambiente (`.env`):** Gera o arquivo `.env` a partir do `.env.example` e cria a chave de segurança (`APP_KEY`).
   - **Dependências do Projeto:** Executa `composer install` e `npm install`.
   - **Compilação de Assets:** Roda `npm run build` para gerar o CSS e JS via Vite.
   - **Banco de Dados Inteligente:**
     - Tenta se conectar ao MySQL local (`127.0.0.1:3306`).
     - Se o MySQL não estiver instalado ou em execução, o script **alterna automaticamente para SQLite**, criando o arquivo `database.sqlite` sem necessidade de configurações extras.
   - **Migrações e Seeds:** Cria as tabelas do banco e popula dados de demonstração através do `DashboardSeeder`.
5. Ao concluir, o navegador padrão será aberto em **[http://127.0.0.1:8000](http://127.0.0.1:8000)**.

### Execução Diária (Após já instalado)
Nas próximas vezes que quiser usar o sistema, não é necessário rodar o instalador novamente:
- Basta dar **2 cliques em `iniciar.bat`**.
- O navegador abrirá automaticamente em `http://127.0.0.1:8000` e o terminal manterá o servidor rodando.
- Para encerrar o servidor, feche a janela ou pressione `CTRL + C`.

---

## 🐳 Como Executar via Docker em Qualquer Máquina (Recomendado)

O **SGE** está totalmente conteinerizado com **PHP 8.3-FPM**, **Nginx**, **Node.js 20 (Vite Build)**, **Worker de Filas** e **MySQL 8.0**. Siga as instruções abaixo para instalar, inicializar e utilizar o sistema em qualquer computador (**Windows, Linux ou macOS**) sem precisar instalar PHP, Composer, Node.js ou MySQL manualmente.

### Passo 1: Instale os Pré-requisitos
1. **Baixe e instale o Docker Desktop** (para Windows ou macOS) em [docker.com/products/docker-desktop](https://www.docker.com/products/docker-desktop/) ou instale o **Docker Engine + Docker Compose** (caso utilize Linux).
2. **Inicie o Docker Desktop** e aguarde até que o serviço indique que está em execução (*"Engine running"*).
3. **Instale o Git** ([git-scm.com](https://git-scm.com/)), caso deseje clonar o repositório via terminal (ou baixe o arquivo `.zip` diretamente do GitHub).

### Passo 2: Obtenha os Arquivos do Projeto
1. **Abra o terminal** (PowerShell, CMD ou Bash) na pasta onde deseja salvar o projeto.
2. **Clone o repositório** executando o comando abaixo (ou extraia o arquivo `.zip` baixado):
   ```bash
   git clone https://github.com/RenatoSZA/SGE-Sistema-de-Gerenciamento-de-Estoque.git
   ```
3. **Acesse a pasta raiz do projeto** (onde está localizado o arquivo `docker-compose.yml`):
   ```bash
   cd SGE-Sistema-de-Gerenciamento-de-Estoque
   ```

### Passo 3: Inicie o Sistema

Escolha **uma** das duas opções abaixo de acordo com o seu sistema operacional:

#### Opção A — No Windows (Modo Rápido de 1 Clique)
1. **Localize o arquivo `iniciar-docker.bat`** na pasta raiz do projeto.
2. **Dê um duplo clique** sobre `iniciar-docker.bat`.
3. **Aguarde** enquanto o script constrói as imagens, sobe os contêineres, prepara o banco de dados e abre automaticamente o navegador em **[http://localhost:8000](http://localhost:8000)**.

#### Opção B — Em Qualquer Sistema (Via Terminal: Windows / Linux / macOS)
1. **Execute o comando de construção e inicialização** na raiz do projeto:
   ```bash
   docker compose up -d --build
   ```
2. **Acompanhe o progresso da configuração automática** (criação das tabelas e população inicial de produtos e usuários):
   ```bash
   docker compose logs -f app
   ```
3. **Aguarde** até visualizar no terminal a mensagem de confirmação:
   ```text
   SGE Pronto! Servidor disponivel em :8000
   ```
4. **Pressione `CTRL + C`** para sair da visualização de logs (os contêineres continuarão rodando em segundo plano).

### Passo 4: Acesse e Teste a Aplicação
1. **Abra o navegador** e acesse: **[http://localhost:8000](http://localhost:8000)**
2. **Faça login** utilizando uma das credenciais padrão criadas automaticamente pelo `DashboardSeeder`:
   - **Perfil Gerente:** Matrícula `G20260001` | Senha: `password`
   - **Perfil Funcionário:** Matrícula `F20260002` | Senha: `password`

### Passo 5: Gerencie ou Encerre os Contêineres
Utilize os comandos abaixo na raiz do projeto para gerenciar o ciclo de vida do sistema no dia a dia:

| Ação Desejada | Comando |
| :--- | :--- |
| **Desligar o sistema** *(mantendo todos os produtos e movimentações salvos)* | `docker compose down` |
| **Ligar novamente no dia a dia** *(sem precisar reconstruir a imagem)* | `docker compose up -d` *(ou 2 cliques em `iniciar-docker.bat`)* |
| **Resetar o banco de fábrica** *(apaga o volume de dados e recria tudo do zero)* | `docker compose down -v && docker compose up -d` |
| **Executar comandos do Artisan** *(ex.: recriar migrações e seeds)* | `docker compose exec app php artisan migrate:fresh --seed --seeder=DashboardSeeder` |
| **Modo Desenvolvimento (Hot-Reload)** *(edição PHP/Blade ao vivo + Vite HMR em `:5173`)* | `docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d` |

---

## 🚀 Como Executar Manualmente (Ambiente já configurado / Linux / macOS)

### Pré-requisitos
Certifique-se de ter instalado no computador:
- **PHP** (versão 8.2 ou superior — ex.: via XAMPP, Laragon ou instalação direta)
- **Composer** (gerenciador de dependências do PHP)
- **Node.js** e **NPM** (para compilar os arquivos do frontend com Vite/Tailwind)
- **Git**

### Passo a Passo

#### 1. Clonar o repositório e entrar na pasta do sistema
```bash
git clone https://github.com/RenatoSZA/SGE-Sistema-de-Gerenciamento-de-Estoque.git
cd SGE-Sistema-de-Gerenciamento-de-Estoque/SGE
```

#### 2. Instalar as dependências do PHP e do Node.js
```bash
composer install
npm install
```

#### 3. Configurar o arquivo de ambiente (`.env`)
Copie o arquivo `.env.example` para `.env` e gere a chave de criptografia da aplicação:
```bash
# No Windows (CMD / PowerShell):
copy .env.example .env

# No Linux / macOS:
cp .env.example .env

php artisan key:generate
```

#### 4. Configurar o Banco de Dados
Por padrão, o projeto está configurado no `.env.example` para utilizar **SQLite** (dispensa servidor MySQL):
```bash
# No Windows (PowerShell):
New-Item -ItemType File -Path database/database.sqlite -Force

# No Linux / macOS:
touch database/database.sqlite
```
> **Opcional (MySQL / MariaDB via XAMPP):** Caso prefira usar MySQL, altere `DB_CONNECTION=mysql` no `.env` e descomente/configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD`.

Em seguida, execute as migrações e popule o banco com os dados iniciais:
```bash
php artisan migrate
php artisan db:seed --class=DashboardSeeder
```

#### 5. Compilar o Frontend e Iniciar o Servidor
Compile os ativos visuais (Tailwind CSS / Vite) e inicie o servidor do Laravel:
```bash
npm run build
php artisan serve
```
*(Opcionalmente, durante o desenvolvimento, você pode rodar `npm run dev` em um terminal separado junto com `php artisan serve`).*

Acesse no navegador: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 🔑 Credenciais de Teste
O login utiliza **Matrícula** (formato `A`, `G` ou `F` seguido de 8 números) e **Senha**:

| Perfil | Matrícula | Senha |
| :--- | :--- | :--- |
| **Gerente** (criado pelo `DashboardSeeder`) | `G20260001` | `password` |
| **Funcionário** (criado pelo `DashboardSeeder`) | `F20260002` | `password` |

*(Novos funcionários cadastrados pelo sistema recebem a senha padrão `Mudar@123`).*

---

## GitHub da Equipe
 - https://github.com/RenatoSZA
 - https://github.com/Daphinne
 - https://github.com/alineaguiargondim
 - https://github.com/gabryel544
 - https://github.com/dassa0
 - https://github.com/Maria-Santa22
