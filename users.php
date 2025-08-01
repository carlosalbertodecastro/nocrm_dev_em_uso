<?php
// Incluindo o arquivo de configuração para a conexão com o banco de dados
require_once __DIR__ . '/config/config.php';

// Gerar o hash da senha
$senha = 'senha123';
$senhaHash = password_hash($senha, PASSWORD_BCRYPT);

// Exibir mensagem informando o início do processo
echo "Iniciando o processo de inserção de usuários...\n";

// Realizar o INSERT com o hash gerado
$sql = "
INSERT INTO usuarios (nome, email, empresa_id, senha)
SELECT c.nome, 
       CASE 
           WHEN c.email IS NULL OR c.email = '' THEN CONCAT(SUBSTRING_INDEX(c.nome, ' ', 1), '@louback.com.br')
           ELSE c.email 
       END AS email,
       2 AS empresa_id, 
       :senhaHash AS senha
FROM corretores c
WHERE c.empresa_id = 2
";

// Preparar a consulta
$stmt = $pdo->prepare($sql);

// Exibir a consulta SQL antes de executá-la
echo "Consulta SQL preparada: \n" . $sql . "\n";

// Bind da variável para a senha
$stmt->bindParam(':senhaHash', $senhaHash, PDO::PARAM_STR);

// Exibir que o bind foi feito
echo "Variável de senha vinculada com sucesso.\n";

// Executar a consulta
if ($stmt->execute()) {
    // Se a execução for bem-sucedida, exibe a mensagem de sucesso
    echo "Usuários inseridos com sucesso!\n";
} else {
    // Se houver algum erro ao executar a consulta
    echo "Erro ao inserir usuários.\n";
}

// Exibir uma mensagem de conclusão
echo "Processo de inserção concluído.\n";
?>
