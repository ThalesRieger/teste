<?php
require __DIR__ . '/includes/conexao.php';
require __DIR__ . '/includes/funcoes.php';

$destaques = $pdo->query("SELECT p.id, p.titulo, p.preco_base AS preco, p.duracao_dias,
        " . SQL_DESTINO . " AS destino, t.nome AS categoria
    FROM pacotes p
    LEFT JOIN tipos_viagem t ON t.id = p.tipo_viagem_id
    WHERE p.ativo = 1 AND p.destaque = 1
    ORDER BY p.id DESC LIMIT 4")->fetchAll();

$titulo = 'Início';
include __DIR__ . '/includes/cabecalho.php';
?>
<section class="hero">
  <div class="container">
    <h1>Você escolhe para onde. A gente cuida do resto.</h1>
    <p>Pacotes prontos e roteiros sob medida, com atendimento de gente de verdade do primeiro contato até a volta pra casa.</p>
    <a class="btn btn-warning" href="pacotes.php">Ver pacotes</a>
    <a class="btn btn-outline-light" href="servicos.php">Como ajudamos</a>
  </div>
</section>

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <h2>Pacotes em destaque</h2>
    <a class="link-simples" href="pacotes.php">Ver todos os pacotes</a>
  </div>
  <?php if ($destaques): ?>
    <ul class="row g-4 list-unstyled">
      <?php foreach ($destaques as $p) echo linha_pacote($p); ?>
    </ul>
  <?php else: ?>
    <p class="vazio">Ainda não há pacotes em destaque. Volte em breve.</p>
  <?php endif; ?>
</section>

<section class="container py-5">
  <h2 class="mb-4">Por que viajar com a Horizonte Livre</h2>
  <div class="row g-4">
    <div class="col-md-6 col-lg-3"><h3 class="h5">Praticidade</h3><p class="mb-0">Transporte, hospedagem e roteiro reunidos em um só pacote.</p></div>
    <div class="col-md-6 col-lg-3"><h3 class="h5">Personalização controlada</h3><p class="mb-0">Escolha passeios adicionais e upgrades entre opções já definidas.</p></div>
    <div class="col-md-6 col-lg-3"><h3 class="h5">Turismo sustentável</h3><p class="mb-0">Roteiros que valorizam a natureza e os lugares visitados.</p></div>
    <div class="col-md-6 col-lg-3"><h3 class="h5">Parceiros confiáveis</h3><p class="mb-0">Fornecedores selecionados para uma viagem mais segura.</p></div>
  </div>
</section>

<section class="faixa">
  <div class="container py-5">
    <h2>Como funciona</h2>
    <ol class="passos">
      <li><strong>Você conta o que procura.</strong> Escolha um pacote ou descreva a viagem que tem em mente.</li>
      <li><strong>Enviamos um orçamento.</strong> Valores e o que está incluso, sem letra miúda.</li>
      <li><strong>Ajustamos até ficar certo.</strong> Datas, hospedagem e passeios mudam até você aprovar.</li>
    </ol>
  </div>
</section>
<section class="pagamento">
  <div class="container">
    <h2 class="mb-4">Pague do seu jeito</h2>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3"><strong>PIX</strong>5% de desconto no pagamento à vista.</div>
      <div class="col-md-6 col-lg-3"><strong>Cartão de crédito</strong>Em até 8x ou 10x sem juros, conforme o valor da viagem.</div>
      <div class="col-md-6 col-lg-3"><strong>Boleto</strong>5% de desconto e até 9 meses para quitar.</div>
      <div class="col-md-6 col-lg-3"><strong>Carteira digital</strong>Pague online com saldo ou cartões cadastrados.</div>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/rodape.php'; ?>
