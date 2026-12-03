<?php


echo "=== DESAFIO PROFISSIONAL INICIAL ===\n";
echo "=== Mini Sistema de Produtos ===\n\n";


echo "1. CREATE TABLE - Criar a tabela 'produtos':\n";
echo "CREATE TABLE produtos (\n";
echo "    id INT PRIMARY KEY AUTO_INCREMENT,\n";
echo "    nome VARCHAR(100) NOT NULL,\n";
echo "    preco DECIMAL(10,2) NOT NULL,\n";
echo "    quantidade INT NOT NULL\n";
echo ");\n\n";


echo "2. INSERT - Inserir 2 registros:\n";
echo "INSERT INTO produtos (nome, preco, quantidade) VALUES\n";
echo "('Notebook', 2500.00, 10),\n";
echo "('Mouse', 50.00, 25);\n\n";


echo "3. SELECT - Consultar todos os produtos:\n";
echo "SELECT * FROM produtos;\n\n";


echo "--- RESULTADO APÓS INSERT ---\n";
echo "ID | Nome      | Preco    | Quantidade\n";
echo "1  | Notebook  | 2500.00  | 10\n";
echo "2  | Mouse     | 50.00    | 25\n\n";


echo "4. UPDATE - Atualizar preço do Mouse:\n";
echo "UPDATE produtos SET preco = 45.00 WHERE nome = 'Mouse';\n\n";


echo "5. DELETE - Remover o Notebook:\n";
echo "DELETE FROM produtos WHERE nome = 'Notebook';\n\n";


echo "--- RESULTADO FINAL APÓS UPDATE E DELETE ---\n";
echo "ID | Nome  | Preco  | Quantidade\n";
echo "2  | Mouse | 45.00  | 25\n\n";

echo "=== EXPLICAÇÃO DOS COMANDOS ===\n";
echo "CREATE TABLE: Cria a estrutura da tabela no banco de dados\n";
echo "INSERT: Adiciona novos registros (dados) na tabela\n";
echo "SELECT: Consulta e mostra os dados da tabela\n";
echo "UPDATE: Altera dados existentes na tabela\n";
echo "DELETE: Remove registros da tabela\n";