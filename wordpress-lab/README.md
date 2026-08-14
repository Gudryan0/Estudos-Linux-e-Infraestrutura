# WordPress Lab — Docker Compose

Laboratório de execução e migração de um WordPress utilizando Docker Compose, WordPress e MariaDB.

O exercício teve duas partes principais:

1. criar uma estrutura básica de WordPress + MariaDB utilizando Docker Compose;
2. utilizar essa estrutura para restaurar uma instalação de WordPress existente a partir dos arquivos do site e de um dump do banco de dados.

---

## Estrutura

```text
wordpress-lab/
├── compose.yml
├── compose.clean.yml
├── .env.example
├── .gitignore
└── labdemo/
```

Também foi utilizado durante a migração um dump:

```text
labdemo.sql
```

Esse arquivo não é versionado no Git.

---

## Arquitetura

O laboratório possui dois serviços:

```text
                localhost:8080
                      │
                      ▼
              ┌──────────────┐
              │   WordPress  │
              │    :80       │
              └──────┬───────┘
                     │
                  db:3306
                     │
                     ▼
              ┌──────────────┐
              │   MariaDB    │
              │    :3306     │
              └──────────────┘
```

O Docker Compose cria uma rede interna para os serviços.

Por isso, o WordPress consegue acessar o MariaDB utilizando o nome do serviço:

```text
db
```

Não é necessário utilizar `localhost` nem o IP interno do container.

---

# `compose.clean.yml`

Este é o **template de referência para criar um WordPress novo do zero**.

A estrutura é propositalmente simples:

```yaml
services:
  wordpress:
    image: wordpress:latest
    ports:
      - "8080:80"
    environment:
      WORDPRESS_DB_HOST: db
      WORDPRESS_DB_NAME: wordpress
      WORDPRESS_DB_USER: wordpress
      WORDPRESS_DB_PASSWORD: wordpress_password

  db:
    image: mariadb:latest
    environment:
      MARIADB_DATABASE: wordpress
      MARIADB_USER: wordpress
      MARIADB_PASSWORD: wordpress_password
      MARIADB_ROOT_PASSWORD: root_password
```

A imagem oficial do WordPress utiliza `WORDPRESS_DB_HOST`, `WORDPRESS_DB_NAME`, `WORDPRESS_DB_USER` e `WORDPRESS_DB_PASSWORD` para configurar a conexão com o banco. ([Docker Hub](https://hub.docker.com/_/wordpress/))

Esse arquivo é útil como ponto de partida para futuros exercícios.

> **Observação:** as senhas mostradas nesse arquivo são apenas valores didáticos. Em um ambiente real, não devem ser colocadas diretamente no Compose.

---

# `compose.yml`

Este é o Compose utilizado no laboratório restaurado.

Diferentemente do `compose.clean.yml`, ele foi adaptado para trabalhar com uma instalação WordPress que já existia.

### WordPress

```yaml
wordpress:
  image: wordpress:7.0.2-php8.3-apache
  ports:
    - "8080:80"
  environment:
    DATABASE_URL: ${DATABASE_URL}
  volumes:
    - ./labdemo:/var/www/html
  depends_on:
    - db
```

A porta:

```text
8080:80
```

significa:

```text
máquina:8080 → container:80
```

Assim, o site fica acessível em:

```text
http://localhost:8080
```

O bind mount:

```yaml
- ./labdemo:/var/www/html
```

faz com que o diretório local `labdemo/` seja disponibilizado como `/var/www/html` dentro do container.

Isso permite utilizar os arquivos da instalação WordPress existente.

A imagem oficial utiliza `/var/www/html` como diretório da instalação do WordPress. ([Docker Hub](https://hub.docker.com/_/wordpress/))

---

## MariaDB

O serviço do banco utiliza:

```yaml
db:
  image: mariadb:10.11
```

As configurações são obtidas através de variáveis:

```yaml
environment:
  MARIADB_DATABASE: ${MARIADB_DATABASE}
  MARIADB_USER: ${MARIADB_USER}
  MARIADB_PASSWORD: ${MARIADB_PASSWORD}
  MARIADB_ROOT_PASSWORD: ${MARIADB_ROOT_PASSWORD}
```

E os dados do banco são persistidos em um volume nomeado:

```yaml
volumes:
  - db_data:/var/lib/mysql
```

O volume é declarado no final do arquivo:

```yaml
volumes:
  db_data:
```

Isso permite recriar o container sem necessariamente perder os dados do banco.

---

# `.env`

O arquivo `.env` contém os valores utilizados pelo Compose:

```env
MARIADB_DATABASE=labdemo
MARIADB_USER=labdemo
MARIADB_PASSWORD=labdemo_password
MARIADB_ROOT_PASSWORD=root_labdemo_password
```

O arquivo **não deve ser enviado para o Git**, pois contém credenciais.

Quando o Compose encontra:

```yaml
${MARIADB_DATABASE}
```

ele substitui essa expressão pelo valor correspondente definido no ambiente ou no `.env`. O `.env` é, portanto, usado pelo **Docker Compose para interpolação de variáveis**. ([Docker Docs](https://docs.docker.com/compose/how-tos/environment-variables/variable-interpolation/))

Uma forma útil de verificar como o Compose resolveu as variáveis é:

```bash
docker compose config
```

Esse comando renderiza a configuração final que será aplicada pelo Docker. ([Docker Docs](https://docs.docker.com/reference/cli/docker/compose/config/))

---

# `.env.example`

Como o `.env` não deve ser versionado, o projeto possui:

```text
.env.example
```

Ele documenta quais variáveis são necessárias sem conter as credenciais reais:

```env
MARIADB_ROOT_PASSWORD=coloque_sua_senha_aqui
MARIADB_DATABASE=labdemo
MARIADB_USER=labdemo
MARIADB_PASSWORD=coloque_sua_senha_aqui
MARIADB_VERSION=1:10.11.18+maria~ubu2204
```

Para criar um `.env` local:

```bash
cp .env.example .env
```

Depois, os valores podem ser alterados conforme o ambiente.

---

# Migração do WordPress

A instalação original era composta principalmente por:

```text
labdemo/
labdemo.sql
```

### `labdemo/`

Contém os arquivos da instalação WordPress existente.

Entre eles estão:

```text
wp-admin/
wp-content/
wp-includes/
wp-config.php
...
```

O diretório `wp-content/` contém os elementos específicos da instalação, como plugins, temas e uploads.

### `labdemo.sql`

É o dump do banco de dados da instalação original.

O processo pode ser entendido de forma simplificada como:

```text
Instalação original
       │
       ├── arquivos ────────► labdemo/
       │
       └── banco ───────────► labdemo.sql
                                  │
                                  ▼
                               MariaDB
```

O banco restaurado é então utilizado pelo WordPress juntamente com os arquivos existentes.

---

# Persistência: bind mount x volume

Este laboratório utiliza dois mecanismos diferentes de persistência.

### Arquivos do WordPress

```yaml
- ./labdemo:/var/www/html
```

É um **bind mount**.

Os arquivos ficam diretamente na máquina hospedeira.

### Banco de dados

```yaml
- db_data:/var/lib/mysql
```

É um **volume nomeado**.

O Docker administra o local onde os dados são armazenados.

A distinção é importante:

```text
bind mount
→ arquivos do projeto

volume nomeado
→ dados persistentes do MariaDB
```

---

# Comandos principais

### Subir o laboratório

```bash
sudo docker compose up -d
```

O `-d` executa os containers em segundo plano.

### Ver os containers

```bash
sudo docker compose ps
```

### Ver logs

```bash
sudo docker compose logs
```

Ou de um serviço específico:

```bash
sudo docker compose logs wordpress
sudo docker compose logs db
```

### Parar e remover os containers

```bash
sudo docker compose down
```

Os containers e a rede do projeto são removidos, mas o volume nomeado normalmente permanece.

### Remover também os volumes

```bash
sudo docker compose down -v
```

**Cuidado:** isso remove `db_data` e, portanto, os dados armazenados no volume.

---

# Inspeção da rede

Durante o laboratório também foi importante verificar a rede criada pelo Compose.

Por exemplo:

```bash
sudo docker inspect wordpress-lab-db-1
```

e:

```bash
sudo docker inspect wordpress-lab-wordpress-1
```

Os dois containers estavam conectados à mesma rede:

```text
wordpress-lab_default
```

Isso explica por que o WordPress consegue encontrar o banco através do hostname:

```text
db
```

Os IPs internos, como `172.20.0.2` e `172.20.0.3`, são atribuídos pelo Docker e podem mudar quando os containers ou a rede são recriados.

---

# Versionamento

O `.gitignore` impede que arquivos desnecessários ou sensíveis sejam enviados ao Git.

Entre os arquivos ignorados estão:

```text
.env
*.sql
*.zip
```

Também não são versionados os uploads do WordPress:

```text
labdemo/wp-content/uploads/
```

Isso é importante porque a instalação original contém arquivos grandes, como imagens, vídeos e PDFs.

O objetivo do repositório é manter:

* configuração Docker;
* estrutura do laboratório;
* arquivos necessários para estudar a configuração;
* exemplos de configuração.

Não é necessário transformar o GitHub em um backup completo da instalação WordPress.

---

# `labdemo_2.zip`

Durante a migração, a instalação original também foi recebida em um arquivo compactado:

```text
labdemo_2.zip
```

O arquivo foi descompactado para:

```text
labdemo/
```

O `.zip` não é versionado porque é um backup grande e redundante depois que os arquivos necessários já foram extraídos.

---

# O que foi praticado

* Docker Compose
* múltiplos serviços
* WordPress em container
* MariaDB em container
* redes Docker
* comunicação entre containers
* bind mounts
* volumes nomeados
* persistência de dados
* variáveis de ambiente
* `.env`
* `.env.example`
* `.gitignore`
* `docker compose up`
* `docker compose down`
* `docker compose down -v`
* `docker compose config`
* `docker compose logs`
* `docker compose ps`
* `docker inspect`
* migração de uma aplicação existente
* restauração de banco de dados
* separação entre configuração, código e dados

---

## Referência rápida

Para criar um WordPress **novo**:

```text
compose.clean.yml
        ↓
docker compose up -d
        ↓
WordPress novo
```

Para reproduzir o **laboratório migrado**:

```text
.env
  +
compose.yml
  +
labdemo/
  +
banco restaurado
        ↓
WordPress existente funcionando
```

A ideia central do laboratório foi justamente entender a diferença entre **criar uma aplicação do zero** e **reproduzir uma aplicação existente utilizando seus arquivos e dados**.
services:

  wordpress:

    image: wordpress:7.0.2-php8.3-apache

    ports:

      - "8080:80"

    environment:

      DATABASE_URL: ${DATABASE_URL}

    volumes:

      - ./labdemo:/var/www/html

    depends_on:

      - db

  db:

      image: mariadb:10.11

      environment:

        MARIADB_DATABASE: ${MARIADB_DATABASE}

        MARIADB_USER: ${MARIADB_USER}

        MARIADB_PASSWORD: ${MARIADB_PASSWORD}

        MARIADB_ROOT_PASSWORD: ${MARIADB_ROOT_PASSWORD}

      volumes:

        - db_data:/var/lib/mysql

volumes:

  db_data:

services:

  wordpress:

    image: wordpress:7.0.2-php8.3-apache

    ports:

      - "8080:80"

    environment:

      DATABASE_URL: ${DATABASE_URL}

    volumes:

      - ./labdemo:/var/www/html

    depends_on:

      - db

  db:

      image: mariadb:10.11

      environment:

        MARIADB_DATABASE: ${MARIADB_DATABASE}

        MARIADB_USER: ${MARIADB_USER}

        MARIADB_PASSWORD: ${MARIADB_PASSWORD}

        MARIADB_ROOT_PASSWORD: ${MARIADB_ROOT_PASSWORD}

      volumes:

        - db_data:/var/lib/mysql

volumes:

  db_data:
