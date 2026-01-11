<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'biomedico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

$mensagem = "";

// Salvar assinatura

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $assinatura = trim($_POST['assinatura'] ?? '');

    if (!empty($assinatura)) {

        $hash = hash('sha256', $assinatura);

        $stmt = $pdo->prepare("UPDATE usuarios SET assinatura_hash = ? WHERE id = ?");

        $stmt->execute([$hash, $usuario_id]);

        $mensagem = "<div class='alert alert-success mt-3'>Assinatura digital registrada com sucesso!</div>";

    } else {

        $mensagem = "<div class='alert alert-danger mt-3'>Por favor, insira uma assinatura válida.</div>";

    }

}

// Buscar dados do biomédico

$stmt = $pdo->prepare("SELECT nome, assinatura_hash FROM usuarios WHERE id = ?");

$stmt->execute([$usuario_id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Assinatura Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

body {

    background-color: #fdf4f8;

    font-family: 'Poppins', sans-serif;

}

.container {

    max-width: 600px;

    margin-top: 60px;

    background: white;

    padding: 30px;

    border-radius: 15px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.1);

}

h3 {

    color: #800040;

    font-weight: 700;

}

.btn-primary {

    background-color: #800040;

    border: none;

}

.btn-primary:hover {

    background-color: #a00050;

}

.btn-voltar {

    color: #800040;

    text-decoration: none;

    font-weight: 600;

}

.btn-voltar:hover {

    text-decoration: underline;

}

code {

    background-color: #f8f1f4;

    color: #800040;

    padding: 4px 8px;

    border-radius: 6px;

}

</style>

</head>

<body>

<div class="container">

    <a href="../painel_biomedico.php" class="btn-voltar mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <h3><i class="fa-solid fa-pen-nib"></i> Assinatura Digital</h3>

    <p class="text-muted">Olá, <strong><?= htmlspecialchars($usuario['nome']) ?></strong>! Aqui você pode registrar sua assinatura digital.</p>

    <form method="POST" class="mt-4">

        <div class="mb-3">

            <label for="assinatura" class="form-label">Digite sua assinatura:</label>

            <input type="text" name="assinatura" id="assinatura" class="form-control" placeholder="Ex: Dr. João Carvalho" required>

        </div>

        <button type="submit" class="btn btn-primary w-100">Registrar Assinatura</button>

    </form>

    <?= $mensagem ?>

    <div class="mt-4">

        <h6>Assinatura atual:</h6>

        <?php if ($usuario['assinatura_hash']): ?>

            <p><code><?= substr($usuario['assinatura_hash'], 0, 25) ?>...</code></p>

        <?php else: ?>

            <p class="text-danger">Nenhuma assinatura registrada.</p>

        <?php endif; ?>

    </div>

</div>

</body>

</html>