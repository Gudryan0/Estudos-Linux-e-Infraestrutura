# Docker Alpine + SSH + Ansible

Exercício prático utilizando Alpine Linux, Docker, SSH e Ansible.

O exercício foi desenvolvido em duas etapas. Primeiro, foram criados três containers Alpine manualmente e configurados para permitir acesso por SSH. Esses containers foram então utilizados como hosts para os primeiros testes com Ansible.

Depois que o funcionamento manual estava compreendido, o ambiente foi reproduzido utilizando um `Dockerfile`. O objetivo foi comparar a configuração manual com a criação de uma imagem Docker capaz de reproduzir o mesmo ambiente de forma consistente.

Durante essa segunda etapa foram realizados ajustes na configuração do SSH e na forma de execução do container até que os containers criados a partir do `Dockerfile` pudessem novamente ser acessados por SSH e administrados pelo Ansible.

## Etapas do exercício

### 1. Criação manual dos containers

Inicialmente foram criados três containers Alpine individualmente:

```text
alpine1
alpine2
alpine3
```

Essa etapa permitiu compreender o funcionamento básico dos containers antes de automatizar sua configuração.

### 2. Configuração do SSH

Os containers foram configurados para executar um servidor SSH.

Isso permitiu praticar:

* instalação do OpenSSH;
* geração de chaves do servidor;
* configuração do `sshd`;
* autenticação;
* acesso remoto aos containers;
* utilização da porta SSH `22`.

### 3. Configuração do Ansible

Depois que o acesso SSH estava funcionando, os containers foram utilizados como hosts gerenciados pelo Ansible.

O inventário utilizado pelo laboratório está no arquivo `inventory`, localizado na raiz do projeto.

Os três primeiros containers são representados por:

```ini
[alpines]
alpine1 ansible_host=172.18.0.2 ansible_user=root
alpine2 ansible_host=172.18.0.3 ansible_user=root
alpine3 ansible_host=172.18.0.7 ansible_user=root
```

O grupo `[alpines]` permite executar tarefas sobre os três containers de uma vez.

Os nomes `alpine1`, `alpine2` e `alpine3` são aliases utilizados pelo Ansible. `ansible_host` define o endereço utilizado na conexão, enquanto `ansible_user` define o usuário SSH utilizado. ([docs.ansible.com](https://docs.ansible.com/projects/ansible/latest/inventory_guide/intro_inventory.html?utm_source=chatgpt.com))

Um teste básico de conectividade pode ser realizado com:

```bash
ansible -i inventory alpines -m ping
```

O resultado esperado é uma resposta `pong` de cada host acessível.

Os endereços `172.18.0.x` são endereços internos da rede Docker e podem mudar quando os containers ou a rede são recriados.

### 4. Reprodução do ambiente utilizando Dockerfile

Depois que a configuração manual estava funcionando, foi criado um `Dockerfile` para reproduzir o ambiente.

A imagem passou a conter:

* Alpine Linux;
* OpenSSH;
* Python;
* configuração do servidor SSH;
* chaves do servidor;
* credenciais utilizadas no laboratório.

A partir dessa imagem foi possível criar novos containers com a mesma configuração básica.

### 5. Integração entre Docker, SSH e Ansible

Após alguns ajustes na configuração do SSH e na forma de execução do container, os containers criados a partir do `Dockerfile` passaram a funcionar novamente com SSH e Ansible.

A principal ideia demonstrada pelo exercício foi:

```text
Configuração manual
        ↓
Ambiente funcionando
        ↓
Dockerfile
        ↓
Imagem reproduzível
        ↓
Novos containers
        ↓
SSH + Ansible
```

Assim, uma configuração inicialmente feita de forma manual pode posteriormente ser transformada em uma definição reproduzível.

---

## Arquivos

### `Dockerfile`

Define a imagem Docker utilizada para reproduzir o ambiente.

A imagem parte do Alpine Linux:

```dockerfile
FROM alpine:latest
```

Em seguida são instalados:

* `openssh` — servidor e ferramentas SSH;
* `python3` — interpretador Python utilizado nos exercícios com Ansible.

As chaves do servidor SSH são geradas durante a construção da imagem:

```dockerfile
RUN ssh-keygen -A
```

O arquivo de configuração do SSH é alterado para permitir o tipo de acesso utilizado no laboratório.

Por fim, é definida uma senha para o usuário `root`, a porta SSH é declarada e o servidor SSH é iniciado como processo principal do container.

```dockerfile
EXPOSE 22

CMD ["/usr/sbin/sshd", "-D"]
```

O parâmetro `-D` mantém o `sshd` em primeiro plano. Isso é importante em containers porque o processo principal precisa continuar em execução para que o container permaneça ativo.

### `ansible.cfg`

Configuração utilizada pelo Ansible neste exercício:

```ini
[defaults]
host_key_checking = False
```

A opção desativa a verificação automática das chaves dos hosts SSH.

Isso foi utilizado no laboratório para evitar que o Ansible interrompesse a execução ao encontrar hosts SSH ainda não conhecidos.

Em ambientes reais, essa verificação deve ser tratada com mais cuidado, pois a validação da identidade dos hosts é uma medida de segurança.

---

## Construção da imagem

Para construir a imagem a partir do `Dockerfile`:

```bash
sudo docker build -t alpine-ssh .
```

O `.` indica que o diretório atual será utilizado como contexto de construção.

Depois, a imagem pode ser verificada com:

```bash
sudo docker images
```

---

## Execução do container

Um exemplo de execução:

```bash
sudo docker run -d --name alpine-ssh alpine-ssh
```

O parâmetro `-d` executa o container em segundo plano (*detached mode*).

Para verificar se o container está em execução:

```bash
sudo docker ps
```

Para obter informações detalhadas sobre o container:

```bash
sudo docker inspect alpine-ssh
```

---

## SSH

O servidor SSH utiliza a porta `22` dentro do container.

A instrução:

```dockerfile
EXPOSE 22
```

documenta que o serviço utiliza essa porta, mas **não publica automaticamente a porta para a máquina hospedeira**.

Para acessar o SSH a partir do host, é necessário publicar uma porta. Por exemplo:

```bash
sudo docker run -d --name alpine-ssh -p 2222:22 alpine-ssh
```

Nesse caso:

```text
máquina:2222 → container:22
```

O acesso pode então ser feito com:

```bash
ssh root@localhost -p 2222
```

A porta `2222` é utilizada na máquina hospedeira apenas como exemplo; a porta interna do serviço SSH continua sendo `22`.

---

## Ansible

O Ansible utiliza SSH para estabelecer a conexão com os hosts.

No laboratório, o arquivo `inventory` localizado na raiz contém os containers utilizados nos exercícios de Ansible.

Os containers criados manualmente neste exercício foram registrados como:

```ini
[alpines]
alpine1 ansible_host=172.18.0.2 ansible_user=root
alpine2 ansible_host=172.18.0.3 ansible_user=root
alpine3 ansible_host=172.18.0.7 ansible_user=root
```

O inventário também contém hosts criados posteriormente em outros exercícios. Por isso, ele permanece centralizado na raiz do laboratório em vez de ficar dentro deste diretório.

Um teste de comunicação pode ser realizado com:

```bash
ansible -i inventory alpines -m ping
```

O Ansible tenta estabelecer uma conexão SSH com cada host e executar o módulo `ping`.

Os endereços IP utilizados no inventário são endereços internos da rede Docker. Eles podem mudar quando os containers ou a rede são recriados.

---

## Segurança

A imagem deste exercício contém uma senha definida diretamente no `Dockerfile`:

```dockerfile
RUN echo 'root:1234' | chpasswd
```

Isso foi feito **apenas para fins didáticos**.

Não é uma prática adequada para ambientes reais, pois a senha fica registrada no histórico de construção da imagem e no próprio arquivo do projeto.

Em um ambiente real, deve-se evitar credenciais fixas no `Dockerfile` e utilizar mecanismos apropriados de autenticação e gerenciamento de secrets.

Da mesma forma, desativar `host_key_checking` no Ansible foi uma simplificação utilizada para o laboratório e não deve ser adotada automaticamente em ambientes de produção.

---

## Conceitos praticados

* Imagens Docker
* Containers
* `Dockerfile`
* `FROM`
* `RUN`
* `EXPOSE`
* `CMD`
* `docker build`
* `docker run`
* `docker ps`
* `docker inspect`
* Execução em *detached mode* com `-d`
* SSH dentro de containers
* Configuração básica do OpenSSH
* Geração de chaves SSH
* Portas internas e publicação de portas
* Processo principal de um container
* Inventário do Ansible
* `ansible_host`
* `ansible_user`
* Grupos de hosts no Ansible
* Comunicação Ansible através de SSH
* Reprodução de ambientes através de Dockerfile
* Integração entre Docker, SSH e Ansible
* Noções básicas de segurança e gerenciamento de credenciais
