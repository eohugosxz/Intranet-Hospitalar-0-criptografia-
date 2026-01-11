<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../login.php");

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

<title>E-Amil | Receitas Médicas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

/* 🎨 Cores Vinho */

:root {

    --cor-vinho: #720026; 

    --cor-vinho-claro: #A52A2A; 

    --cor-hover: #5a001e; 

    --cor-fundo-claro: #f8f0f0; 

}

body {

    background: #f5f6fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 35px;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: var(--cor-vinho);

    font-weight: 700;

}

.btn-vinho {

    background: var(--cor-vinho);

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

    border: none;

}

.btn-vinho:hover { 

    background: var(--cor-hover); 

    color: white;

}

.btn-voltar {

    color: var(--cor-vinho);

    font-weight: 600;

}

.btn-voltar:hover {

    color: var(--cor-vinho-claro);

}

.table th {

    color: var(--cor-vinho);

    font-weight: 600;

}

/* Estilo adicional para a tabela */

.table {

    border-collapse: separate;

    border-spacing: 0 10px;

}

.table tbody tr {

    box-shadow: 0 2px 4px rgba(0,0,0,0.05);

    background-color: #ffffff;

    border-radius: 8px;

}

.table tbody tr:hover {

    background-color: var(--cor-fundo-claro);

}

.table td, .table th {

    border-top: none;

    padding: 15px;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_medico.php" class="text-decoration-none mb-3 d-inline-block btn-voltar">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-prescription"></i> Emitir Receita Médica</h3>

        <p class="text-muted mb-4">Selecione o paciente para emitir uma nova receita.</p>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Nome</th>

                        <th>CPF</th>

                        <th>Data de Nascimento</th>

                        <th>Telefone</th>

                        <th>Ação</th>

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

                                    <a href="nova_receita.php?paciente_id=<?= $p['id'] ?>" class="btn btn-vinho btn-sm">

                                        <i class="fa-solid fa-file-waveform"></i> Emitir Receita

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

