# Docker Compose e Persistência

Exercício introdutório de Docker Compose utilizando um container Alpine Linux e um volume nomeado.

O objetivo foi praticar a criação de um serviço através de `compose.yaml`, compreender o ciclo de vida de containers e observar a diferença entre o sistema de arquivos do container e os dados armazenados em volumes.

## Arquivos

### `Dockerfile`

O `Dockerfile` utiliza Alpine Linux como imagem base:

```dockerfile
FROM alpine:latest
```

Como o Alpine não possui um processo de aplicação que mantenha o container executando neste exercício, é utilizado:

```dockerfile
CMD ["tail", "-f", "/dev/null"]
```

O comando mantém o processo `tail` em execução indefinidamente.

Isso faz com que o container permaneça ativo mesmo sem executar uma aplicação específica.

### `compose.yaml`

Define um único serviço:

```yaml
services:
  alpine:
    build: .
```

A imagem é construída utilizando o `Dockerfile` presente no diretório atual.

O serviço também recebe um volume nomeado:

```yaml
volumes:
  - dados:/dados
```

O volume `dados` é montado dentro do container em:

```text
/dados
```

## Subir o ambiente

A partir deste diretório:

```bash
sudo docker compose up -d
```

Para construir a imagem novamente:

```bash
sudo docker compose up -d --build
```

Verificar o serviço:

```bash
sudo docker compose ps
```

## Acessar o container

Como o container possui apenas o `tail` mantendo o processo principal ativo, podemos abrir um shell manualmente:

```bash
sudo docker exec -it docker-compose-lab-alpine-1 sh
```

O nome exato pode ser conferido com:

```bash
sudo docker ps
```

Dentro do container, o volume pode ser acessado através de:

```bash
cd /dados
```

Por exemplo:

```bash
echo "teste" > /dados/exemplo.txt
cat /dados/exemplo.txt
```

## Volumes e persistência

O volume `dados` existe independentemente do container.

Isso permite que o container seja removido e recriado sem necessariamente perder os dados armazenados no volume.

Para visualizar os volumes:

```bash
sudo docker volume ls
```

Para inspecionar o volume:

```bash
sudo docker volume inspect docker-compose-lab_dados
```

O nome completo do volume pode variar conforme o nome do projeto Compose.

## `docker compose down` vs. `docker compose down -v`

Para parar e remover os containers:

```bash
sudo docker compose down
```

Os volumes normalmente permanecem.

Para remover também os volumes:

```bash
sudo docker compose down -v
```

Essa segunda opção deve ser utilizada com cuidado, pois os dados armazenados nesses volumes serão removidos.

## Por que usar `tail -f /dev/null`?

Containers normalmente permanecem em execução enquanto o processo principal (`PID 1`) estiver executando.

Neste exercício não existe uma aplicação ou serviço que precise ficar em primeiro plano. Por isso, usamos:

```bash
tail -f /dev/null
```

O `tail -f` normalmente acompanha continuamente um arquivo. Como `/dev/null` não recebe conteúdo, o comando simplesmente permanece executando.

Assim:

```text
Docker
  │
  └── PID 1: tail -f /dev/null
                 │
                 └── mantém o container ativo
```

Em um container real, entretanto, o processo principal normalmente seria a própria aplicação ou serviço, e não um comando utilizado apenas para manter o container ativo.

## Conceitos praticados

* Dockerfile
* Docker Compose
* Serviço
* `docker compose up`
* `docker compose down`
* `docker compose down -v`
* `docker exec`
* Volumes nomeados
* Persistência de dados
* Processo principal (`PID 1`) do container
* `CMD`
* `tail -f /dev/null`
* Diferença entre o ciclo de vida do container e o ciclo de vida dos dados
