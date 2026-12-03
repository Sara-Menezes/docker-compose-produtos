# Cadastro de Produtos - Docker Compose

## Descricao
Sistema simples de cadastro e listagem de produtos, dividido em tres
conteineres: frontend, backend (API REST) e banco de dados.

Funcionalidades:
- Listar produtos cadastrados
- Cadastrar novo produto (nome e preco)

## Tecnologias
- Frontend: HTML, CSS e JavaScript servidos pelo Nginx
- Backend: PHP 8.2 + Apache (API REST)
- Banco de dados: MySQL 8.0 (com volume persistente)

## Como executar
Pre-requisito: Docker e Docker Compose instalados.

```
git clone https://github.com/Sara-Menezes/docker-compose-produtos.git
cd projeto-docker
docker compose up --build
```

Para parar:

```
docker compose down
```

Para parar e apagar os dados do banco:

```
docker compose down -v
```

## Servicos e portas

| Servico  | Tecnologia   | Porta no computador | URL                              |
|----------|--------------|---------------------|----------------------------------|
| frontend | Nginx        | 3000                | http://localhost:3000            |
| backend  | PHP + Apache | 8080                | http://localhost:8080/api.php    |
| db       | MySQL 8.0    | 3307                | localhost:3307                   |

## Exemplos de teste

Acessar a interface:

```
http://localhost:3000
```

Listar produtos pela API:

```
curl http://localhost:8080/api.php
```

Cadastrar produto pela API:

```
curl -X POST http://localhost:8080/api.php \
  -H "Content-Type: application/json" \
  -d '{"nome":"Lapis","preco":2.5}'
```

## Estrutura do projeto

```
docker-compose.yml
db/init.sql          -> cria a tabela e dados iniciais
backend/             -> Dockerfile + api.php
frontend/            -> Dockerfile + index.html
```

## Integrantes
- Sara Moura Menezes
- Lucas Sanches
- Pedro Romão