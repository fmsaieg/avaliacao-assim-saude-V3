# Avaliação Desenvolvedor Assim Saúde v3.0

Sistema web para cadastro de cargos, cadastro de funcionários e relatórios, desenvolvido em PHP com MVC simples, MySQL e Docker.

<h2 id="visao-rapida" style="color:#60a5fa;">Visão rápida</h2>

| Tecnologia | Versão | Status |
| --- | --- | --- |
| PHP | 8.2 | 🟪 Backend |
| MySQL | 8.0 | 🟦 Banco |
| Docker Compose | Atual | 🟩 Infra |
| Arquitetura MVC | Sem framework | 🟨 Estrutura |

`Legenda:` 🟪 PHP · 🟦 MySQL · 🟩 Docker · 🟨 MVC

<h2 id="sumario" style="color:#60a5fa;">Sumário</h2>

- [🧰 Ferramentas utilizadas](#ferramentas-utilizadas)
- [✅ Funcionalidades](#funcionalidades)
- [🐳 Como rodar localmente com Docker](#como-rodar-localmente-com-docker)
- [🖥️ Como rodar sem Docker](#como-rodar-sem-docker)
- [🗂️ Estrutura do projeto](#estrutura-do-projeto)

<h2 id="ferramentas-utilizadas" style="color:#60a5fa;">Ferramentas utilizadas</h2>

- PHP 8.2
- MySQL 8.0
- HTML, CSS e JavaScript
- PDO para acesso ao banco de dados
- Docker e Docker Compose
- Arquitetura MVC sem framework

<h2 id="funcionalidades" style="color:#60a5fa;">Funcionalidades</h2>

- Tela principal com opções de Cadastro e Relatório
- Tela de Cadastro com escolha entre Cargo e Funcionário
- Cadastro de cargos com pesquisa por nome, inclusão, alteração e exclusão
- Cadastro de funcionários com pesquisa por nome e/ou CPF, inclusão, alteração e exclusão
- Campo de cargo em `select` carregado a partir dos cargos cadastrados
- Relatório com nome, telefone, cargo e salário dos funcionários
- Filtro do relatório por nome e/ou cargo
- Validação de CPF
- Bloqueio de CPF duplicado
- Validação de data de nascimento, exigindo idade mínima de 15 anos
- Autocomplete de endereço pelo CEP usando ViaCEP

<h2 id="como-rodar-localmente-com-docker" style="color:#60a5fa;">Como rodar localmente com Docker</h2>

> [!IMPORTANT]
> Pré-requisitos:
>
> - Docker instalado
> - Docker Compose instalado

### Passo a passo

1. Clone o repositório:

```bash
git clone https://github.com/fmsaieg/avaliacao-assim-saude-V3.git
cd avaliacao-assim-saude-V3
```

2. Suba os containers:

```bash
docker compose up -d --build
```

3. Acesse o sistema no navegador:

```text
http://localhost:8080
```

4. O banco MySQL será criado automaticamente com as tabelas necessárias, cargos iniciais e dois funcionários de exemplo.

> [!TIP]
> Dados de conexão do MySQL no Docker:
>
> ```text
> Host local: 127.0.0.1
> Porta: 3307
> Banco: assim_saude
> Usuário: assim
> Senha: assim123
> Senha root: root123
> ```

Caso tenha rodado o projeto antes e queira recriar o banco com os dados iniciais do arquivo `database/init.sql`, execute:

```bash
docker compose down -v
docker compose up -d --build
```

<h2 id="como-rodar-sem-docker" style="color:#60a5fa;">Como rodar sem Docker</h2>

> [!IMPORTANT]
> Pré-requisitos:
>
> - PHP 8.2 ou superior com extensão `pdo_mysql`
> - MySQL 8.0 ou superior
> - Servidor local apontando para a pasta `public`

### Passo a passo

1. Crie o banco e as tabelas executando o arquivo:

```bash
database/init.sql
```

2. Configure as variáveis de ambiente do servidor PHP:

```text
DB_HOST=127.0.0.1
DB_DATABASE=assim_saude
DB_USERNAME=root
DB_PASSWORD=sua_senha_ou_deixe_vazio_se_o_root_nao_tiver_senha
```

3. Rode o servidor embutido do PHP a partir da raiz do projeto:

```bash
php -S localhost:8080 -t public
```

4. Acesse:

```text
http://localhost:8080
```

<h2 id="estrutura-do-projeto" style="color:#60a5fa;">Estrutura do projeto</h2>

```text
app/
  Controllers/
  Core/
  Models/
  Views/
public/
  assets/
  index.php
database/
  init.sql
docker/
  apache.conf
Dockerfile
docker-compose.yml
```
