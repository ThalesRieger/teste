<?php $raiz = $raiz ?? ''; ?>
</main>
<footer class="rodape mt-5 py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <strong class="marca fs-4">Horizonte Livre Turismo</strong>
        <p class="mb-2">Liberdade de viajar, praticidade de planejar.</p>
        <small>Horizonte Livre Turismo Agência de Viagens LTDA. CNPJ 12.345.678/0001-90</small>
      </div>
      <div class="col-6 col-md-3">
        <h2 class="h6">Navegue</h2>
        <ul class="list-unstyled mb-0">
          <li><a href="<?= $raiz ?>pacotes.php">Pacotes</a></li>
          <li><a href="<?= $raiz ?>servicos.php">Serviços</a></li>
          <li><a href="<?= $raiz ?>admin/login.php">Área restrita</a></li>
        </ul>
      </div>
      <div class="col-6 col-md-3">
        <h2 class="h6">Pagamento</h2>
        <p class="mb-0">PIX, cartão, boleto e carteira digital.</p>
      </div>
    </div>
    <p class="mt-4 mb-0 small">© <?= date('Y') ?> Horizonte Livre Turismo</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
