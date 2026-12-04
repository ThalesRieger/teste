<?php
// Funções usadas em várias páginas.
if (session_status() === PHP_SESSION_NONE) session_start();

function e($texto) { return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8'); }
function brl($valor) { return 'R$ ' . number_format((float)$valor, 2, ',', '.'); }
function redirecionar($destino) { header('Location: ' . $destino); exit; }

function flash($msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function csrf_campo() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_validar() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sessão expirada. Volte à página anterior e tente de novo.');
    }
}

function logado() { return !empty($_SESSION['usuario_id']); }
function exigir_login() { if (!logado()) redirecionar('login.php'); }

// Gera o "slug" (texto para URL) de um título: "Rio de Janeiro" -> "rio-de-janeiro".
function slugify($texto) {
    $t = mb_strtolower(trim($texto), 'UTF-8');
    $t = strtr($t, [
        'á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a','é'=>'e','è'=>'e','ê'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u','ç'=>'c','ñ'=>'n',
    ]);
    $t = trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
    return $t !== '' ? $t : 'pacote';
}

// Slug que ainda não existe na tabela pacotes (a coluna slug é UNIQUE).
function slug_unico(PDO $pdo, $titulo, $ignorarId = 0) {
    $base = slugify($titulo);
    $slug = $base;
    $n = 2;
    $s = $pdo->prepare("SELECT COUNT(*) FROM pacotes WHERE slug = :s AND id <> :id");
    while (true) {
        $s->execute(['s' => $slug, 'id' => $ignorarId]);
        if (!$s->fetchColumn()) return $slug;
        $slug = $base . '-' . $n++;
    }
}

// Um cartão da lista de pacotes (usado na página inicial e em /pacotes.php).
// Espera as chaves: id, titulo, destino, duracao_dias, categoria, preco.
function linha_pacote(array $p) {
    $dias = (int)$p['duracao_dias'];
    ob_start(); ?>
    <li class="col-sm-6 col-lg-3">
      <a class="cartao-pacote" href="pacote.php?id=<?= (int)$p['id'] ?>">
        <span class="pacote-topo g<?= (int)$p['id'] % 4 ?>"><?= e(($p['destino'] ?? '') ?: $p['titulo']) ?></span>
        <span class="pacote-corpo">
          <strong class="pacote-titulo"><?= e($p['titulo']) ?></strong>
          <span class="small text-body-secondary"><?= $dias ?> <?= $dias === 1 ? 'dia' : 'dias' ?></span>
          <?php if (!empty($p['categoria'])): ?><span class="small text-body-secondary">Viagem <?= e(mb_strtolower($p['categoria'])) ?></span><?php endif; ?>
          <span class="pacote-preco"><small class="d-block fw-normal fs-6 text-body-secondary">a partir de</small><?= brl($p['preco']) ?></span>
        </span>
      </a>
    </li>
    <?php return ob_get_clean();
}

// Trecho de SQL que traz o(s) destino(s) de um pacote (tabela pacote_destinos).
const SQL_DESTINO = "(SELECT GROUP_CONCAT(d.nome ORDER BY pd.ordem SEPARATOR ', ')
    FROM pacote_destinos pd JOIN destinos d ON d.id = pd.destino_id
    WHERE pd.pacote_id = p.id)";
