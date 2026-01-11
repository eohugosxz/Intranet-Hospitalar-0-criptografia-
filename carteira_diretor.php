<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Buscar dados do diretor

$stmt = $pdo->prepare("SELECT nome, email, registro_profissional, assinatura_hash, criado_em FROM usuarios WHERE id = ?");

$stmt->execute([$usuario_id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Identidade Profissional </title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #fffaf0;

    font-family: 'Poppins', sans-serif;

}

.card-carteira {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 12px rgba(184, 134, 11, 0.25);

    max-width: 500px;

    margin: 60px auto;

    padding: 30px;

    position: relative;

    overflow: hidden;

}

.card-carteira::before {

    content: "";

    position: absolute;

    top: -80px;

    right: -80px;

    width: 220px;

    height: 220px;

    background: rgba(184, 134, 11, 0.2);

    border-radius: 50%;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #b8860b;

    font-weight: 700;

}

.info {

    margin-top: 20px;

}

.info p {

    margin-bottom: 8px;

}

.qrcode {

    margin-top: 20px;

    text-align: center;

}

.qrcode img {

    width: 120px;

    height: 120px;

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

</style>

</head>

<body>

<div class="container text-center mt-4">

    <a href="../painel_diretor.php" class="btn-voltar">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

</div>

<div class="card-carteira text-center">

    <h3><i class="fa-solid fa-id-card"></i> Identidade Profissional</h3>

    <p class="text-muted">Hospital Brasileiro Amil</p>

    <div class="info text-start">

        <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']) ?></p>

        <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>

        <p><strong>Registro Profissional:</strong> <?= htmlspecialchars($usuario['registro_profissional'] ?: '—') ?></p>

        <p><strong>Cargo:</strong> Diretor</p>

        <p><strong>Assinatura Digital:</strong> 

            <?php if ($usuario['assinatura_hash']): ?>

                <code><?= substr($usuario['assinatura_hash'], 0, 20) ?>...</code>

            <?php else: ?>

                <span class="text-danger">Não cadastrada</span>

            <?php endif; ?>

        </p>

        <p><strong>Data de Cadastro:</strong> <?= date('d/m/Y', strtotime($usuario['criado_em'])) ?></p>

    </div>

    <div class="qrcode">

        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($usuario['nome'] . ' - Diretor HBE') ?>" alt="QR Code">

    </div>

    <p class="mt-3 text-muted"><small>Emitido por: Hospital Brasileiro Amil</small></p>

</div>

</body>

</html>