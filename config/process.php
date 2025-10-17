<?php

  session_start();

  include_once("connection.php");
  include_once("url.php");

  $data = $_POST;

  // MODIFICAÇÕES NO BANCO
  if(!empty($data)) {

    // Criar contato
    if($data["type"] === "create") {

      $nome = $data["nome"];
      $telefone = $data["telefone"];
      $descricao_produto = $data["descricao_produto"];
      $data_entrega = $data["data_entrega"];
      

      $query = "INSERT INTO clientes (nome, telefone, descricao_produto, data_entrega) VALUES (:nome, :telefone, :descricao_produto, :data_entrega)";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":nome", $nome);
      $stmt->bindParam(":telefone", $telefone);
      $stmt->bindParam(":descricao_produto", $descricao_produto);
      $stmt->bindParam(":data_entrega", $data_entrega);

      try {

        $stmt->execute();

        $_SESSION["msg"] = "Contato criado com sucesso!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    } else if($data["type"] === "edit") {

      $nome = $data["nome"];
      $telefone = $data["telefone"];
      $descricao_produto = $data["descricao_produto"];
      $id = $data["id"];
      $data_entrega = $data["data_entrega"];

      $query = "UPDATE clientes
                SET nome = :nome, telefone = :telefone, descricao_produto = :descricao_produto, data_entrega = :data_entrega 
                WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":nome", $nome);
      $stmt->bindParam(":telefone", $telefone);
      $stmt->bindParam(":descricao_produto", $descricao_produto);
      $stmt->bindParam(":id", $id);
      $stmt->bindParam(":data_entrega", $data_entrega); 

      try {

        $stmt->execute();
        $_SESSION["msg"] = "Contato atualizado com sucesso!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    } else if($data["type"] === "delete") {

      $id= $data["id"];

      $query = "DELETE FROM clientes WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":id", $id);
      
      try {

        $stmt->execute();
        $_SESSION["msg"] = "Contato removido com sucesso!";
    
      } catch(PDOException $e) {
        // erro na conexão
        $error = $e->getMessage();
        echo "Erro: $error";
      }

    }

    // Redirect HOME
    header("Location:" . $BASE_URL . "../index.php");

  // SELEÇÃO DE DADOS
  } else {
    
    $id;

    if(!empty($_GET)) {
      $id = $_GET["id"];
    }

    // Retorna o dado de um contato
    if(!empty($id)) {

      $query = "SELECT * FROM clientes WHERE id = :id";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":id", $id);

      $stmt->execute();

      $clientes = $stmt->fetch();

    } else {

      // Retorna todos os contatos
      $clientes = [];

      $query = "SELECT * FROM clientes";

      $stmt = $conn->prepare($query);

      $stmt->execute();
      
      $clientes = $stmt->fetchAll();

    }

  }

  // FECHAR CONEXÃO
  $conn = null;