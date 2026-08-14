# Docker Compose com Alpine

Exercício de Docker Compose utilizando três containers Alpine Linux configurados com SSH e Python.

O objetivo foi praticar a definição de múltiplos serviços em um arquivo Compose e trabalhar com volumes nomeados para persistência de dados.

## Arquivos

### `Dockerfile`

A imagem utilizada pelos três containers é construída a partir do mesmo `Dockerfile`.

```dockerfile
FROM alpine:latest
```

São instalados:

* `openssh` — para permitir acesso SSH;
* `python3` — utilizado nos exercícios com Ansible.

O servidor SSH é configurado durante a construção da imagem e iniciado como processo principal:

```dockerfile
CMD ["/usr/sbin/sshd", "-D"]
```

A porta `22` é declarada através de:

```dockerfile
EXPOSE 22
```

Assim como no exercício anterior, a senha `root:1234` foi definida diretamente no `Dockerfile` exclusivamente para fins didáticos.

### `compose.yaml`

Define três serviços:

```text
alpine1dfc
alpine2dfc
alpine3dfc
```

Todos utilizam a mesma imagem, construída a partir do `Dockerfile` presente no diretório:

```yaml
build: .
```

Cada container recebe também um volume próprio:

```text
alpine1dfc → dados1 → /dados
alpine2dfc → dados2 → /dados
alpine3dfc → dados3 → /dados
```

## Estrutura

```text
┌─────────────────┐
│   alpine1dfc    │
│    /dados       │
└────────┬────────┘
         │
       dados1

┌─────────────────┐
│   alpine2dfc    │
│    /dados       │
└────────┬────────┘
         │
       dados2

┌─────────────────┐
│   alpine3dfc    │
│    /dados       │
└────────┬────────┘
         │
       dados3
```

Os volumes são independentes. Portanto, um arquivo criado em `/dados` no `alpine1dfc` não aparece automaticamente no `alpine2dfc` ou `alpine3dfc`.

## Subir os containers

A partir deste diretório:

```bash
sudo docker compose up -d
```

O `-d` executa os containers em segundo plano, devolvendo o controle do terminal.

Para construir as imagens novamente antes de iniciar:

```bash
sudo docker compose up -d --build
```

O `--build` é útil quando o `Dockerfile` foi alterado ou quando queremos garantir que a imagem utilizada pelos serviços seja reconstruída.

## Verificar os serviços

```bash
sudo docker compose ps
```

Também é possível utilizar:

```bash
sudo docker ps
```

Para acompanhar os logs:

```bash
sudo docker compose logs
```

ou:

```bash
sudo docker compose logs -f
```

## Volumes

Listar os volumes:

```bash
sudo docker volume ls
```

Inspecionar um volume:

```bash
sudo docker volume inspect dados1
```

Os volumes continuam existindo mesmo depois que os containers são removidos, desde que não sejam explicitamente removidos.

Por exemplo:

```bash
sudo docker compose down
```

remove os containers e a rede do projeto, mas normalmente preserva os volumes.

Já:

```bash
sudo docker compose down -v
```

também remove os volumes associados ao projeto.

Isso significa que `down -v` deve ser utilizado com cuidado quando os volumes contêm dados que precisam ser preservados.

## Testando a persistência

É possível entrar em um container:

```bash
sudo docker exec -it alpine1dfc sh
```

Dentro do container:

```sh
echo "teste" > /dados/exemplo.txt
cat /dados/exemplo.txt
```

Depois de sair:

```sh
exit
```

e remover/recriar o container, o arquivo continuará disponível porque está armazenado no volume `dados1`, e não na camada temporária do container.

## Relação entre containers e volumes

Este exercício demonstra uma distinção importante:

```text
Container
    ↓
ambiente de execução temporário

Volume
    ↓
dados persistentes
```

O container pode ser recriado sem necessariamente perder os dados armazenados em um volume.

Isso é especialmente importante em aplicações como bancos de dados, nas quais os dados não devem depender do ciclo de vida do container.

## Conceitos praticados

* Docker Compose
* Arquivo `compose.yaml`
* Serviços
* `build: .`
* Múltiplos containers a partir da mesma imagem
* `docker compose up`
* `docker compose down`
* `docker compose down -v`
* Execução em segundo plano com `-d`
* Reconstrução de imagens com `--build`
* Volumes nomeados
* Persistência de dados
* Relação entre ciclo de vida de containers e volumes
* Acesso a containers com `docker exec`
* Preparação de múltiplos containers para utilização com Ansible

## Observação sobre segurança

Assim como no exercício anterior, a senha `root:1234` presente no `Dockerfile` foi utilizada apenas para facilitar o laboratório.

Essa abordagem não deve ser utilizada em ambientes de produção. Credenciais não devem ser armazenadas diretamente no `Dockerfile` ou em arquivos versionados.
