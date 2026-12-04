<?php
require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    if (isset($_POST['excluir'])) {
        try {
            $pdo->prepare("DELETE FROM pacotes WHERE id = :id")->execute(['id' => (int)$_POST['excluir']]);
            flash('Pacote excluído.');
        } catch (PDOException $ex) {
            flash('Não foi possível excluir: há solicitações, reservas ou avaliações ligadas a este pacote. Desative-o em vez de excluir.');
        }
    } else {
        $titulo_p = trim($_POST['titulo'] ?? '');
        $raw = trim($_POST['preco'] ?? '');
        if (strpos($raw, ',') !== false) $raw = str_replace('.', '', $raw); // 1.500,00 -> 1500,00
        $preco = (float)str_replace(',', '.', $raw);
        $destinoId = (int)($_POST['destino_id'] ?? 0);
        $tipoId = (int)($_POST['tipo_viagem_id'] ?? 0);
        $id = (int)($_POST['id'] ?? 0);

        if ($titulo_p === '' || $preco < 0) {
            flash('Informe um título e um preço válido.');
            redirecionar('painel_pacotes.php' . ($id ? '?editar=' . $id : ''));
        }

        $campos = [
            'titulo' => $titulo_p,
            'descricao' => trim($_POST['descricao'] ?? ''),
            'inclui' => trim($_POST['inclui'] ?? ''),
            'nao_inclui' => trim($_POST['nao_inclui'] ?? ''),
            'tipo' => $tipoId ?: null,
            'preco' => $preco,
            'duracao' => max(1, (int)($_POST['duracao_dias'] ?? 1)),
            'destaque' => isset($_POST['destaque']) ? 1 : 0,
            'ativo' => isset($_POST['ativo']) ? 1 : 0,
        ];

        $pdo->beginTransaction();
        try {
            if ($id) {
                $campos['id'] = $id;
                $pdo->prepare("UPDATE pacotes SET titulo=:titulo, descricao=:descricao, inclui=:inclui, nao_inclui=:nao_inclui,
                    tipo_viagem_id=:tipo, preco_base=:preco, duracao_dias=:duracao, destaque=:destaque, ativo=:ativo
                    WHERE id=:id")->execute($campos);
            } else {
                $campos['slug'] = slug_unico($pdo, $titulo_p);
                $pdo->prepare("INSERT INTO pacotes (titulo, slug, descricao, inclui, nao_inclui, tipo_viagem_id, preco_base, duracao_dias, destaque, ativo)
                    VALUES (:titulo, :slug, :descricao, :inclui, :nao_inclui, :tipo, :preco, :duracao, :destaque, :ativo)")->execute($campos);
                $id = (int)$pdo->lastInsertId();
            }
            // Destino principal do pacote (tabela pacote_destinos)
            $pdo->prepare("DELETE FROM pacote_destinos WHERE pacote_id = :p")->execute(['p' => $id]);
            if ($destinoId) {
                $pdo->prepare("INSERT INTO pacote_destinos (pacote_id, destino_id, ordem) VALUES (:p, :d, 1)")
                    ->execute(['p' => $id, 'd' => $destinoId]);
            }
            $pdo->commit();
            flash('Pacote salvo.');
        } catch (Throwable $ex) {
            $pdo->rollBack();
            flash('Não foi possível salvar o pacote.');
        }
    }
    redirecionar('painel_pacotes.php');
}

$edit = null;
if (isset($_GET['editar'])) {
    $s = $pdo->prepare("SELECT p.*, (SELECT pd.destino_id FROM pacote_destinos pd
            WHERE pd.pacote_id = p.id ORDER BY pd.ordem LIMIT 1) AS destino_id
        FROM pacotes p WHERE p.id = :id");
    $s->execute(['id' => (int)$_GET['editar']]);
    $edit = $s->fetch() ?: null;
}
$destinos = $pdo->query("SELECT id, nome FROM destinos WHERE ativo = 1 ORDER BY nome")->fetchAll();
$tipos = $pdo->query("SELECT id, nome FROM tipos_viagem ORDER BY nome")->fetchAll();
$lista = $pdo->query("SELECT p.id, p.titulo, p.preco_base, p.ativo, p.destaque,
        " . SQL_DESTINO . " AS destino, t.nome AS categoria
    FROM pacotes p
    LEFT JOIN tipos_viagem t ON t.id = p.tipo_viagem_id
    ORDER BY p.id DESC")->fetchAll();

$titulo = 'Gerenciar pacotes';
$raiz = '../';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="container py-5">
  <h1>Gerenciar pacotes</h1>

  <form method="post" class="card card-body shadow-sm mb-4"><?= csrf_campo() ?>
    <h2><?= $edit ? 'Editar pacote' : 'Novo pacote' ?></h2>
    <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">

    <label class="form-label mt-2" for="titulo">Título</label>
    <input class="form-control" id="titulo" name="titulo" required maxlength="200" value="<?= e($edit['titulo'] ?? '') ?>">

    <label class="form-label mt-2" for="descricao">Descrição</label>
    <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= e($edit['descricao'] ?? '') ?></textarea>

    <div class="duas">
      <div><label class="form-label mt-2" for="inclui">O que está incluído</label>
        <textarea class="form-control" id="inclui" name="inclui" rows="3"><?= e($edit['inclui'] ?? '') ?></textarea></div>
      <div><label class="form-label mt-2" for="nao_inclui">O que não está incluído</label>
        <textarea class="form-control" id="nao_inclui" name="nao_inclui" rows="3"><?= e($edit['nao_inclui'] ?? '') ?></textarea></div>
    </div>

    <div class="duas">
      <div><label class="form-label mt-2" for="destino_id">Destino</label>
        <select class="form-select" id="destino_id" name="destino_id">
          <option value="0">Sem destino</option>
          <?php foreach ($destinos as $d): ?>
          <option value="<?= (int)$d['id'] ?>" <?= (int)($edit['destino_id'] ?? 0) === (int)$d['id'] ? 'selected' : '' ?>><?= e($d['nome']) ?></option><?php endforeach; ?></select></div>
      <div><label class="form-label mt-2" for="tipo_viagem_id">Tipo de viagem</label>
        <select class="form-select" id="tipo_viagem_id" name="tipo_viagem_id">
          <option value="0">Sem tipo</option>
          <?php foreach ($tipos as $t): ?>
          <option value="<?= (int)$t['id'] ?>" <?= (int)($edit['tipo_viagem_id'] ?? 0) === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['nome']) ?></option><?php endforeach; ?></select></div>
    </div>

    <div class="duas">
      <div><label class="form-label mt-2" for="preco">Preço por pessoa (R$)</label>
        <input class="form-control" id="preco" name="preco" required value="<?= e($edit['preco_base'] ?? '') ?>"></div>
      <div><label class="form-label mt-2" for="dur">Duração (dias)</label>
        <input class="form-control" id="dur" type="number" name="duracao_dias" min="1" value="<?= (int)($edit['duracao_dias'] ?? 1) ?>"></div>
    </div>

    <label class="d-flex gap-2 mb-2"><input class="form-check-input flex-shrink-0 mt-1" type="checkbox" name="ativo" <?= ($edit['ativo'] ?? 1) ? 'checked' : '' ?>> Visível no site</label>
    <label class="d-flex gap-2 mb-2"><input class="form-check-input flex-shrink-0 mt-1" type="checkbox" name="destaque" <?= ($edit['destaque'] ?? 0) ? 'checked' : '' ?>> Mostrar na página inicial</label>

    <p>
      <button class="btn btn-primary">Salvar pacote</button>
      <?php if ($edit): ?><a class="link-simples" href="painel_pacotes.php">Cancelar edição</a><?php endif; ?>
    </p>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle bg-white">
      <thead><tr><th>Título</th><th>Destino</th><th>Tipo</th><th>Preço</th><th>Situação</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($lista as $p): ?>
        <tr>
          <td><?= e($p['titulo']) ?></td><td><?= e($p['destino']) ?></td><td><?= e($p['categoria']) ?></td>
          <td><?= brl($p['preco_base']) ?></td>
          <td><?= $p['ativo'] ? 'Visível' : 'Oculto' ?><?= $p['destaque'] ? ', destaque' : '' ?></td>
          <td class="acoes">
            <a class="link-simples" href="?editar=<?= (int)$p['id'] ?>">Editar</a>
            <form method="post" onsubmit="return confirm('Excluir este pacote?')"><?= csrf_campo() ?>
              <button class="btn btn-link btn-sm text-danger p-0" name="excluir" value="<?= (int)$p['id'] ?>">Excluir</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
