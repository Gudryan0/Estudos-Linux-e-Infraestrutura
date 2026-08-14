# Laboratório de Docker, Ansible e WordPress

Repositório com os exercícios práticos realizados durante o laboratório de infraestrutura, envolvendo Docker, Docker Compose, Ansible, MariaDB, Nginx e WordPress.

O objetivo principal foi praticar a criação e administração de containers, redes, volumes, persistência de dados, configuração de serviços e migração de uma instalação existente do WordPress para um ambiente Docker.

## Documentação

Cada laboratório possui seu próprio README com explicações mais detalhadas:

- [`docker-alpine/README.md`](docker-alpine/README.md) — Docker, Alpine, SSH e Ansible
- [`docker-alpine-compose/README.md`](docker-alpine-compose/README.md) — Docker Compose com Alpine e volumes
- [`docker-compose-lab/README.md`](docker-compose-lab/README.md) — serviços, volumes e persistência com Compose
- [`docker-mariadb/README.md`](docker-mariadb/README.md) — MariaDB em container
- [`docker-nginx/README.md`](docker-nginx/README.md) — Nginx, portas, volumes e configuração de servidores
- [`wordpress-lab/README.md`](wordpress-lab/README.md) — WordPress, MariaDB, migração e persistência

## Conceitos praticados

* Imagens e containers Docker
* Dockerfiles
* Docker Compose
* Bind mounts e volumes nomeados
* Persistência de dados
* Redes internas do Docker Compose
* Comunicação entre containers
* Variáveis de ambiente e arquivos `.env`
* Arquivos `.env.example`
* Gerenciamento e proteção de credenciais
* Portas e mapeamento `host:container`
* Logs e inspeção de containers
* MariaDB
* Nginx
* Apache e PHP
* Ansible
* Migração de uma instalação existente do WordPress
* Configuração do WordPress para comunicação com um banco MariaDB em outro container
* Git e GitHub

## Comandos Docker mais utilizados

Iniciar os serviços em segundo plano:

```bash
sudo docker compose up -d
```

Iniciar os serviços reconstruindo as imagens:

```bash
sudo docker compose up -d --build
```

Ver os containers em execução:

```bash
sudo docker ps
```

Ver todos os containers:

```bash
sudo docker ps -a
```

Ver os logs de um serviço:

```bash
sudo docker compose logs
```

Ver os logs continuamente:

```bash
sudo docker compose logs -f
```

Entrar em um container:

```bash
sudo docker exec -it <container> bash
```

Parar e remover os containers:

```bash
sudo docker compose down
```

Remover também os volumes:

```bash
sudo docker compose down -v
```

> `docker compose down` remove os containers e a rede criada pelo Compose, mas normalmente preserva os volumes. A opção `-v` também remove os volumes associados, podendo apagar dados persistidos.

## Variáveis de ambiente

Arquivos `.env` podem conter senhas e outras configurações específicas da máquina. Por isso, eles não são versionados neste repositório.

Quando necessário, é disponibilizado um `.env.example` contendo a estrutura das variáveis esperadas, mas sem credenciais reais.

Exemplo:

```bash
cp .env.example .env
```

Os valores do `.env` devem ser ajustados para o ambiente em que os serviços serão executados.

## WordPress

O exercício de WordPress utiliza dois serviços principais:

```text
┌───────────────┐
│   WordPress   │
│ Apache + PHP  │
│    :80        │
└───────┬───────┘
        │
        │ Docker network
        │
┌───────▼───────┐
│    MariaDB    │
│     :3306     │
└───────────────┘
```

A porta do Apache no container é publicada na máquina através da porta `8080`:

```text
máquina:8080 → container:80
```

O WordPress utiliza um bind mount para disponibilizar os arquivos do site dentro do container:

```text
./labdemo → /var/www/html
```

O MariaDB utiliza um volume Docker nomeado para manter os dados do banco mesmo quando o container é recriado:

```text
db_data → /var/lib/mysql
```

Mais detalhes sobre esse exercício estão disponíveis em [`wordpress-lab/`](wordpress-lab/).

## Git

O projeto é versionado com Git.

Fluxo básico utilizado:

```bash
git status
git add .
git commit -m "Descrição da alteração"
git push
```

Arquivos sensíveis, credenciais, dumps de banco, backups e arquivos grandes são excluídos através do `.gitignore`.

## Observações

Este repositório representa um ambiente de **laboratório e aprendizado**. Algumas configurações foram simplificadas para fins didáticos e não devem ser consideradas, isoladamente, uma configuração de produção.

Credenciais reais, arquivos `.env`, dumps do banco de dados e conteúdos volumosos do WordPress não devem ser enviados ao repositório.
