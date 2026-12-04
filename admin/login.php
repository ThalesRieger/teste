<?php
require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../includes/funcoes.php';

if (logado()) redirecionar('painel.php');

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    // Só usuários ativos com perfil de equipe entram na área restrita.
    $stmt = $pdo->prepare("SELECT id, nome, senha_hash FROM usuarios
        WHERE email = :email AND ativo = 1 AND perfil IN ('atendente','admin')");
    $stmt->execute(['email' => trim($_POST['email'] ?? '')]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($_POST['senha'] ?? '', $usuario['senha_hash'])) {
        session_regenerate_id(true);
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        redirecionar('painel.php');
    }
    $erro = 'E-mail ou senha incorretos.';
}

$titulo = 'Entrar';
$raiz = '../';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="container py-5" style="max-width:440px"><div class="card card-body shadow-sm p-4">
  <h1>Área restrita</h1>
  <?php if ($erro): ?><p class="alert alert-danger py-2" role="alert"><?= e($erro) ?></p><?php endif; ?>
  <form method="post"><?= csrf_campo() ?>
    <label class="form-label mt-2" for="email">E-mail</label>
    <input class="form-control" type="email" id="email" name="email" required autofocus>
    <label class="form-label mt-2" for="senha">Senha</label>
    <input class="form-control" type="password" id="senha" name="senha" required>
    <button class="btn btn-primary w-100">Entrar</button>
  </form>
</div></div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
