<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Verificar se já existe assinatura

$stmt = $pdo->prepare("SELECT assinatura_hash FROM usuarios WHERE id = ?");

$stmt->execute([$usuario_id]);

$assinatura_existente = $stmt->fetchColumn();

// Criar assinatura

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $senha = $_POST['senha'];

    $confirmar = $_POST['confirmar'];

    if ($senha === $confirmar) {

        $hash_assinatura = hash('sha256', $usuario_id . $senha . time());

        $stmt = $pdo->prepare("UPDATE usuarios SET assinatura_hash = ? WHERE id = ?");

        $stmt->execute([$hash_assinatura, $usuario_id]);

        $assinatura_existente = $hash_assinatura;

        $mensagem = "Assinatura digital criada com sucesso!";

    } else {

        $erro = "As senhas não coincidem.";

    }

}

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

    background: #f4fdf5;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 30px;

    max-width: 600px;

    margin: 60px auto;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #198754;

    font-weight: 700;

}

.btn-verde {

    background: #198754;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-verde:hover { background: #157347; }

.alert-success {

    background-color: #d1e7dd;

    color: #0f5132;

    border: none;

}

.alert-danger {

    background-color: #f8d7da;

    color: #842029;

    border: none;

}

</style>

</head>

<body>

<div class="container">

    <a href="../painel_enfermeiro.php" class="text-decoration-none d-inline-block mt-4">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-signature"></i> Assinatura Digital</h3>

        <p class="text-muted">Crie sua assinatura digital para autenticar atestados, vacinas e outras ações.</p>

        <?php if (isset($mensagem)): ?>

            <div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div>

        <?php endif; ?>

        <?php if (isset($erro)): ?>

            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>

        <?php endif; ?>

        <?php if ($assinatura_existente): ?>

            <div class="alert alert-success">

                <strong>Assinatura já cadastrada!</strong><br>

                Hash: <code><?= htmlspecialchars($assinatura_existente) ?></code>

            </div>

        <?php else: ?>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">Senha de Assinatura</label>

                    <input type="password" name="senha" class="form-control" required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Confirmar Senha</label>

                    <input type="password" name="confirmar" class="form-control" required>

                </div>

                <button type="submit" class="btn btn-verde w-100">

                    <i class="fa-solid fa-pen-nib"></i> Criar Assinatura Digital

                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

</body>

</html>