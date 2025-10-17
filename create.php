<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Adicionar cliente</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="create">
      <div class="form-group">
        <label for="nome">Nome do cliente:</label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome" required>
      </div>
      <div class="form-group">
        <label for="telefone">Telefone do cliente:</label>
        <input type="text" class="form-control" id="telefone" name="telefone" placeholder="Digite o telefone" required>
      </div>
      <div class="form-group">
        <label for="descricao_produto">Descrição do produto:</label>
        <textarea type="text" class="form-control" id="descricao_produto" name="descricao_produto" placeholder="Insira os detalhes do produto" rows="3"></textarea>
      </div>
      <div class="form-group">
        <label for="data_entrega">Data de entrega:</label>
        <input type="date" class="form-control" id="data_entrega" name="data_entrega" required>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
