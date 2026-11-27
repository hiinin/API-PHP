# API-PHP — Sistema de Gestão de Biblioteca (PHP 8.3 + Laravel 11 + Docker)

API RESTful desenvolvida do zero em **PHP 8.3** com **Laravel 11**, **Nginx** e **MySQL 8.0** containerizados via **Docker Compose**.

Este repositório foi construído seguindo **boas práticas de engenharia de software (PSR-12, tipagem estrita, Arquitetura em 3 Camadas e Transações ACID)** e está **amplamente comentado** para servir como **Guia de Estudo de Back-End PHP/Laravel** para quem deseja refazer o projeto do zero entendendo o *como* e o *porquê* de cada processo.

---

## 1. Guia de Estudo: Entendendo a Arquitetura e o Fluxo de uma Requisição

Quando um cliente (Postman, Insomnia, Front-end ou Mobile) faz uma chamada para a nossa API, ela percorre um caminho bem definido. Entender esse ciclo de vida é o segredo para dominar o Laravel:

```
[Cliente HTTP]
      │  (Envia JSON + Header Authorization: Bearer token-123)
      ▼
1. [Routes] (routes/api.php)
      │  Identifica qual URL e verbo HTTP foram chamados (ex: POST /livros)
      ▼
2. [Middleware] (app/Http/Middleware/BearerTokenMiddleware.php)
      │  "O Porteiro": Verifica se o cabeçalho Authorization é "Bearer token-123".
      │  -> Se não for: barra na hora e devolve HTTP 401 Unauthorized.
      ▼
3. [FormRequest] (app/Http/Requests/*Request.php)
      │  "O Inspetor": Valida todos os campos do JSON recebido (tipos, tamanhos, FKs).
      │  -> Se algo estiver inválido: interrompe e devolve HTTP 422 Unprocessable Entity.
      ▼
4. [Controller] (app/Http/Controllers/*Controller.php) — CAMADA 1
      │  "O Recepcionista": Recebe apenas os dados já limpos e validados e chama o Service.
      │  Não faz SQL nem regra de negócio pesada aqui!
      ▼
5. [Service] (app/Services/*Service.php) — CAMADA 2
      │  "O Cérebro": Executa a regra de negócio, abre Transações no banco (DB::transaction),
      │  aplica filtros, paginação e coordena os relacionamentos.
      ▼
6. [Model] (app/Models/*.php) — CAMADA 3
      │  "O Tradutor do Banco (Eloquent ORM)": Representa cada tabela no singular em português
      │  (livro, editora, autor, usuario, livro_autor, avaliacao) e executa as queries no MySQL.
```

### Por que dividir em 3 camadas (`Controller <=> Service <=> Model`)?
1. **Simplicidade e Organização (Single Responsibility Principle):** Cada arquivo tem uma única responsabilidade clara. Se der erro de validação, você olha o `Request`. Se der erro na regra de vínculo de autores, você olha o `LivroService`. Se precisar mudar uma coluna, você olha o `Model` e a `Migration`.
2. **Transações e Atomicidade (`DB::transaction`):** Quando criamos um livro e vinculamos autores ao mesmo tempo (`POST /livros`), estamos gravando em **duas tabelas** (`livro` e `livro_autor`). O `LivroService` envolve tudo em `DB::transaction(...)`: ou **tudo** é salvo com sucesso (`COMMIT`), ou se der qualquer falha no meio do caminho, **nada** é salvo (`ROLLBACK`).
3. **Segurança por Padrão:** No model `Usuario`, configuramos `protected $hidden = ['senha'];`. Assim, é impossível vazar a senha em qualquer endpoint da API.

---

## 2. Estrutura de Pastas do Projeto

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Camada 1: Recebe HTTP e retorna JSON (Status 200 OK)
│   │   │   ├── AutorController.php
│   │   │   ├── AvaliacaoController.php
│   │   │   ├── EditoraController.php
│   │   │   ├── LivroController.php
│   │   │   └── UsuarioController.php
│   │   ├── Middleware/
│   │   │   └── BearerTokenMiddleware.php  # Exige "Authorization: Bearer token-123" (HTTP 401)
│   │   └── Requests/             # Validação de Payloads (Retorna HTTP 422 automático)
│   │       ├── ApiFormRequest.php
│   │       ├── AutorRequest.php
│   │       ├── AvaliacaoRequest.php
│   │       ├── EditoraRequest.php
│   │       ├── LivroAutoresRequest.php
│   │       ├── LivroRequest.php
│   │       └── UsuarioRequest.php
│   ├── Models/                   # Camada 3: Mapeamento Eloquent (singular, snake_case)
│   │   ├── Autor.php
│   │   ├── Avaliacao.php
│   │   ├── Editora.php
│   │   ├── Livro.php
│   │   ├── LivroAutor.php
│   │   └── Usuario.php
│   └── Services/                 # Camada 2: Regras de negócio, Paginação e Transactions
│       ├── AutorService.php
│       ├── AvaliacaoService.php
│       ├── EditoraService.php
│       ├── LivroService.php
│       └── UsuarioService.php
├── database/
│   ├── migrations/               # Versionamento das 6 tabelas em português com FKs
│   └── seeders/
│       └── DatabaseSeeder.php    # Dados iniciais para teste rápido
├── docker/
│   ├── nginx/default.conf        # Configuração do Nginx (localhost e biblioteca.api)
│   └── php/Dockerfile            # Imagem PHP 8.3-FPM com extensões MySQL e Composer
├── routes/
│   └── api.php                   # Declaração de todas as rotas da API
├── tests/
│   └── Feature/
│       └── BibliotecaApiTest.php # Testes automatizados cobrindo todos os requisitos
├── docker-compose.yml            # Orquestração dos containers (app, nginx, db)
└── dump.sql                      # Dump SQL completo da estrutura (MySQL 8.0)
```

---

## 3. Passo a Passo para Executar o Projeto com Docker

### Pré-requisitos
- **Docker** e **Docker Compose** instalados.

### Passo 1: Clonar o repositório e configurar o `.env`
```bash
git clone https://github.com/hiinin/API-PHP.git
cd API-PHP
cp .env.example .env
```

> **Nota sobre o `.env.example`:** Ele já vem pré-configurado para conectar no container MySQL 8.0 (`DB_HOST=db`, `DB_DATABASE=biblioteca`, `DB_USERNAME=root`, `DB_PASSWORD=root`, `DB_COLLATION=utf8mb4_general_ci`).

### Passo 2: Subir os containers (PHP 8.3 + Nginx + MySQL 8.0)
```bash
docker compose up -d --build
```

### Passo 3: Instalar dependências, gerar chave e rodar as Migrations
Execute os comandos abaixo dentro do container `biblioteca_app`:
```bash
docker exec -it biblioteca_app composer install
docker exec -it biblioteca_app php artisan key:generate
docker exec -it biblioteca_app php artisan migrate --seed
```
*(O `--seed` é opcional e cria uma editora, autores, um livro, um usuário e uma avaliação de exemplo).*

### Passo 4: Acessar a API
A API estará disponível imediatamente em:
- `http://localhost`
- Ou em `http://biblioteca.api` (caso adicione `127.0.0.1 biblioteca.api` no arquivo `hosts` do seu sistema operacional).

---

## 4. Como Rodar os Testes Automatizados

O projeto inclui uma suíte de testes automatizados (`tests/Feature/BibliotecaApiTest.php`) que verifica autenticação 401, validação 422, ocultação de senha, transações de vínculo de autores e filtros:

```bash
# Via Docker:
docker exec -it biblioteca_app php artisan test

# Ou localmente (se tiver PHP + Composer na máquina):
php artisan test
```

---

## 5. Documentação e Exemplos de Requisições das Rotas

> **IMPORTANTE:** Todas as rotas exigem o cabeçalho:
> ```http
> Authorization: Bearer token-123
> Accept: application/json
> Content-Type: application/json
> ```
> Se o cabeçalho `Authorization` estiver ausente ou incorreto, a API retornará **HTTP 401 Unauthorized**.

### 5.1. Editoras (`/editoras`)
- **Listar (Paginado + Busca):** `GET /editoras?page=1&per_page=15&search=Companhia`
- **Consultar por ID:** `GET /editoras/{id}`
- **Criar ou Editar:** `POST /editoras/{id?}`
  ```json
  {
    "nome": "Companhia das Letras",
    "descricao": "Editora brasileira de literatura"
  }
  ```
- **Deletar (Exclusão Física):** `DELETE /editoras/{id}` -> Retorna `{"total_deletados": 1}`

### 5.2. Autores (`/autores`)
- **Listar (Paginado + Busca):** `GET /autores?page=1&per_page=15&search=Machado`
- **Consultar por ID:** `GET /autores/{id}`
- **Criar ou Editar:** `POST /autores/{id?}`
  ```json
  {
    "nome": "Machado de Assis",
    "data_nascimento": "1839-06-21",
    "biografia": "Fundador da Academia Brasileira de Letras"
  }
  ```
- **Deletar:** `DELETE /autores/{id}` -> Retorna `{"total_deletados": 1}`

### 5.3. Livros (`/livros`)
- **Listar (com Editora e Autores, ordenado por `titulo` ASC):** `GET /livros?page=1&per_page=15&search=Dom`
- **Consultar por ID (com Editora e Autores):** `GET /livros/{id}`
- **Criar ou Editar (com vínculo opcional de autores via Transaction):** `POST /livros/{id?}`
  ```json
  {
    "editora_id": 1,
    "titulo": "Dom Casmurro",
    "data_publicacao": "1899-01-01",
    "sinopse": "Romance clássico da literatura brasileira",
    "autores": [1, 2]
  }
  ```
- **Deletar:** `DELETE /livros/{id}` -> Retorna `{"total_deletados": 1}`
- **Vincular Autores em Lote:** `POST /livros/{id}/autores`
  ```json
  {
    "autores": [1, 2]
  }
  ```
  *(Se algum autor informado já estiver vinculado ao livro, a transação é abortada e retorna HTTP 422).*
- **Desvincular Autores em Lote:** `DELETE /livros/{id}/autores`
  ```json
  {
    "autores": [1, 2]
  }
  ```

### 5.4. Usuários (`/usuarios`)
- **Listar (Ordenado por `nome` ASC, sem jamais expor `senha`):** `GET /usuarios?page=1&per_page=15&search=Maria`
- **Consultar por ID (ocultando `senha`):** `GET /usuarios/{id}`
- **Criar ou Editar (`email` único, `senha` de 6 a 20 caracteres sem hash):** `POST /usuarios/{id?}`
  ```json
  {
    "nome": "Maria Leitora",
    "email": "maria@biblioteca.api",
    "senha": "minhasenha123"
  }
  ```
- **Deletar:** `DELETE /usuarios/{id}` -> Retorna `{"total_deletados": 1}`

### 5.5. Avaliações (`/avaliacoes`)
- **Listar (Ordenado por `criado_em` DESC, com Usuário e Livro e filtros opcionais):**
  `GET /avaliacoes?page=1&per_page=15&usuario_id=1&livro_id=1&nota=5`
- **Consultar por ID (com relacionamentos):** `GET /avaliacoes/{id}`
- **Criar ou Editar (`nota` obrigatória de 1 a 5):** `POST /avaliacoes/{id?}`
  ```json
  {
    "usuario_id": 1,
    "livro_id": 1,
    "nota": 5,
    "descricao": "Leitura excelente!"
  }
  ```
- **Deletar:** `DELETE /avaliacoes/{id}` -> Retorna `{"total_deletados": 1}`

---

## 6. Roteiro para Você Refazer o Projeto do Zero (Para Estudo)

Quando você for recriar este projeto sozinho para treinar, siga exatamente esta ordem lógica (a mesma do histórico de commits deste Git):

1. **Ambiente (`docker-compose.yml` + `docker/`):** Crie os containers do PHP 8.3-FPM, Nginx e MySQL 8.0 com banco `biblioteca` e collation `utf8mb4_general_ci`.
2. **Banco de Dados (`database/migrations/`):** Crie as tabelas na ordem das dependências de Chave Estrangeira: primeiro as tabelas independentes (`editora`, `autor`, `usuario`), depois `livro` (que depende de `editora`), depois `livro_autor` (que depende de `livro` e `autor`) e por fim `avaliacao` (que depende de `usuario` e `livro`).
3. **Models (`app/Models/`):** Configure `$table` no singular, `CREATED_AT = 'criado_em'`, `UPDATED_AT = 'atualizado_em'`, `$fillable`, `$hidden = ['senha']` no `Usuario` e os métodos de relacionamento (`belongsTo`, `hasMany`, `belongsToMany`).
4. **Segurança e Validação (`Middleware` e `FormRequests`):** Crie o `BearerTokenMiddleware` para validar o token fixo (`Bearer token-123`) e os `FormRequests` para devolver HTTP 422 automaticamente quando os dados estiverem incorretos.
5. **Regras de Negócio (`app/Services/`):** Crie um Service para cada entidade usando `DB::transaction()` nas operações de escrita e `paginate()` nas listagens.
6. **Controllers e Rotas (`app/Http/Controllers/` e `routes/api.php`):** Conecte as URLs aos Controllers injetando os Services no construtor (`__construct(private readonly LivroService $livroService)`).
7. **Testes (`tests/Feature/BibliotecaApiTest.php`):** Escreva testes com `php artisan test` para garantir que todos os status HTTP (200, 401, 404, 422) estão funcionando.
