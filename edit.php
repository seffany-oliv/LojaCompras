<?php
  include_once("templates/header.php");
?>
  <div class="container">
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title">Editar cliente</h1>
    <form id="create-form" action="<?= $BASE_URL ?>config/process.php" method="POST">
      <input type="hidden" name="type" value="edit">
      <input type="hidden" name="id" value="<?= $clientes['id'] ?>">
      <div class="form-group">
        <label for="nome">Nome do cliente:</label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite o nome" value="<?= $clientes['nome'] ?>" required>
      </div>
      <div class="form-group">
        <label for="phone">Telefone do contato:</label>
        <input type="text" class="form-control" id="telefone" name="telefone" placeholder="Digite o telefone" value="<?= $clientes['telefone'] ?>" required>
      </div>
      <div class="form-group">
        <label for="observations">Descrição do produto:</label>
        <textarea type="text" class="form-control" id="descricao_produto" name="descricao_produto" placeholder="Insira as informações do produto" rows="3"><?= $clientes['descricao_produto'] ?></textarea>
      </div>
      <div class="form-group">
        <label for="data_entrega">Data de entrega:</label>
        <input type="date" class="form-control" id="data_entrega" name="data_entrega" required>
      </div>
      <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>
  </div>
<?php
  include_once("templates/footer.php");
?>
