# Portal de Consulta Processual

A proposta é criar uma aplicação para consultar processos, acompanhar suas movimentações e visualizar informações importantes de forma simples e organizada.

## Tecnologias

- PHP 8.2
- Symfony 7.4
- Twig
- Bootstrap 5
- JavaScript
- Stimulus
- Doctrine ORM
- MySQL 8
- Composer
- AssetMapper e Importmap

## O que precisa para rodar

Antes de começar, é necessário ter instalado:

- PHP 8.2 ou superior
- Composer 2
- MySQL 8
- Git

Não é necessário instalar Node.js ou NPM.

## Instalação

### 1. Baixar o projeto

```bash
git clone https://github.com/williamsilva95/portal-juridico.git
cd portal-juridico
```

### 2. Instalar as dependências

```bash
composer install
```

### 3. Configurar o banco de dados

Crie uma cópia do arquivo de exemplo:

No PowerShell:

```powershell
Copy-Item .env.example .env.local
```

Abra o `.env.local` e ajuste a conexão com o MySQL:

```dotenv
APP_ENV=dev
APP_SECRET=defina_uma_chave_local

DATABASE_URL="mysql://USUARIO:SENHA@127.0.0.1:3306/portal_juridico?serverVersion=8.0.46&charset=utf8mb4"
```

Altere usuário, senha e porta de acordo com a configuração do seu banco.

### 4. Criar o banco

```bash
php bin/console doctrine:database:create
```

### 5. Criar as tabelas

```bash
php bin/console doctrine:migrations:migrate
```

Confirme a execução quando solicitado.

### 6. Inserir os dados de exemplo

```bash
php bin/console doctrine:fixtures:load
```

Esse comando carrega os dados utilizados para testar a aplicação. Ele limpa os registros existentes no banco selecionado antes de inserir as fixtures.

### 7. Iniciar o servidor

```bash
php -S 127.0.0.1:8000 -t public public/index.php
```

Depois, acesse [http://127.0.0.1:8000/processos](http://127.0.0.1:8000/processos) pelo navegador.

## Funcionalidades

- Busca de processos por número ou nome da parte.
- Filtro por situação processual.
- Combinação de filtros.
- Ordenação dos resultados.
- Visualização dos detalhes em um painel lateral.
- Consulta das partes envolvidas e do histórico de movimentações.
- Indicadores com a quantidade de processos por situação.
- Adição e remoção de processos favoritos.
- Interface adaptada para desktop, tablet e celular.

As consultas e atualizações dos resultados são feitas sem precisar recarregar a página inteira.

## Organização do projeto

O projeto segue a estrutura do Symfony, separando as responsabilidades entre controllers, entidades, repositories e templates.

```text
assets/
  controllers/
  styles/

config/
migrations/
public/
src/
  Controller/
  DataFixtures/
  Entity/
  Repository/
templates/
  components/
  processo/
```

Também foram criados componentes Twig para elementos utilizados em diferentes partes da aplicação:

- Badge de situação.
- Campo de filtro.
- Card indicador.
- Item de resultado.

O objetivo foi evitar repetição de código e manter os elementos da interface consistentes.

## Alguns detalhes da implementação

O Stimulus é responsável pelas interações da página e pelas requisições feitas ao servidor. O painel de detalhes utiliza o Offcanvas do Bootstrap.

Os favoritos são salvos no LocalStorage do navegador. Dessa forma, não é necessário criar uma estrutura de usuários ou adicionar essa funcionalidade ao banco de dados.

As migrations cuidam da criação e atualização das tabelas, enquanto as fixtures inserem os dados fictícios para testar as funcionalidades.

## Testando a aplicação

O projeto já possui dados de exemplo para facilitar os testes.

Algumas situações que podem ser verificadas:

- **Busca sem resultados:** pesquise um número de processo ou nome que não esteja cadastrado.
- **Favoritos vazios:** acesse a página de favoritos sem adicionar nenhum processo.
- **Erro na requisição:** interrompa o servidor e tente realizar uma nova consulta para visualizar o tratamento de erro da interface.

As fixtures criam 12 processos fictícios, com partes, situações diferentes e movimentações.

## Observações

Este projeto foi desenvolvido para fins de demonstração. Os processos e as informações cadastradas são fictícios.

A aplicação não possui autenticação, integração com sistemas judiciais externos ou sincronização de favoritos entre dispositivos.