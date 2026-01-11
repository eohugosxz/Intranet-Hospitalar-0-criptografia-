<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'farmaceutico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Se o formulário foi enviado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $frase = trim($_POST['frase_secreta']);

    if (!empty($frase)) {

        // Cria o hash da assinatura

        $assinatura_hash = hash('sha256', $frase);

        // Atualiza no banco

        $stmt = $pdo->prepare("UPDATE usuarios SET assinatura_hash = ? WHERE id = ?");

        $stmt->execute([$assinatura_hash, $usuario_id]);

        $mensagem = "Assinatura digital cadastrada com sucesso!";

    } else {

        $erro = "Digite uma frase secreta para gerar a assinatura digital.";

    }

}

// Buscar dados do farmacêutico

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

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f8f4fd;

    font-family: 'Poppins', sans-serif;

}

.card-assinatura {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    max-width: 500px;

    margin: 60px auto;

    padding: 30px;

    position: relative;

    overflow: hidden;

}

.card-assinatura::before {

    content: "";

    position: absolute;

    top: -80px;

    right: -80px;

    width: 200px;

    height: 200px;

    background: rgba(111, 66, 193, 0.2);

    border-radius: 50%;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #6f42c1;

    font-weight: 700;

}

.btn-roxo {

    background: #6f42c1;

    color: white;

    border: none;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-roxo:hover {

    background: #5a32a1;

}

.btn-voltar {

    display: inline-block;

    color: #6f42c1;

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

    <a href="../painel_farmaceutico.php" class="btn-voltar">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

</div>

<div class="card-assinatura text-center">

    <h3><i class="fa-solid fa-signature"></i> Assinatura Digital</h3>

    <p class="text-muted">Crie sua assinatura digital única para autenticar prescrições e documentos.</p>

    <?php if (isset($mensagem)): ?>

        <div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div>

    <?php elseif (isset($erro)): ?>

        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>

    <?php endif; ?>

    <form method="POST">

        <div class="mb-3 text-start">

            <label for="frase_secreta" class="form-label fw-semibold">Digite sua Assinatura Digital</label>

            <input type="text" id="frase_secreta" name="frase_secreta" class="form-control" placeholder="Ex: CRF 289827 + NOME" required>

        </div>

        <button type="submit" class="btn btn-roxo w-100">

            <i class="fa-solid fa-pen-nib"></i> Gerar Assinatura

        </button>

    </form>

    <div class="mt-4 text-start">

        <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']) ?></p>

        <p><strong>Assinatura Digital:</strong>

            <?php if ($usuario['assinatura_hash']): ?>

                <code><?= substr($usuario['assinatura_hash'], 0, 25) ?>...</code>

            <?php else: ?>

                <span class="text-danger">Não cadastrada</span>

            <?php endif; ?>

        </p>

    </div>

    <p class="mt-3 text-muted"><small>Gerada e protegida por criptografia SHA-256</small></p>

</div>

</body>

</html>