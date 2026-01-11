<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

$mensagem = "";

// Gerar hash de assinatura digital

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $senha = $_POST['senha'] ?? '';

    if (!empty($senha)) {

        // Gera um hash único com base na senha e no ID

        $assinatura_hash = hash('sha256', $senha . $usuario_id . time());

        $stmt = $pdo->prepare("UPDATE usuarios SET assinatura_hash = ? WHERE id = ?");

        $stmt->execute([$assinatura_hash, $usuario_id]);

        $mensagem = "<div class='alert alert-success mt-3'>✅ Assinatura digital criada com sucesso!</div>";

    } else {

        $mensagem = "<div class='alert alert-danger mt-3'>⚠️ Digite sua senha para gerar a assinatura.</div>";

    }

}

// Buscar dados do diretor

$stmt = $pdo->prepare("SELECT nome, email, assinatura_hash FROM usuarios WHERE id = ?");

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

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #fffaf0;

    font-family: 'Poppins', sans-serif;

}

.container-assinatura {

    max-width: 500px;

    background: #fff;

    border-radius: 12px;

    padding: 30px;

    margin: 80px auto;

    box-shadow: 0 4px 12px rgba(184, 134, 11, 0.25);

}

h3 {

    color: #b8860b;

    font-family: 'Montserrat', sans-serif;

    font-weight: 700;

    margin-bottom: 15px;

}

.btn-custom {

    background-color: #b8860b;

    border: none;

    color: white;

    font-weight: 600;

}

.btn-custom:hover {

    background-color: #d4af37;

}

.btn-voltar {

    display: inline-block;

    color: #b8860b;

    text-decoration: none;

    font-weight: 600;

    margin-top: 15px;

}

.btn-voltar:hover {

    text-decoration: underline;

}

.assinatura-box {

    background: #fffaf0;

    border: 1px solid #b8860b;

    padding: 12px;

    border-radius: 8px;

    font-family: monospace;

    color: #5a4a0c;

    font-size: 0.9rem;

    word-break: break-all;

}

</style>

</head>

<body>

<div class="container text-center mt-4">

    <a href="../painel_diretor.php" class="btn-voltar">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

</div>

<div class="container-assinatura">

    <h3><i class="fa-solid fa-pen-nib"></i> Assinatura Digital</h3>

    <p class="text-muted">Gere ou atualize sua assinatura digital de forma segura.</p>

    <form method="POST">

        <div class="mb-3">

            <label for="senha" class="form-label"><strong>Senha:</strong></label>

            <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" required>

        </div>

        <button type="submit" class="btn btn-custom w-100">

            <i class="fa-solid fa-signature"></i> Gerar Assinatura

        </button>

    </form>

    <?= $mensagem ?>

    <div class="mt-4">

        <h6><strong>Assinatura Atual:</strong></h6>

        <?php if ($usuario['assinatura_hash']): ?>

            <div class="assinatura-box"><?= htmlspecialchars($usuario['assinatura_hash']) ?></div>

        <?php else: ?>

            <p class="text-danger mt-2">Nenhuma assinatura cadastrada.</p>

        <?php endif; ?>

    </div>

</div>

</body>

</html>