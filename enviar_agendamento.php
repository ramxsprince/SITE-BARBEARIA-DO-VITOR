<?php
// enviar_agendamento.php - Back-end PHP com MySQL seguro
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'vgducorte';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erro de conexão: ' . $e->getMessage()]);
    exit;
}

if ($_POST) {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $servico = trim($_POST['servico'] ?? '');
    $barbeiro = trim($_POST['barbeiro'] ?? '');
    $data = $_POST['data'] ?? '';
    $horario = $_POST['horario'] ?? '';
    $pagamento = trim($_POST['pagamento'] ?? '');

    if (empty($nome) || empty($telefone) || empty($servico) || empty($barbeiro) || empty($data) || empty($horario) || empty($pagamento)) {
        echo json_encode(['success' => false, 'error' => 'Todos os campos são obrigatórios.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO agendamentos (nome, telefone, servico, barbeiro, data, horario, pagamento, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    
    if ($stmt->execute([$nome, $telefone, $servico, $barbeiro, $data, $horario, $pagamento])) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Erro ao salvar agendamento.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Dados inválidos.']);
}
?>[web:13][web:16][web:23][web:27]
