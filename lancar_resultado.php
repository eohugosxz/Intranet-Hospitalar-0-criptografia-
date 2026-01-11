<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'biomedico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Atualizar resultado

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sadt_id'])) {

    $sadt_id = $_POST['sadt_id'];

    $resultado = trim($_POST['resultado']);

    $stmt = $pdo->prepare("UPDATE sadt SET resultado = ?, status = 'concluído', biomedico_responsavel_id = ?, atualizado_em = NOW() WHERE id = ?");

    $stmt->execute([$resultado, $usuario_id, $sadt_id]);

}

// Buscar exames pendentes

$stmt = $pdo->prepare("SELECT sadt.*, pacientes.nome AS paciente_nome, pacientes.cpf 

                       FROM sadt 

                       JOIN pacientes ON sadt.paciente_id = pacientes.id 

                       WHERE sadt.status = 'pendente'");

$stmt->execute();

$pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Buscar exames concluídos

$stmt = $pdo->prepare("SELECT sadt.*, pacientes.nome AS paciente_nome, pacientes.cpf 

                       FROM sadt 

                       JOIN pacientes ON sadt.paciente_id = pacientes.id 

                       WHERE sadt.status = 'concluído' 

                       ORDER BY atualizado_em DESC");

$stmt->execute();

$concluidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Lançar Resultados</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body {

    background: #fdf5f7;

    font-family: 'Poppins', sans-serif;

}

.container {

    margin-top: 50px;

    max-width: 950px;

}

.card {

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    border: none;

}

.card-header {

    background-color: #800020;

    color: white;

    font-weight: bold;

}

textarea {

    resize: none;

}

.btn-lancar {

    background-color: #800020;

    color: white;

    border: none;

    transition: 0.3s;

}

.btn-lancar:hover {

    background-color: #5a0018;

}

.nav-tabs .nav-link.active {

    background-color: #800020 !important;

    color: white !important;

}

.nav-tabs .nav-link {

    color: #800020;

    font-weight: 600;

}

.badge {

    font-size: 0.9em;

}

h3 {

    color: #800020;

    font-weight: 700;

}

.btn-outline-secondary {

    border-color: #800020;

    color: #800020;

}

.btn-outline-secondary:hover {

    background-color: #800020;

    color: white;

}

</style>

</head>

<body>

<div class="container">

    <h3 class="text-center mb-4"><i class="fa-solid fa-vial-circle-check"></i> Lançar Resultados de Exames</h3>

    <ul class="nav nav-tabs mb-4" id="tabExames" role="tablist">

        <li class="nav-item" role="presentation">

            <button class="nav-link active" id="pendentes-tab" data-bs-toggle="tab" data-bs-target="#pendentes" type="button" role="tab">

                Pendentes

            </button>

        </li>

        <li class="nav-item" role="presentation">

            <button class="nav-link" id="concluidos-tab" data-bs-toggle="tab" data-bs-target="#concluidos" type="button" role="tab">

                Concluídos

            </button>

        </li>

    </ul>

    <div class="tab-content">

        <!-- TAB PENDENTES -->

        <div class="tab-pane fade show active" id="pendentes" role="tabpanel">

            <?php if (empty($pendentes)): ?>

                <div class="alert alert-info text-center">Nenhum exame pendente para lançamento.</div>

            <?php else: ?>

                <?php foreach ($pendentes as $exame): ?>

                    <div class="card mb-4">

                        <div class="card-header">

                            Exame: <?= htmlspecialchars($exame['tipo_exame']) ?>

                        </div>

                        <div class="card-body">

                            <p><strong>Paciente:</strong> <?= htmlspecialchars($exame['paciente_nome']) ?></p>

                            <p><strong>CPF:</strong> <?= htmlspecialchars($exame['cpf']) ?></p>

                            <p><strong>Status:</strong> <span class="badge bg-warning text-dark"><?= htmlspecialchars($exame['status']) ?></span></p>

                            <form method="POST" class="mt-3">

                                <input type="hidden" name="sadt_id" value="<?= $exame['id'] ?>">

                                <div class="mb-3">

                                    <label class="form-label"><strong>Resultado:</strong></label>

                                    <textarea name="resultado" class="form-control" rows="4" required></textarea>

                                </div>

                                <button type="submit" class="btn btn-lancar">

                                    <i class="fa-solid fa-check"></i> Lançar Resultado

                                </button>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <!-- TAB CONCLUÍDOS -->

        <div class="tab-pane fade" id="concluidos" role="tabpanel">

            <?php if (empty($concluidos)): ?>

                <div class="alert alert-secondary text-center">Nenhum exame concluído.</div>

            <?php else: ?>

                <?php foreach ($concluidos as $exame): ?>

                    <div class="card mb-4 border-success">

                        <div class="card-header bg-success text-white">

                            Exame: <?= htmlspecialchars($exame['tipo_exame']) ?>

                        </div>

                        <div class="card-body">

                            <p><strong>Paciente:</strong> <?= htmlspecialchars($exame['paciente_nome']) ?></p>

                            <p><strong>CPF:</strong> <?= htmlspecialchars($exame['cpf']) ?></p>

                            <p><strong>Status:</strong> <span class="badge bg-success"><?= htmlspecialchars($exame['status']) ?></span></p>

                            <p><strong>Resultado:</strong></p>

                            <div class="border rounded p-3 bg-light"><?= nl2br(htmlspecialchars($exame['resultado'])) ?></div>

                            <p class="text-muted mt-2"><small>Atualizado em <?= date('d/m/Y H:i', strtotime($exame['atualizado_em'])) ?></small></p>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>

    <div class="text-center mt-4">

        <a href="../painel_biomedico.php" class="btn btn-outline-secondary">

            <i class="fa-solid fa-arrow-left"></i> Voltar ao Painel

        </a>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>