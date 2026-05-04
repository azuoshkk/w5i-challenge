<?php
require 'db.php';

// Verifica se a ação e o ID do chamado foram passados via URL (método GET)
if (isset($_GET['acao']) && isset($_GET['id'])) {
    $acao = $_GET['acao'];
    $id = $_GET['id'];

    if ($acao == 'checkin') {
        // AÇÃO DE CHECK-IN: Inicia o atendimento do chamado.
        // Regra de Negócio: Só permite iniciar se o chamado estiver com status 'Aberto'.
        // Utiliza a função NOW() do MySQL para capturar a data e hora exata do servidor.
        $sql = "UPDATE chamados 
                SET status = 'Em Atendimento', data_inicio = NOW() 
                WHERE id = :id AND status = 'Aberto'";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);

    } elseif ($acao == 'checkout' && isset($_GET['solucao'])) {
        // AÇÃO DE CHECK-OUT: Finaliza o atendimento do chamado.
        // Regra de Negócio: Só permite finalizar se o chamado estiver 'Em Atendimento'.
        // Salva a data final (NOW()) e a solução fornecida pelo usuário.
        $solucao = trim($_GET['solucao']);
        
        $sql = "UPDATE chamados 
                SET status = 'Finalizado', data_fim = NOW(), solucao = :solucao 
                WHERE id = :id AND status = 'Em Atendimento'";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id, 'solucao' => $solucao]);
    }
}

// Independente do que acontecer, retorna o usuário para a página principal para evitar recarregamento de formulários.
header("Location: index.php");
exit;
?>