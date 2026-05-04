<?php
require 'db.php';

// Busca todos os chamados fazendo JOIN com as tabelas de setores e prioridades
// para trazer os nomes em vez de apenas os IDs. Ordena do mais recente para o mais antigo.
$sql = "SELECT c.*, s.nome as setor_nome, p.nome as prioridade_nome, p.tempo_estimado_horas 
        FROM chamados c
        JOIN setores s ON c.setor_id = s.id
        JOIN prioridades p ON c.prioridade_id = p.id
        ORDER BY c.data_abertura DESC";

$chamados = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

/**
 * Função utilitária para calcular a diferença de tempo em horas decimais.
 * Usada exclusivamente para verificar se o chamado ultrapassou o tempo estimado (lógica de atraso).
 */
function getHorasFloat($inicio, $fim) {
    if (!$inicio) return 0;
    
    $data_i = new DateTime($inicio);
    // Se não tiver data de fim (ainda em atendimento), usa o momento atual (NOW)
    $data_f = $fim ? new DateTime($fim) : new DateTime();
    
    $diff = $data_i->diff($data_f);
    return ($diff->days * 24) + $diff->h + ($diff->i / 60);
}

/**
 * Função utilitária para formatar a diferença de tempo em uma string legível para o usuário final.
 * Retorna no formato "Xh Ym".
 */
function formatarTempo($inicio, $fim) {
    if (!$inicio) return "Aguardando";
    
    $data_i = new DateTime($inicio);
    $data_f = $fim ? new DateTime($fim) : new DateTime();
    $diff = $data_i->diff($data_f);
    
    $horas = ($diff->days * 24) + $diff->h;
    $minutos = $diff->i;
    
    return "{$horas}h {$minutos}m";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Chamados - W5i</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Controle de Atendimentos</h1>
        
        <nav>
            <a href="novo_chamado.php">➕ Abrir Chamado</a> 
            <a href="setores.php">🏢 Setores</a> 
            <a href="prioridades.php">⚡ Prioridades</a>
        </nav>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Abertura</th>
                    <th>Descrição</th>
                    <th>Setor</th>
                    <th>Prioridade</th>
                    <th>Status</th>
                    <th>Fechamento</th>
                    <th>Tempo Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chamados as $c): 
                    $horas_float = getHorasFloat($c['data_inicio'], $c['data_fim']);
                    $tempo_formatado = formatarTempo($c['data_inicio'], $c['data_fim']);
                    $está_atrasado = ($c['data_inicio'] && $horas_float > $c['tempo_estimado_horas']);
                ?>
                    <tr class="<?php echo $está_atrasado ? 'atrasado' : ''; ?>">
                        <td><?php echo $c['id']; ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($c['data_abertura'])); ?></td>
                        <td style="font-weight: 500; color: var(--accent);">
                            <?php echo htmlspecialchars($c['descricao'] ?? '-'); ?>
                        </td>
                        <td><?php echo htmlspecialchars($c['setor_nome']); ?></td>
                        <td><?php echo htmlspecialchars($c['prioridade_nome']); ?> (<?php echo $c['tempo_estimado_horas']; ?>h)</td>
                        <td><?php echo $c['status']; ?></td>
                        <td><?php echo $c['data_fim'] ? date('d/m/Y H:i', strtotime($c['data_fim'])) : '-'; ?></td>
                        <td>
                            <?php 
                            echo $tempo_formatado;
                            if ($está_atrasado) echo " ⚠️";
                            ?>
                        </td>
                        <td>
                            <?php if ($c['status'] == 'Aberto'): ?>
                                <a href="acoes.php?acao=checkin&id=<?php echo $c['id']; ?>" class="btn btn-checkin">Fazer Check-in</a>
                            
                            <?php elseif ($c['status'] == 'Em Atendimento'): ?>
                                <form action="acoes.php" method="GET" style="margin: 0; display: flex;">
                                    <input type="hidden" name="acao" value="checkout">
                                    <input type="hidden" name="id" value="<?php echo $c['id']; ?>">
                                    <input type="text" name="solucao" class="input-solucao" placeholder="Breve solução..." required>
                                    <button type="submit" class="btn btn-checkout">Finalizar</button>
                                </form>

                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 13px;">
                                    <strong>Solução:</strong> <?php echo htmlspecialchars($c['solucao']); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>