<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

// Verificar paciente

if (!isset($_GET['paciente_id'])) {

    echo "Paciente não especificado.";

    exit();

}

$paciente_id = $_GET['paciente_id'];

// Buscar dados do paciente

$stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");

$stmt->execute([$paciente_id]);

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    echo "Paciente não encontrado.";

    exit();

}

// Inserir aplicação de vacina

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome_vacina = $_POST['nome_vacina'];

    $dose = $_POST['dose'];

    $data_aplicacao = $_POST['data_aplicacao'];

    $observacoes = $_POST['observacoes'];

    $enfermeiro_id = $_SESSION['usuario_id'];

    try {

        $stmt = $pdo->prepare("INSERT INTO vacinas (id, paciente_id, enfermeiro_id, nome_vacina, dose, data_aplicacao, observacoes)

                               VALUES (UUID(), ?, ?, ?, ?, ?, ?)");

        $stmt->execute([$paciente_id, $enfermeiro_id, $nome_vacina, $dose, $data_aplicacao, $observacoes]);

        echo "<script>alert('Vacina registrada com sucesso!'); window.location.href='caderneta_vacinas.php?paciente_id=$paciente_id';</script>";

        exit();

    } catch (PDOException $e) {

        echo "Erro ao registrar vacina: " . $e->getMessage();

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Aplicar Vacina</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@600&display=swap" rel="stylesheet">

<style>

body {

    background: #f5f6fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: #fff;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

}

h3 {

    color: #198754;

    font-family: 'Montserrat', sans-serif;

}

.btn-verde {

    background: #198754;

    color: white;

    border-radius: 8px;

    font-weight: 600;

    transition: 0.3s;

}

.btn-verde:hover {

    background: #157347;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="caderneta_vacinas.php?paciente_id=<?= $paciente_id ?>" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-syringe"></i> Aplicar Vacina</h3>

        <p class="text-muted">Informe os detalhes da vacina aplicada.</p>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">Paciente</label>

                <input type="text" class="form-control" value="<?= htmlspecialchars($paciente['nome']) ?>" disabled>

            </div>

            <div class="mb-3">

                <label class="form-label">Nome da Vacina</label>

                <input type="text" name="nome_vacina" class="form-control" placeholder="Ex: Hepatite B, Influenza..." required>

            </div>

            <div class="mb-3">

                <label class="form-label">Dose</label>

                <select name="dose" class="form-select" required>

                    <option value="">Selecione</option>

                    <option value="1ª Dose">1ª Dose</option>

                    <option value="2ª Dose">2ª Dose</option>

                    <option value="3ª Dose">3ª Dose</option>

                    <option value="Reforço">Reforço</option>

                    <option value="Dose Única">Dose Única</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Data de Aplicação</label>

                <input type="date" name="data_aplicacao" class="form-control" required>

            </div>

            <div class="mb-3">

                <label class="form-label">Observações</label>

                <textarea name="observacoes" class="form-control" rows="3" placeholder="Ex: Reação leve, sem intercorrências..."></textarea>

            </div>

            <div class="text-end">

                <button type="submit" class="btn btn-verde">

                    <i class="fa-solid fa-check"></i> Registrar Vacina

                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>