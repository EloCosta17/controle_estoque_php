# Controle de Estoque (PHP + MySQL)

Sistema simples para cadastrar, listar, editar e excluir produtos. Usa PHP puro com PDO e comandos SQL preparados; não utiliza ORM.

## Requisitos
- PHP 8.1 ou superior
- Extensão PHP `pdo_mysql`
- MySQL 8 (ou compatível)
- Apache com `mod_rewrite` não é necessário para este projeto

## Configuração
1. Crie o banco importando `database.sql`.
2. Edite `config/database.php` e informe host, banco, usuário e senha do MySQL.
3. Configure o Apache para apontar o DocumentRoot para a pasta do projeto.
4. Acesse `http://www.meusistema.local`.

## Operações SQL presentes
- INSERT: `create.php`
- SELECT: `index.php` e `edit.php`
- UPDATE: `edit.php`
- DELETE: `delete.php` (por POST)

Não publique a senha do banco em repositórios públicos. Para um ambiente real, mova as credenciais para um arquivo local fora do controle do Git.

1. Descobrir a versão do Debian
Primeiro, ligue sua máquina virtual e abra o terminal.

Execute:
cat /etc/os-release
Você verá informações semelhantes a:
PRETTY_NAME="Debian GNU/Linux 12 (bookworm)"
VERSION_ID="12"
VERSION="12 (bookworm)"
A versão pode ser 11, 12, 13 ou outra.

Também execute:
uname -a
Esse comando mostra informações sobre o kernel e a arquitetura.

Não precisamos interromper a configuração caso você ainda não saiba a versão: os próximos procedimentos funcionam nas versões modernas do Debian.
2. Configurar a rede do VirtualBox
4
Essa etapa é fundamental para que o Windows consiga acessar o site hospedado no Debian.

Existem duas configurações principais.
Configuração	Funcionamento
NAT	A VM acessa a internet, mas o acesso externo exige redirecionamento de portas.
Placa em modo Bridge	A VM recebe um IP na mesma rede do computador.
Minha recomendação: utilizar Placa em modo Bridge, caso sua rede permita.
Como configurar
1. Desligue a máquina virtual.
2. Abra o VirtualBox.
3. Selecione sua máquina Debian.
4. Clique em Configurações.
5. Entre em Rede.
6. Em Adaptador 1, marque Habilitar placa de rede.
7. Em Conectado a, escolha Placa em modo Bridge.
8. Escolha sua placa de rede física.
9. Clique em OK.
10. Ligue novamente a máquina virtual.
Agora, no terminal Debian, execute:
ip -4 addr
Procure um endereço semelhante a:
192.168.1.105
Esse será o IP de acesso à sua máquina virtual, caso seja o endereço atribuído à interface de rede.

Anote-o.
3. Atualizar o Debian
No terminal da máquina virtual, execute:
sudo apt update
Depois:
sudo apt upgrade -y
Se o usuário não tiver permissão para utilizar sudo, será necessário entrar como administrador com:
su -
Nesse caso, execute os comandos administrativos sem escrever sudo.
4. Instalar Apache
O Apache será responsável por disponibilizar o sistema PHP para o navegador.

Execute:
sudo apt install apache2 -y
Ative o serviço:
sudo systemctl enable --now apache2
Verifique:
sudo systemctl status apache2
Procure:
Active: active (running)
Agora abra o navegador do Debian e acesse:
http://localhost
Se aparecer a página padrão do Apache, a instalação funcionou.
delftstack.com


## 5. Instalar PHP e suas extensões
Agora vamos instalar o PHP e a extensão que permite a conexão com o banco de dados.

Execute:
sudo apt install php libapache2-mod-php php-mysql php-cli php-mbstring -y
Verifique a versão:
php -v
Verifique se os módulos estão instalados:
php -m
Procure principalmente:
PDO
pdo_mysql
Esses dois módulos são importantes porque nosso projeto utiliza PDO para executar as consultas SQL.

Reinicie o Apache:
sudo systemctl restart apache2
6. Instalar o banco de dados
Aqui existe uma particularidade do Debian: dependendo da versão e dos repositórios utilizados, o pacote default-mysql-server pode instalar MariaDB em vez do MySQL Oracle.

Para o nosso projeto, podemos utilizar MySQL ou MariaDB, pois a conexão PDO e os comandos SQL utilizados são compatíveis.

Para instalar o servidor de banco de dados padrão do Debian, execute:
sudo apt install default-mysql-server -y
Inicie o serviço:
sudo systemctl enable --now mariadb
Verifique:
sudo systemctl status mariadb
Caso tenha instalado MySQL Oracle em vez de MariaDB, o serviço normalmente será mysql, e não mariadb.

Confira qual servidor está instalado:
mysql --version
Para entrar no banco:
sudo mariadb
Se estiver usando MySQL Oracle, normalmente:
sudo mysql
7. Instalar Git e clonar o repositório
Agora vamos trazer o projeto do GitHub para dentro da máquina virtual.
7.1. Instalar Git
Execute:
sudo apt install git -y
Verifique:
git --version
7.2. Clonar o projeto
Primeiro, entre na pasta do Apache:
cd /var/www/html
Se ainda existir o arquivo padrão do Apache, podemos removê-lo:
sudo rm -f index.html
Agora clone seu repositório:
sudo git clone https://github.com/SEU_USUARIO/controle-estoque-php.git
Substitua SEU_USUARIO pelo usuário do GitHub.

O projeto ficará em:
/var/www/html/controle-estoque-php
Entre na pasta:
cd /var/www/html/controle-estoque-php
Confira:
ls
Você deverá encontrar:
assets
config
includes
index.php
create.php
edit.php
delete.php
database.sql
README.md
Clonagem concluída
Se o repositório for privado, será necessário autenticar o acesso ao GitHub. Para começar, recomendo deixá-lo público durante o desenvolvimento, sem colocar senhas ou credenciais nos arquivos versionados.
7.3. Ajustar as permissões
Como o projeto foi clonado com sudo, os arquivos podem pertencer ao administrador.

Execute:
sudo chown -R www-data:www-data /var/www/html/controle-estoque-php
Configure permissões:
sudo find /var/www/html/controle-estoque-php -type d -exec chmod 755 {} \;
sudo find /var/www/html/controle-estoque-php -type f -exec chmod 644 {} \;
Isso permite que o Apache leia os arquivos do projeto.
8. Criar o banco de dados
Vamos criar o banco de dados e o usuário que o PHP utilizará.

Entre no MariaDB:
sudo mariadb
Execute os comandos abaixo:

Criar o banco:
CREATE DATABASE controle_estoque
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
Criar o usuário:
CREATE USER 'estoque_user'@'localhost'
IDENTIFIED BY 'Estoque123@';
Dar permissão ao usuário:
GRANT ALL PRIVILEGES ON controle_estoque.*
TO 'estoque_user'@'localhost';
Sair:
EXIT;
Agora temos:
Informação	Valor
Banco	controle_estoque
Usuário	estoque_user
Senha	Estoque123@
Host	localhost
A senha acima é apenas um exemplo para o ambiente acadêmico. Você pode definir outra.
8.1. Importar a tabela de produtos
Entre na pasta do projeto:
cd /var/www/html/controle-estoque-php
Execute:
mysql -u estoque_user -p controle_estoque < database.sql
Digite a senha configurada anteriormente.

O arquivo SQL criará a tabela produtos, com as seguintes colunas:
Coluna	Tipo
id	INT
nome	VARCHAR
descricao	TEXT
categoria	VARCHAR
quantidade	INT
preco	DECIMAL
criado_em	TIMESTAMP
Ele também adicionará dois produtos de exemplo.
8.2. Conferir se o banco foi criado
Entre no banco:
mysql -u estoque_user -p
Execute:
USE controle_estoque;
Depois:
SHOW TABLES;
E:
SELECT * FROM produtos;
Se os dois produtos aparecerem, a criação e a importação funcionaram.
9. Configurar a conexão do PHP
Agora vamos conectar o projeto ao banco criado.

Entre na pasta de configuração:
cd /var/www/html/controle-estoque-php/config
Crie o arquivo:
sudo nano local.php
Insira:
<?php

return [
    'host' => 'localhost',
    'dbname' => 'controle_estoque',
    'username' => 'estoque_user',
    'password' => 'Estoque123@'
];
Salve com CTRL + O, Enter e saia com CTRL + X.

Atenção: aqui usamos localhost porque criamos o usuário MySQL associado a esse host. Isso evita problemas de correspondência entre o endereço TCP 127.0.0.1 e o acesso local por socket.

O projeto já possui o arquivo database.php, que carregará automaticamente local.php e fará a conexão.

Para proteger o arquivo de configuração:
sudo chown root:www-data local.php
sudo chmod 640 local.php
Assim, o Apache poderá ler as credenciais sem torná-las públicas para todos os usuários do sistema.
10. Configurar o Apache para www.meusistema.local
Agora vamos fazer o Apache reconhecer o endereço solicitado pelo professor.
10.1. Criar o Virtual Host
Execute:
sudo nano /etc/apache2/sites-available/meusistema.conf
Insira:
<VirtualHost *:80>

    ServerName www.meusistema.local

    DocumentRoot /var/www/html/controle-estoque-php

    <Directory /var/www/html/controle-estoque-php>
        Options FollowSymLinks
        AllowOverride None
        Require all granted
        DirectoryIndex index.php
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/meusistema_error.log
    CustomLog ${APACHE_LOG_DIR}/meusistema_access.log combined

</VirtualHost>
Salve o arquivo.
10.2. Ativar o Virtual Host
Execute:
sudo a2ensite meusistema.conf
Desative o site padrão:
sudo a2dissite 000-default.conf
Verifique se não há erros:
sudo apache2ctl configtest
O resultado esperado é:
Syntax OK
Reinicie:
sudo systemctl reload apache2
11. Configurar o endereço no Windows
Essa etapa é diferente da configuração do Apache.

O Apache já sabe que deve responder pelo endereço www.meusistema.local, mas o Windows ainda precisa descobrir para qual IP enviar a solicitação.

Vamos fazer isso utilizando o arquivo hosts.
11.1. Descobrir o IP do Debian
Na máquina virtual:
hostname -I
Exemplo:
192.168.1.105
Anote o endereço verdadeiro.
11.2. Alterar o arquivo hosts do Windows
No computador principal:
1. Pesquise por Bloco de Notas.
2. Clique com o botão direito.
3. Selecione Executar como administrador.
4. Clique em Arquivo → Abrir.
5. Acesse:
C:\Windows\System32\drivers\etc\hosts
6. Selecione a opção Todos os arquivos.
7. Abra o arquivo hosts.
Adicione no final:
192.168.1.105 www.meusistema.local
Troque o IP pelo endereço da sua VM.

Salve.
11.3. Limpar o cache DNS do Windows
Abra o Prompt de Comando como administrador e execute:
ipconfig /flushdns
Agora teste:
ping www.meusistema.local
O endereço IP exibido deverá ser o IP da sua máquina virtual.

Se o Windows não conseguir alcançar a máquina, verifique a configuração de rede do VirtualBox e se existe algum firewall bloqueando o acesso à porta 80.
12. Testar o sistema no navegador
Agora chegou a hora de verificar se tudo está funcionando.

No Windows, abra o navegador e digite:
Sistema de Controle de Estoque
www.meusistema.local
Acesso pela rede local, hospedado na máquina virtual Debian.
Você deverá visualizar a página de produtos.
codecanyon.net
Faça os seguintes testes:
1. Cadastre um produto chamado Mouse, com quantidade 10 e preço 35,00.
2. Verifique se ele aparece na listagem.
3. Edite a quantidade para 15.
4. Atualize a página e confira a alteração.
5. Exclua o produto.
6. Consulte novamente a tabela no MySQL.
Para confirmar diretamente pelo banco:
USE controle_estoque;

SELECT * FROM produtos;
13. Como atualizar o projeto pelo GitHub
Sempre que você fizer alterações no computador e enviar os arquivos para o GitHub, poderá atualizar a máquina virtual.

Na VM:
cd /var/www/html/controle-estoque-php
Depois:
sudo git pull origin main
E:
sudo systemctl reload apache2
O sistema estará atualizado.

Importante: não substitua o arquivo config/local.php nem coloque suas credenciais no GitHub. Ele é uma configuração local da máquina virtual.
14. Se você optar por NAT no VirtualBox
Caso não consiga utilizar Bridge, também é possível fazer o trabalho com NAT.

Nesse caso:
1. Desligue a VM.
2. Entre em Configurações → Rede → Adaptador 1.
3. Escolha NAT.
4. Abra Avançado → Redirecionamento de Portas.
5. Crie uma regra:
Campo	Valor
Nome	Apache
Protocolo	TCP
IP do hospedeiro	127.0.0.1
Porta do hospedeiro	8080
IP do convidado	Deixe vazio ou informe o IP da VM
Porta do convidado	80
Com essa configuração, o Windows acessará o servidor pelo próprio computador na porta 8080.

No arquivo hosts do Windows, adicione:
127.0.0.1 www.meusistema.local
E acesse:
http://www.meusistema.local:8080
Essa alternativa funciona, mas, se o professor exigir o endereço exatamente sem porta, prefira Bridge ou configure o redirecionamento de forma que a porta 80 do hospedeiro seja utilizada.
15. Resumo de toda a instalação no Debian
Esta é a sequência principal de comandos, para você ter como referência:
Etapa	Comando principal
Atualizar Debian	sudo apt update
Instalar Apache	sudo apt install apache2 -y
Instalar PHP	sudo apt install php libapache2-mod-php php-mysql -y
Instalar banco	sudo apt install default-mysql-server -y
Instalar Git	sudo apt install git -y
Clonar projeto	sudo git clone URL
Criar banco	CREATE DATABASE controle_estoque;
Importar SQL	mysql -u estoque_user -p controle_estoque < database.sql
Ativar site	sudo a2ensite meusistema.conf
Reiniciar Apache	sudo systemctl restart apache2
Minha recomendação: vamos fazer por etapas
Não recomendo executar todos os comandos de uma vez. É melhor concluir uma etapa, verificar se funcionou e só depois continuar.

Vamos começar verificando seu Debian.

Abra o terminal da máquina virtual e execute:
cat /etc/os-release
Depois me envie o resultado (pode ser uma captura de tela).

A partir dele, vamos fazer a instalação passo a passo, começando pela rede do VirtualBox e seguindo até conseguir abrir o sistema em www.meusistema.local. Assim, se algum comando apresentar erro, conseguiremos corrigi-lo antes de avançar.
