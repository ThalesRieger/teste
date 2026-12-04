<?php
require __DIR__ . '/includes/conexao.php';
require __DIR__ . '/includes/funcoes.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, t.nome AS categoria, " . SQL_DESTINO . " AS destino
    FROM pacotes p
    LEFT JOIN tipos_viagem t ON t.id = p.tipo_viagem_id
    WHERE p.id = :id AND p.ativo = 1");
$stmt->execute(['id' => $id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit('Pacote não encontrado.'); }

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_validar();
    $nome = mb_substr(trim($_POST['nome'] ?? ''), 0, 150);
    $email = mb_substr(trim($_POST['email'] ?? ''), 0, 150);
    $tel = mb_substr(trim($_POST['telefone'] ?? ''), 0, 20);
    $pessoas = (int)($_POST['num_pessoas'] ?? 1);
    $data = ($_POST['data_prevista'] ?? '') ?: null;
    $msg = trim($_POST['mensagem'] ?? '');
    $lgpd = isset($_POST['lgpd']);

    if ($nome === '') $erros[] = 'Informe seu nome.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Informe um e-mail válido.';
    if ($pessoas < 1 || $pessoas > 50) $erros[] = 'O número de pessoas deve ficar entre 1 e 50.';
    if ($data !== null && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) $erros[] = 'Data prevista inválida.';
    if (!$lgpd) $erros[] = 'Para enviar o pedido, é preciso concordar com o uso dos seus dados para contato.';

    if (!$erros) {
        $pdo->beginTransaction();
        try {
            $s = $pdo->prepare("SELECT id FROM clientes WHERE email = :e ORDER BY id LIMIT 1");
            $s->execute(['e' => $email]);
            $clienteId = $s->fetchColumn();
            if ($clienteId) {
                $pdo->prepare("UPDATE clientes SET nome = :n, telefone = :t, consentimento_lgpd_em = NOW() WHERE id = :id")
                    ->execute(['n' => $nome, 't' => $tel, 'id' => $clienteId]);
            } else {
                $pdo->prepare("INSERT INTO clientes (nome, email, telefone, consentimento_lgpd_em) VALUES (:n, :e, :t, NOW())")
                    ->execute(['n' => $nome, 'e' => $email, 't' => $tel]);
                $clienteId = $pdo->lastInsertId();
            }
            $pdo->prepare("INSERT INTO solicitacoes_orcamento
                    (cliente_id, nome_contato, email_contato, telefone_contato, pacote_id, tipo_viagem_id,
                     data_ida_prevista, qtd_adultos, mensagem, origem)
                VALUES (:c, :n, :e, :t, :p, :tv, :d, :q, :m, 'site')")
                ->execute(['c' => $clienteId, 'n' => $nome, 'e' => $email, 't' => $tel, 'p' => $id,
                           'tv' => $p['tipo_viagem_id'], 'd' => $data, 'q' => $pessoas, 'm' => $msg]);
            $pdo->commit();
            flash('Pedido enviado. Respondemos por e-mail ou telefone em até um dia útil.');
            redirecionar('pacote.php?id=' . $id);
        } catch (Throwable $ex) {
            $pdo->rollBack();
            $erros[] = 'Não foi possível enviar o pedido. Tente de novo em instantes.';
        }
    }
}

$r = $pdo->prepare("SELECT dia, titulo, descricao FROM roteiro_dias WHERE pacote_id = :id ORDER BY dia");
$r->execute(['id' => $id]);
$roteiro = $r->fetchAll();

$sd = $pdo->prepare("SELECT data_saida, data_retorno, (vagas_total - vagas_ocupadas) AS vagas, preco_especial
    FROM saidas_pacote
    WHERE pacote_id = :id AND status = 'aberta' AND data_saida >= CURDATE()
    ORDER BY data_saida LIMIT 6");
$sd->execute(['id' => $id]);
$saidas = $sd->fetchAll();

$titulo = $p['titulo'];
$dias = (int)$p['duracao_dias'];
$precoPix = (float)$p['preco_base'] * 0.95;
include __DIR__ . '/includes/cabecalho.php';
?>
<div class="container py-5">
  <p class="trilha"><a href="pacotes.php">Pacotes</a> / <?= e($p['categoria'] ?? 'Viagem') ?></p>
  <div class="row g-5">
    <article class="col-lg-7">
      <h1><?= e($p['titulo']) ?></h1>
      <p class="pacote-meta"><?= $p['destino'] ? e($p['destino']) . ', ' : '' ?><?= $dias ?> <?= $dias === 1 ? 'dia' : 'dias' ?></p>
      <p class="preco-grande"><small>a partir de</small> <?= brl($p['preco_base']) ?> <small>por pessoa</small></p>
      <p class="pacote-meta">Pagando à vista no PIX: <?= brl($precoPix) ?> por pessoa (5% de desconto).</p>
      <div class="texto"><?= nl2br(e($p['descricao'])) ?></div>

      <?php if (!empty($p['inclui'])): ?>
        <h2>O que está incluído</h2>
        <div class="texto"><?= nl2br(e($p['inclui'])) ?></div>
      <?php endif; ?>
      <?php if (!empty($p['nao_inclui'])): ?>
        <h2>O que não está incluído</h2>
        <div class="texto"><?= nl2br(e($p['nao_inclui'])) ?></div>
      <?php endif; ?>

      <?php if ($roteiro): ?>
        <h2>Roteiro</h2>
        <ol class="ps-3">
          <?php foreach ($roteiro as $d): ?>
            <li><strong>Dia <?= (int)$d['dia'] ?>: <?= e($d['titulo']) ?></strong> <?= e($d['descricao']) ?></li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>

      <?php if ($saidas): ?>
        <h2>Próximas saídas</h2>
        <ul>
          <?php foreach ($saidas as $s): ?>
            <li><?= e(date('d/m/Y', strtotime($s['data_saida']))) ?> a <?= e(date('d/m/Y', strtotime($s['data_retorno']))) ?>
              (<?= (int)$s['vagas'] ?> vagas<?= $s['preco_especial'] !== null ? ', ' . brl($s['preco_especial']) . ' por pessoa' : '' ?>)</li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </article>

    <aside class="col-lg-5"><div class="card card-body shadow-sm p-4">
      <h2>Pedir orçamento</h2>
      <?php foreach ($erros as $er): ?><p class="alert alert-danger py-2" role="alert"><?= e($er) ?></p><?php endforeach; ?>
      <form method="post"><?= csrf_campo() ?>
        <label class="form-label mt-2" for="nome">Nome</label>
        <input class="form-control" id="nome" name="nome" required value="<?= e($_POST['nome'] ?? '') ?>">

        <label class="form-label mt-2" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">

        <label class="form-label mt-2" for="tel">Telefone</label>
        <input class="form-control" id="tel" name="telefone" maxlength="20" value="<?= e($_POST['telefone'] ?? '') ?>">

        <div class="duas">
          <div><label class="form-label mt-2" for="pes">Pessoas</label>
            <input class="form-control" type="number" id="pes" name="num_pessoas" min="1" max="50" value="<?= (int)($_POST['num_pessoas'] ?? 1) ?>"></div>
          <div><label class="form-label mt-2" for="dt">Data prevista</label>
            <input class="form-control" type="date" id="dt" name="data_prevista" value="<?= e($_POST['data_prevista'] ?? '') ?>"></div>
        </div>

        <label class="form-label mt-2" for="msg">Mensagem</label>
        <textarea class="form-control" id="msg" name="mensagem" rows="3"><?= e($_POST['mensagem'] ?? '') ?></textarea>

        <label class="d-flex gap-2 mb-2"><input class="form-check-input flex-shrink-0 mt-1" type="checkbox" name="lgpd" <?= isset($_POST['lgpd']) ? 'checked' : '' ?>>
          Concordo em ser contatado(a) com os dados informados para receber este orçamento.</label>

        <button class="btn btn-warning w-100">Enviar pedido</button>
      </form>
    </div></aside>
  </div>
</div>
<?php include __DIR__ . '/includes/rodape.php'; ?>
