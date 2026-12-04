<?php
require __DIR__ . '/includes/conexao.php';
require __DIR__ . '/includes/funcoes.php';

$cat = (int)($_GET['categoria'] ?? 0);
$q = trim($_GET['q'] ?? '');

$sql = "SELECT p.id, p.titulo, p.preco_base AS preco, p.duracao_dias,
               " . SQL_DESTINO . " AS destino, t.nome AS categoria
        FROM pacotes p
        LEFT JOIN tipos_viagem t ON t.id = p.tipo_viagem_id
        WHERE p.ativo = 1";
$params = [];

if ($cat > 0) { $sql .= " AND p.tipo_viagem_id = :cat"; $params['cat'] = $cat; }
if ($q !== '') {
    $sql .= " AND (p.titulo LIKE :q1 OR EXISTS (
                SELECT 1 FROM pacote_destinos pd JOIN destinos d ON d.id = pd.destino_id
                WHERE pd.pacote_id = p.id AND d.nome LIKE :q2))";
    $params['q1'] = $params['q2'] = "%$q%";
}
$sql .= " ORDER BY p.titulo";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pacotes = $stmt->fetchAll();
$categorias = $pdo->query("SELECT id, nome FROM tipos_viagem ORDER BY nome")->fetchAll();

$titulo = 'Pacotes';
include __DIR__ . '/includes/cabecalho.php';
?>
<div class="container py-5">
  <h1>Pacotes de viagem</h1>

  <form class="busca" method="get">
    <?php if ($cat): ?><input type="hidden" name="categoria" value="<?= $cat ?>"><?php endif; ?>
    <label class="visually-hidden" for="q">Buscar</label>
    <input class="form-control" type="search" id="q" name="q" placeholder="Destino ou nome do pacote" value="<?= e($q) ?>">
    <button class="btn btn-primary">Buscar</button>
  </form>

  <nav class="filtros" aria-label="Tipos de viagem">
    <a href="pacotes.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>" <?= $cat === 0 ? 'aria-current="true"' : '' ?>>Todos</a>
    <?php foreach ($categorias as $c): ?>
      <a href="pacotes.php?categoria=<?= (int)$c['id'] ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>" <?= (int)$c['id'] === $cat ? 'aria-current="true"' : '' ?>><?= e($c['nome']) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if (!$pacotes): ?>
    <p class="vazio">Nenhum pacote encontrado. Tente outro destino ou <a href="pacotes.php">veja todos</a>.</p>
  <?php else: ?>
    <ul class="row g-4 list-unstyled">
      <?php foreach ($pacotes as $p) echo linha_pacote($p); ?>
    </ul>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/includes/rodape.php'; ?>
