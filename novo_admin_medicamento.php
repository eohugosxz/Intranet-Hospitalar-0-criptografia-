<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

$enfermeiro_id = $_SESSION['usuario_id'];

// Buscar pacientes

$stmt = $pdo->query("SELECT id, nome FROM pacientes ORDER BY nome ASC");

$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar medicamentos

$stmt2 = $pdo->query("SELECT id, nome FROM medicamentos ORDER BY nome ASC");

$medicamentos = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Inserir registro de administração

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $paciente_id = $_POST['paciente_id'];

    $medicamento_id = $_POST['medicamento_id'];

    $dosagem = trim($_POST['dosagem']);

    $horario = $_POST['horario'];

    $observacoes = trim($_POST['observacoes']);

    if ($paciente_id && $medicamento_id && $dosagem && $horario) {

        $stmt = $pdo->prepare("INSERT INTO administracoes_medicamentos 

            (enfermeiro_id, paciente_id, medicamento_id, dosagem, horario, observacoes)

            VALUES (?, ?, ?, ?, ?, ?)");

        $stmt->execute([$enfermeiro_id, $paciente_id, $medicamento_id, $dosagem, $horario, $observacoes]);

        $mensagem = "✅ Administração registrada com sucesso!";

    } else {

        $mensagem = "⚠️ Preencha todos os campos obrigatórios.";

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Administrar Medicamento</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f4fdf6;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: #fff;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

    max-width: 700px;

    margin: auto;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #198754;

}

.btn-verde {

    background: #198754;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-verde:hover { background: #157347; }

.form-label { font-weight: 600; color: #198754; }

</style>

</head>

<body>

<div class="container py-5">

    <a href="../painel_enfermeiro.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-syringe"></i> Registrar Administração de Medicamento</h3>

        <p class="text-muted mb-4">Preencha os dados abaixo para registrar a administração de um medicamento.</p>

        <?php if ($mensagem): ?>

            <div class="alert alert-info"><?= htmlspecialchars($mensagem) ?></div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">Paciente</label>

                <select name="paciente_id" class="form-select" required>

                    <option value="">Selecione o paciente</option>

                    <?php foreach ($pacientes as $p): ?>

                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?></option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Medicamento</label>

                <select name="medicamento_id" class="form-select" required>

                    <option value="">Selecione o medicamento</option>

                    <?php foreach ($medicamentos as $m): ?>

                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nome']) ?></option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Dosagem</label>

                <input type="text" name="dosagem" class="form-control" placeholder="Ex: 10mg / 8h" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Horário</label>

                <input type="datetime-local" name="horario" class="form-control" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Observações</label>

                <textarea name="observacoes" class="form-control" rows="3" placeholder="Digite observações, se necessário..."></textarea>

            </div>

            <button type="submit" class="btn btn-verde w-100">

                <i class="fa-solid fa-check"></i> Registrar Administração

            </button>

        </form>

    </div>

</div>

</body>

</html>