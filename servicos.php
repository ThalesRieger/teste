<?php
require __DIR__ . '/includes/conexao.php';
require __DIR__ . '/includes/funcoes.php';

// O banco (horizonte_livre_turismo.sql) não tem tabela de serviços;
// esta página é institucional e usa o conteúdo definido no plano de negócio.
$servicos = [
    ['Pacotes turísticos', 'Pacotes nacionais com transporte, hospedagem e roteiro organizados, para diferentes perfis de viajante.'],
    ['Planejamento de viagens', 'Ajudamos a escolher o destino e a organizar datas, hospedagem e passeios.'],
    ['Roteiros personalizados', 'Personalização controlada: você escolhe passeios adicionais e upgrades entre opções já definidas.'],
    ['Intermediação de serviços', 'Passagens, hospedagem, transporte local, passeios, guias e seguro viagem reunidos em um só atendimento.'],
    ['Atendimento ao cliente', 'Suporte do planejamento até a volta para casa, por site, e-mail, telefone e redes sociais.'],
];

$pagamentos = [
    ['PIX', 'Pagamento à vista com 5% de desconto e confirmação imediata.'],
    ['Cartão de crédito', 'Parcelamento sem juros em até 8x (viagens de menor valor) ou até 10x (viagens de maior valor).'],
    ['Boleto bancário', '5% de desconto, com prazo de até 9 meses para quitação.'],
    ['Carteira digital', 'Alternativa prática para pagar online, com saldo em conta ou cartões cadastrados.'],
];

$titulo = 'Serviços';
include __DIR__ . '/includes/cabecalho.php';
?>
<div class="container py-5" style="max-width:820px">
  <h1>Serviços</h1>
  <p class="intro">O que fazemos para a sua viagem acontecer.</p>
  <dl class="servicos">
    <?php foreach ($servicos as [$t, $d]): ?>
      <div><dt><?= e($t) ?></dt><dd><?= e($d) ?></dd></div>
    <?php endforeach; ?>
  </dl>

  <h2>Formas de pagamento</h2>
  <dl class="servicos">
    <?php foreach ($pagamentos as [$t, $d]): ?>
      <div><dt><?= e($t) ?></dt><dd><?= e($d) ?></dd></div>
    <?php endforeach; ?>
  </dl>

  <p><a class="btn btn-primary" href="pacotes.php">Ver pacotes</a></p>
</div>
<?php include __DIR__ . '/includes/rodape.php'; ?>
