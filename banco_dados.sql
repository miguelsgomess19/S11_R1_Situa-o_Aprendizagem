-- Desafio Profissional Inicial - Estrutura do Banco de Dados
-- Mini Sistema de Produtos de uma Loja

-- 1. CRIAR TABELA
-- Cria a tabela 'produtos' com colunas: id, nome, preco, quantidade
CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    quantidade INT NOT NULL
);

-- 2. INSERIR REGISTROS (INSERT)
-- Adiciona 2 produtos na tabela
INSERT INTO produtos (nome, preco, quantidade) VALUES
('Notebook', 2500.00, 10),
('Mouse', 50.00, 25);

-- 3. CONSULTAR DADOS (SELECT)
-- Mostra todos os produtos cadastrados
SELECT * FROM produtos;

-- 4. ATUALIZAR DADOS (UPDATE)
-- Altera o preço do Mouse para 45.00
UPDATE produtos SET preco = 45.00 WHERE nome = 'Mouse';

-- 5. EXCLUIR DADOS (DELETE)
-- Remove o produto Notebook (apenas para demonstração)
-- DELETE FROM produtos WHERE nome = 'Notebook';

-- 6. CONSULTAR NOVAMENTE PARA VERIFICAR ALTERAÇÕES
SELECT * FROM produtos;