# Nginx em Docker

Exercício de execução e configuração do Nginx dentro de um container Docker.

O objetivo principal foi compreender como o Nginx recebe requisições HTTP, como seus `server` e `location` determinam o conteúdo servido e como arquivos de configuração e conteúdo do site podem ser disponibilizados através de bind mounts.

## Arquivos

* `compose.yaml` — define o container Nginx e os bind mounts.
* `default.conf` — configuração do servidor Nginx.
* `index.html` — página inicial.
* `sobre.html` — página "Sobre".
* `contato.html` — página "Contato".
* `default.conf.bak` — backup de uma configuração anterior.

Os arquivos HTML são páginas estáticas simples utilizadas para testar o funcionamento e o roteamento do Nginx.

## Docker Compose

O serviço utiliza a imagem oficial do Nginx:

```yaml
services:
  nginx:
    image: nginx:latest
```

A porta `80` do container é publicada na porta `8080` da máquina:

```yaml
ports:
  - "8080:80"
```

Assim:

```text
máquina:8080 → container:80
```

Os arquivos HTML são montados diretamente no diretório de conteúdo do Nginx:

```yaml
volumes:
  - ./index.html:/usr/share/nginx/html/index.html
  - ./sobre.html:/usr/share/nginx/html/sobre.html
  - ./contato.html:/usr/share/nginx/html/contato.html
```

A configuração do Nginx também é montada diretamente:

```yaml
- ./default.conf:/etc/nginx/conf.d/default.conf
```

Isso permite modificar a configuração no host sem precisar criar uma nova imagem.

## Configuração do Nginx

O arquivo `default.conf` define os `server` blocks e os `location` utilizados pelo servidor.

A configuração principal começa com:

```nginx
server {
    listen 80;
```

Isso faz o Nginx escutar requisições HTTP na porta `80` dentro do container.

### Página inicial

Para a raiz do site:

```nginx
location / {
    root /usr/share/nginx/html;
    index index.html;
}
```

O `root` indica onde estão os arquivos estáticos.

O `index` define `index.html` como arquivo utilizado quando a URL aponta para o diretório raiz.

Assim:

```text
http://localhost:8080/
        ↓
/usr/share/nginx/html/index.html
```

### Rota `/sobre`

A configuração:

```nginx
location /sobre {
    root /usr/share/nginx/html;
    try_files /sobre.html =404;
}
```

faz com que uma requisição para `/sobre` procure `sobre.html`.

O `try_files` verifica se o arquivo existe e, caso não exista, retorna `404`. O Nginx utiliza `root` para construir o caminho do arquivo que está sendo procurado.

Resultado:

```text
/sobre
  ↓
/usr/share/nginx/html/sobre.html
```

### Rota `/contato`

O mesmo princípio é utilizado:

```nginx
location /contato {
    root /usr/share/nginx/html;
    try_files /contato.html =404;
}
```

Portanto:

```text
/contato
  ↓
/usr/share/nginx/html/contato.html
```

## `server_name`

Também foi testada uma segunda configuração:

```nginx
server {
    listen 80;
    server_name sobre;

    location / {
        root /usr/share/nginx/html;
        try_files /sobre.html =404;
    }
}
```

O `server_name` permite que o Nginx selecione um `server` block de acordo com o nome utilizado na requisição HTTP.

No laboratório, isso serviu para demonstrar que o Nginx pode ter diferentes configurações de servidor dentro da mesma instância.

## Iniciar o Nginx

A partir deste diretório:

```bash
sudo docker compose up -d
```

Verificar o container:

```bash
sudo docker compose ps
```

Ver os logs:

```bash
sudo docker compose logs
```

Para acompanhar os logs:

```bash
sudo docker compose logs -f
```

Depois, as páginas podem ser acessadas através de:

```text
http://localhost:8080/
http://localhost:8080/sobre
http://localhost:8080/contato
```

## Alterando a configuração

Como `default.conf` é montado como bind mount, uma alteração no arquivo do host modifica o arquivo utilizado pelo container.

Depois de alterar a configuração, é possível verificar a configuração do Nginx dentro do container:

```bash
sudo docker exec <container> nginx -t
```

O `nginx -t` testa a sintaxe da configuração antes de aplicar uma alteração.

Depois, o Nginx pode ser recarregado ou o container pode ser recriado conforme a situação.

## Conceitos praticados

* Nginx
* Servidor HTTP
* Imagem oficial do Nginx
* Docker Compose
* Bind mounts
* Mapeamento de portas
* `server`
* `listen`
* `server_name`
* `location`
* `root`
* `index`
* `try_files`
* Códigos HTTP, especialmente `404`
* Configuração de múltiplas rotas
* Servir conteúdo estático
* Teste da configuração com `nginx -t`

## Observação

Este exercício utiliza uma configuração simples para fins de aprendizado. Em ambientes reais, a configuração do Nginx pode incluir HTTPS/TLS, headers de segurança, cache, compressão, múltiplos hosts, logs personalizados e, frequentemente, atuação como reverse proxy para aplicações backend.
