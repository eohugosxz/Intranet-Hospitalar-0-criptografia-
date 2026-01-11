<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

// Buscar pacientes

$stmt = $pdo->query("SELECT * FROM pacientes ORDER BY criado_em DESC");

$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Vacinação</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f5f6fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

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

.table th {

    color: #198754;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_enfermeiro.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-syringe"></i> Controle de Vacinas</h3>

        <p class="text-muted mb-4">Selecione o paciente para aplicar vacina ou visualizar sua caderneta digital.</p>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Nome</th>

                        <th>CPF</th>

                        <th>Data de Nascimento</th>

                        <th>Telefone</th>

                        <th>Ações</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($pacientes) > 0): ?>

                        <?php foreach ($pacientes as $p): ?>

                            <tr>

                                <td><?= htmlspecialchars($p['id']) ?></td>

                                <td><?= htmlspecialchars($p['nome']) ?></td>

                                <td><?= htmlspecialchars($p['cpf']) ?></td>

                                <td><?= htmlspecialchars(date('d/m/Y', strtotime($p['data_nascimento']))) ?></td>

                                <td><?= htmlspecialchars($p['telefone']) ?></td>

                                <td>

                                    <a href="nova_vacina.php?paciente_id=<?= $p['id'] ?>" class="btn btn-verde btn-sm me-1">

                                        <i class="fa-solid fa-syringe"></i> Aplicar

                                    </a>

                                    <a href="caderneta_vacinas.php?paciente_id=<?= $p['id'] ?>" class="btn btn-outline-success btn-sm">

                                        <i class="fa-solid fa-notes-medical"></i> Caderneta

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="text-center text-muted">Nenhum paciente encontrado.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>