<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = filter_var($_POST['nome'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $mensagem = filter_var($_POST['mensagem'], FILTER_SANITIZE_STRING);
    
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=portfolio;charset=utf8mb4', 
                      'seu_usuario', 'sua_senha');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("INSERT INTO mensagens (nome, email, mensagem) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $mensagem]);
        
        echo json_encode(['success' => true, 'message' => 'Mensagem enviada com sucesso!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erro ao enviar mensagem.']);
    }
}
?>
