<?php
require __DIR__ . '/../includes/conexao.php';
require __DIR__ . '/../includes/funcoes.php';
exigir_login();

// Valores aceitos pela coluna solicitacoes_orcamento.status
$status_lista = [
    'novo' => 'Novo',
    'em_atendimento' => 'Em atendimento',
    'proposta_enviada' => 'Proposta enviada',
    'convertido' => 'Convertido em venda',
    'perdido' => 'Perdido',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $status = $_POST['status'] ?? '';
    if (isset($status_lista[$status])) {
        $pdo->prepare("UPDATE solicitacoes_orcamento SET status = :s, atendente_id = :u WHERE id = :id")
            ->execute(['s' => $status, 'u' => $_SESSION['usuario_id'], 'id' => (int)$_POST['id']]);
        flash('Status atualizado.');
    }
    redirecionar('painel.php');
}

$linhas = $pdo->query("SELECT s.id, s.criado_em, s.nome_contato, s.email_contato, s.telefone_contato,
        s.qtd_adultos, s.qtd_criancas, s.status, s.mensagem, s.data_ida_prevista, p.titulo
    FROM solicitacoes_orcamento s
    LEFT JOIN pacotes p ON p.id = s.pacote_id
    ORDER BY s.criado_em DESC")->fetchAll();

$titulo = 'Solicitações';
$raiz = '../';
include __DIR__ . '/../includes/cabecalho.php';
?>
<div class="container py-5">
  <h1>Solicitações de orçamento</h1>
  <div class="table-responsive">
    <table class="table table-hover align-middle bg-white">
      <thead><tr><th>Data</th><th>Cliente</th><th>Contato</th><th>Pacote</th><th>Pessoas</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($linhas as $r): ?>
        <tr>
          <td><?= e(date('d/m/Y H:i', strtotime($r['criado_em']))) ?></td>
          <td><?= e($r['nome_contato']) ?></td>
          <td><?= e($r['email_contato']) ?><br><small><?= e($r['telefone_contato']) ?></small></td>
          <td><?= e($r['titulo'] ?? 'Viagem personalizada') ?>
            <?php if ($r['data_ida_prevista']): ?><br><small>Ida prevista: <?= e(date('d/m/Y', strtotime($r['data_ida_prevista']))) ?></small><?php endif; ?>
            <?php if ($r['mensagem']): ?><br><small><?= e($r['mensagem']) ?></small><?php endif; ?></td>
          <td><?= (int)$r['qtd_adultos'] + (int)$r['qtd_criancas'] ?></td>
          <td>
            <form method="post" class="status-form"><?= csrf_campo() ?>
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <label class="visually-hidden" for="st<?= (int)$r['id'] ?>">Status</label>
              <select class="form-select" name="status" id="st<?= (int)$r['id'] ?>">
                <?php foreach ($status_lista as $k => $v): ?>
                  <option value="<?= $k ?>" <?= $k === $r['status'] ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary btn-sm">Salvar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; if (!$linhas): ?>
        <tr><td colspan="6" class="vazio">Nenhuma solicitação ainda.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/rodape.php'; ?>
