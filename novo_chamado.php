<?php
require 'db.php';
$message = "";

// Busca os setores e prioridades previamente cadastrados
$setores = $pdo->query("SELECT * FROM setores")->fetchAll(PDO::FETCH_ASSOC);
$prioridades = $pdo->query("SELECT * FROM prioridades")->fetchAll(PDO::FETCH_ASSOC);

// Verifica se o formulário foi submetido
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Captura os dados com fallback para nulo caso o select não seja enviado
    $setor_id = $_POST['setor_id'] ?? null;
    $prioridade_id = $_POST['prioridade_id'] ?? null;
    $descricao = trim($_POST['descricao']); 

    // Validação: Garante que a descrição não está vazia e que os selects foram marcados
    if (!empty($descricao) && $setor_id && $prioridade_id) {
        
        // Prepara e executa a query SQL
        $sql = "INSERT INTO chamados (setor_id, prioridade_id, descricao, status) 
                VALUES (:s_id, :p_id, :descricao, 'Aberto')";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            's_id' => $setor_id, 
            'p_id' => $prioridade_id,
            'descricao' => $descricao
        ]);

        header("Location: index.php");
        exit;
    } else {
        $message = "Erro: A descrição da tarefa não pode estar vazia e as opções devem ser selecionadas.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abrir Chamado - W5i</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Abrir Novo Chamado</h1>
        
        <nav>
            <a href="index.php">⬅️ Voltar ao Painel</a>
        </nav>

        <!-- Mensagem de erro caso o usuário tente burlar o formulário -->
        <?php if (!empty($message)): ?>
            <p style="color: var(--danger-border); font-weight: 600; text-align: center; margin-bottom: 20px;">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST">
                
                <div class="form-group">
                    <label>Descrição da Tarefa</label>
                    <input type="text" name="descricao" placeholder="Ex: Consertar botão na Landing Page" required>
                </div>

                <div class="form-group">
                    <label>Setor</label>
                    <select name="setor_id" required>
                        <option value="" disabled selected>Selecione um setor...</option>
                        <?php foreach ($setores as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nome']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Prioridade</label>
                    <select name="prioridade_id" required>
                        <option value="" disabled selected>Selecione a prioridade...</option>
                        <?php foreach ($prioridades as $p): ?>
                            <option value="<?php echo $p['id']; ?>">
                                <?php echo htmlspecialchars($p['nome']); ?> (<?php echo $p['tempo_estimado_horas']; ?>h)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-submit">Abrir Chamado</button>
                
            </form>
        </div>
    </div>
</body>
</html>