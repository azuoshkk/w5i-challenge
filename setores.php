<?php
require 'db.php';
$message = "";

// Verifica se o formulário de cadastro de setor foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Remove espaços em branco acidentais antes e depois do nome digitado
    $nome = trim($_POST['nome_setor']);

    // Garante que o usuário não enviou um campo vazio
    if (!empty($nome)) {
        
        // REGRA DE NEGÓCIO: Verifica se o setor já está cadastrado no sistema
        // Uso de Prepared Statements (:nome) para garantir proteção contra SQL Injection
        $check = $pdo->prepare("SELECT id FROM setores WHERE nome = :nome");
        $check->execute(['nome' => $nome]);

        if ($check->rowCount() > 0) {
            // Interrompe o cadastro caso o setor já exista
            $message = "Erro: O setor '$nome' já existe!";
        } else {
            // Insere o novo setor na base de dados
            $sql = "INSERT INTO setores (nome) VALUES (:nome)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['nome' => $nome]);
            
            $message = "Setor '$nome' cadastrado com sucesso!";
        }
    } else {
        $message = "Erro: Por favor, digite o nome do setor.";
    }
}

// Retorna todos os setores cadastrados para exibição na interface do usuário
$setores = $pdo->query("SELECT * FROM setores")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setores - W5i</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciar Setores</h1>
        
        <nav>
            <a href="index.php">⬅️ Voltar ao Painel</a>
        </nav>

        <?php if (!empty($message)): ?>
            <p style="color: <?php echo strpos($message, 'Erro') !== false ? 'var(--danger-border)' : 'var(--btn-checkin)'; ?>; font-weight: 600; text-align: center; margin-bottom: 20px;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Nome do Novo Setor</label>
                    <input type="text" name="nome_setor" placeholder="Ex: Engenharia de Software" required>
                </div>
                
                <button type="submit" class="btn btn-submit">Cadastrar Setor</button>
            </form>
        </div>

        <h2 style="margin-top: 50px; margin-bottom: 15px; font-weight: 500; font-size: 18px; color: var(--text-muted); text-align: center; text-transform: uppercase; letter-spacing: 1px;">
            Setores Existentes
        </h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Setor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($setores as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo htmlspecialchars($s['nome']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>