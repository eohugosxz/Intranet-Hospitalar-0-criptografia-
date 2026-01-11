<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

if (!isset($_GET['paciente_id'])) {

    echo "Paciente não especificado.";

    exit();

}

$paciente_id = $_GET['paciente_id'];

// Buscar paciente

$stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");

$stmt->execute([$paciente_id]);

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    echo "Paciente não encontrado.";

    exit();

}

// Buscar vacinas aplicadas

$stmtVac = $pdo->prepare("SELECT * FROM vacinas WHERE paciente_id = ? ORDER BY data_aplicacao DESC");

$stmtVac->execute([$paciente_id]);

$vacinas = $stmtVac->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Caderneta</title>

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

.table th {

    color: #198754;

}

.info-box {

    background: #d1e7dd;

    border-left: 6px solid #198754;

    border-radius: 10px;

    padding: 15px 20px;

    margin-bottom: 20px;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="vacinas.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-syringe"></i> Caderneta de Vacinação</h3>

        <p class="text-muted">Histórico de vacinas aplicadas ao paciente.</p>

        <div class="info-box">

            <strong>Paciente:</strong> <?= htmlspecialchars($paciente['nome']) ?><br>

            <strong>CPF:</strong> <?= htmlspecialchars($paciente['cpf']) ?><br>

            <strong>Data de Nascimento:</strong> <?= date('d/m/Y', strtotime($paciente['data_nascimento'])) ?><br>

            <strong>Telefone:</strong> <?= htmlspecialchars($paciente['telefone']) ?>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>Vacina</th>

                        <th>Dose</th>

                        <th>Data de Aplicação</th>

                        <th>Profissional</th>

                        <th>Observações</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($vacinas) > 0): ?>

                        <?php foreach ($vacinas as $v): ?>

                            <tr>

                                <td><?= htmlspecialchars($v['nome_vacina']) ?></td>

                                <td><?= htmlspecialchars($v['dose']) ?></td>

                                <td><?= date('d/m/Y', strtotime($v['data_aplicacao'])) ?></td>

                                <td>

                                    <?php

                                    $profStmt = $pdo->prepare("SELECT nome FROM usuarios WHERE id = ?");

                                    $profStmt->execute([$v['profissional_id']]);

                                    $prof = $profStmt->fetch(PDO::FETCH_ASSOC);

                                    echo $prof ? htmlspecialchars($prof['nome']) : 'Desconhecido';

                                    ?>

                                </td>

                                <td><?= htmlspecialchars($v['observacao'] ?? '-') ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-muted">Nenhuma vacina registrada para este paciente.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <div class="text-end mt-3">

            <a href="nova_vacina.php?paciente_id=<?= $paciente['id'] ?>" class="btn btn-verde">

                <i class="fa-solid fa-plus"></i> Aplicar Nova Vacina

            </a>

        </div>

    </div>

</div>

</body>

</html>