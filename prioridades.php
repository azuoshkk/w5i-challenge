<?php
require 'db.php';
$message = "";

// Processa o envio do formulário para criação de uma nova prioridade
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura e limpa os dados enviados
    $nome = trim($_POST['nome_prioridade']);
    $horas = $_POST['tempo_horas'];

    // Validação de integridade: nome preenchido, valor numérico e MAIOR que zero (impede negativos)
    if ($nome !== "" && is_numeric($horas) && $horas > 0) {
        
        // REGRA DE NEGÓCIO 1: Impede a criação de prioridades com o mesmo nome
        $checkName = $pdo->prepare("SELECT id FROM prioridades WHERE nome = :nome");
        $checkName->execute(['nome' => $nome]);

        // REGRA DE NEGÓCIO 2: Impede que duas prioridades diferentes tenham o mesmo tempo estimado.
        $checkTime = $pdo->prepare("SELECT nome FROM prioridades WHERE tempo_estimado_horas = :horas");
        $checkTime->execute(['horas' => $horas]);

        if ($checkName->rowCount() > 0) {
            $message = "Erro: A prioridade '$nome' já existe!";
            
        } elseif ($checkTime->rowCount() > 0) {
            $nome_existente = $checkTime->fetchColumn();
            $message = "Erro: Você já tem outra prioridade ('$nome_existente') com essa mesma quantidade de tempo ($horas horas).";
            
        } else {
            // Se passar por todas as validações, insere de forma segura no banco de dados
            $sql = "INSERT INTO prioridades (nome, tempo_estimado_horas) VALUES (:nome, :horas)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['nome' => $nome, 'horas' => $horas]);
            
            $message = "Prioridade '$nome' salva com sucesso!";
        }
    } else {
        $message = "Erro: Preencha o nome e insira um tempo válido (maior que zero).";
    }
}

// Busca todas as prioridades cadastradas para popular a tabela
$prioridades = $pdo->query("SELECT * FROM prioridades")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prioridades - W5i</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gerenciar Prioridades</h1>
        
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
                    <label>Nome da Prioridade</label>
                    <input type="text" name="nome_prioridade" placeholder="Ex: Urgente" required>
                </div>
                
                <div class="form-group">
                    <label>Tempo Estimado (Horas)</label>
                    <input type="number" name="tempo_horas" placeholder="Ex: 2" min="1" required>
                </div>
                
                <button type="submit" class="btn btn-submit">Cadastrar Prioridade</button>
            </form>
        </div>

        <h2 style="margin-top: 50px; margin-bottom: 15px; font-weight: 500; font-size: 18px; color: var(--text-muted); text-align: center; text-transform: uppercase; letter-spacing: 1px;">
            Prioridades Existentes
        </h2>

        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tempo Estimado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prioridades as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['nome']); ?></td>
                        <td><?php echo $p['tempo_estimado_horas']; ?>h</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>