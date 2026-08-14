# MariaDB em Docker

Exercício de containerização do MariaDB utilizando Docker Compose e um volume nomeado para persistência dos dados.

O objetivo foi praticar a execução de um banco de dados em um container e compreender por que os dados do banco devem ser armazenados separadamente do ciclo de vida do container.

## Arquivos

### `Dockerfile`

O `Dockerfile` utiliza diretamente a imagem oficial do MariaDB:

```dockerfile
FROM mariadb:latest
```

Não são necessárias outras instruções neste exercício, pois a imagem oficial já contém o servidor MariaDB e sua configuração básica.

### `compose.yaml`

O serviço `mariadb` é construído utilizando o `Dockerfile` local:

```yaml
services:
  mariadb:
    build: .
```

A senha inicial do usuário `root` é fornecida através da variável de ambiente:

```yaml
environment:
  MARIADB_ROOT_PASSWORD: 123
```

A imagem oficial do MariaDB utiliza essa variável durante a inicialização de uma nova instância.

Os dados do banco são armazenados em um volume nomeado:

```yaml
volumes:
  - db_data:/var/lib/mysql
```

`/var/lib/mysql` é o diretório utilizado pelo MariaDB para armazenar seus dados. O volume faz com que esses dados não dependam diretamente da camada de escrita do container.

## Estrutura

```text
┌──────────────────────┐
│      MariaDB         │
│      container       │
│                      │
│    /var/lib/mysql    │
└──────────┬───────────┘
           │
           │ volume
           ▼
      ┌──────────┐
      │ db_data  │
      └──────────┘
```

O container fornece o ambiente de execução do MariaDB, enquanto `db_data` armazena os dados persistentes.

## Subir o banco

A partir deste diretório:

```bash
sudo docker compose up -d
```

Para reconstruir a imagem:

```bash
sudo docker compose up -d --build
```

Verificar o serviço:

```bash
sudo docker compose ps
```

Ver os logs:

```bash
sudo docker compose logs
```

Para acompanhar os logs continuamente:

```bash
sudo docker compose logs -f
```

## Acessar o MariaDB

Primeiro, descubra o nome do container:

```bash
sudo docker ps
```

Depois, é possível abrir o cliente MariaDB dentro do container:

```bash
sudo docker exec -it <container> mariadb -u root -p
```

O comando solicitará a senha definida na variável `MARIADB_ROOT_PASSWORD`.

## Volume

Listar os volumes:

```bash
sudo docker volume ls
```

Inspecionar o volume:

```bash
sudo docker volume inspect docker-mariadb_db_data
```

O nome completo pode variar de acordo com o nome do projeto Compose.

## Persistência

O volume é separado do container.

Ao executar:

```bash
sudo docker compose down
```

o container é removido, mas o volume normalmente permanece.

Se o serviço for iniciado novamente:

```bash
sudo docker compose up -d
```

o MariaDB poderá utilizar os dados que já estavam armazenados no volume.

Para remover também o volume:

```bash
sudo docker compose down -v
```

Essa operação deve ser utilizada com cuidado, pois remove os dados persistidos do banco.

A documentação da imagem oficial do MariaDB recomenda justamente o uso de volumes para manter os dados do banco independentes do ciclo de vida do container.

## Portas

O `compose.yaml` deste exercício não publica a porta `3306` para a máquina hospedeira.

Isso significa que o MariaDB fica acessível dentro do ambiente Docker, mas não diretamente através de:

```text
localhost:3306
```

A porta padrão do MariaDB dentro do container é `3306`.

Em um cenário com outro container na mesma rede Docker, a aplicação poderia se conectar ao serviço utilizando o nome do serviço:

```text
mariadb:3306
```

Esse conceito será utilizado posteriormente no laboratório de WordPress.

## Segurança

A senha:

```yaml
MARIADB_ROOT_PASSWORD: 123
```

foi utilizada apenas para fins didáticos.

Não é uma configuração adequada para produção. Senhas reais não devem ser colocadas diretamente em arquivos versionados.

Em ambientes reais, variáveis de ambiente protegidas ou mecanismos de secrets podem ser utilizados. A imagem oficial do MariaDB também oferece suporte a variáveis com sufixo `_FILE` para carregar credenciais a partir de arquivos de secrets.

## Conceitos praticados

* MariaDB em containers
* Imagem oficial do MariaDB
* Dockerfile
* Docker Compose
* Variáveis de ambiente
* Volumes nomeados
* `/var/lib/mysql`
* Persistência de dados
* `docker compose up`
* `docker compose down`
* `docker compose down -v`
* `docker exec`
* Comunicação entre serviços Docker
* Diferença entre container e armazenamento persistente
