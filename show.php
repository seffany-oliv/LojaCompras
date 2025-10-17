<?php
  include_once("templates/header.php");
?>
  <div class="container" id="view-cliente-container"> 
    <?php include_once("templates/backbtn.html"); ?>
    <h1 id="main-title"><?= $clientes["nome"] ?></h1>
    <p class="bold">Telefone:</p>
    <p class="form-control"><?= $clientes["telefone"] ?></p>
    <p class="bold">Descrição do produto:</p>
    <p class="form-control" id="descricao_produto" name="descricao_produto" rows="3"><?= $clientes['descricao_produto'] ?></p>
    <p class="bold">Data de entrega:</p>
    <p class="form-control"><?= date("d/m/Y", strtotime($clientes["data_entrega"])) ?></p>
  </div>
<?php
  include_once("templates/footer.php");
?>
