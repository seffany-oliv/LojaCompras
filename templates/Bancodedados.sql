--
-- Banco de dados: compras
--
DROP DATABASE IF EXISTS Compras;
CREATE DATABASE Compras;
USE Compras;
-- --------------------------------------------------------
--
-- Estrutura da tabela clientes
--

CREATE TABLE clientes (
  id INT(11) NOT NULL,
  nome varchar(255) DEFAULT NULL,
  telefone varchar(20) DEFAULT NULL,
  descricao_produto text DEFAULT NULL,
  data_entrega DATE DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Extraindo dados da tabela clientes
--

INSERT INTO clientes (id, nome, telefone, descricao_produto, data_entrega) VALUES
(1, 'Inacio Neto', '11999998888', 'Fone de ouvido', '2025-10-17'),
(4, 'Valéria Uber', '(11)9999:4698', 'Celular', '2025-10-18');

--
SELECT*
FROM clientes;
--

-- Índices para tabela `contacts`
--
ALTER TABLE clientes
  ADD PRIMARY KEY (id);

--
-- AUTO_INCREMENT de tabela clientes
--
ALTER TABLE clientes
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;
--
