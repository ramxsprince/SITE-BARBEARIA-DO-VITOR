<?php
header('Content-Type: application/json');
require_once 'config.php';

$pdo = Database::getInstance();

try {
    // Verificar conflito de horário
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $barbeiro_id = $_POST['barbeiro_id'];
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total 
        FROM agendamentos 
        WHERE barbeiro_id = ? AND data_agendamento = ? AND horario = ? 
        AND status != 'cancelado'
    ");
    $stmt->execute([$barbeiro_id, $data, $horario]);
    
    if ($stmt->fetch()['total'] > 0) {
        throw new Exception('Horário já ocupado para este barbeiro');
    }

    // Salvar agendamento
    $stmt = $pdo->prepare("
        INSERT INTO agendamentos (nome_cliente, telefone, servico_id, barbeiro_id, 
                                data_agendamento, horario, pagamento) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([
        $_POST['nome'],
        $_POST['telefone'],
        $_POST['servico_id'],
        $_POST['barbeiro_id'],
        $_POST['data'],
        $_POST['horario'],
        $_POST['pagamento']
    ]);

    echo json_encode([
        'success' => true,
        'id' => $pdo->lastInsertId()
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
