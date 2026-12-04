# Horizonte Livre Turismo (PHP + PDO + MySQL)

## Estrutura de pastas

    horizonte-livre-turismo/
    ├── index.php            Página inicial
    ├── pacotes.php          Lista e busca de pacotes
    ├── pacote.php           Detalhe do pacote e pedido de orçamento
    ├── servicos.php         Serviços e formas de pagamento
    ├── admin/               Área restrita (equipe)
    │   ├── login.php
    │   ├── logout.php
    │   ├── painel.php           Solicitações de orçamento
    │   └── painel_pacotes.php   Gerenciar pacotes
    ├── includes/            Arquivos compartilhados (não abrir direto)
    │   ├── conexao.php          Acesso ao banco
    │   ├── funcoes.php
    │   ├── cabecalho.php
    │   └── rodape.php
    ├── assets/
    │   ├── css/estilo.css       (coloque aqui o seu CSS)
    │   └── js/menu.js           (coloque aqui o seu JS)
    ├── sql/
    │   ├── horizonte_livre_turismo.sql   Estrutura do banco
    │   └── dados_exemplo.sql             Dados de exemplo (só desenvolvimento)
    └── scripts/             Ferramentas de terminal
        ├── criar_admin.php
        └── estrutura.php

As pastas `includes`, `sql` e `scripts` têm um `.htaccess` que bloqueia o acesso
pelo navegador (Apache 2.4, como no XAMPP).

## Como usar (desenvolvimento, XAMPP)
1. Copie a pasta `horizonte-livre-turismo` para o `htdocs` e ligue Apache e MySQL.
2. Coloque `estilo.css` em `assets/css/` e `menu.js` em `assets/js/`.
3. No phpMyAdmin, importe `sql/horizonte_livre_turismo.sql` e depois `sql/dados_exemplo.sql`.
4. `includes/conexao.php` aponta para `localhost`, usuário `root`, sem senha. Ajuste se necessário.
5. Crie o admin, a partir da pasta do site: `php scripts/criar_admin.php "Nome" email senha`.
   Depois apague `scripts/criar_admin.php`.
6. Acesse http://localhost/horizonte-livre-turismo/ e a área restrita em `/admin/login.php`.

Para publicar: troque os dados de `includes/conexao.php` pelos do servidor final.
"# teste" 
