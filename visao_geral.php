<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../../index.php");

    exit();

}

// Contagens gerais

$total_pacientes = $pdo->query("SELECT COUNT(*) FROM pacientes")->fetchColumn();

$total_exames = $pdo->query("SELECT COUNT(*) FROM sadt")->fetchColumn();

$total_membros = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE ativo = 1")->fetchColumn();

$total_entradas = $pdo->query("SELECT SUM(valor) FROM financeiro WHERE tipo='entrada'")->fetchColumn() ?? 0;

$total_saidas = $pdo->query("SELECT SUM(valor) FROM financeiro WHERE tipo='saida'")->fetchColumn() ?? 0;

$saldo = $total_entradas - $total_saidas;

// Últimos exames

$ultimos_exames = $pdo->query("

    SELECT sadt.id, p.nome AS paciente, sadt.tipo_exame, sadt.status

    FROM sadt 

    JOIN pacientes p ON sadt.paciente_id = p.id

    ORDER BY sadt.criado_em DESC LIMIT 5

")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil |Visão Geral</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body {

    background-color: #fffaf0;

    font-family: 'Poppins', sans-serif;

}

.header {

    color: #b8860b;

    font-weight: 700;

    text-align: center;

    margin-top: 20px;

}

.card-resumo {

    background: linear-gradient(135deg, #ffecb3, #ffd54f);

    border-radius: 15px;

    padding: 25px;

    text-align: center;

    color: #4e342e;

    font-weight: 600;

    box-shadow: 0 3px 10px rgba(0,0,0,0.1);

}

.card-resumo h4 {

    color: #b8860b;

}

.table thead {

    background-color: #b8860b;

    color: white;

}

.table tbody tr:hover {

    background-color: #fff3cd;

}

.btn-voltar {

    color: #b8860b;

    text-decoration: none;

    font-weight: 600;

}

.btn-voltar:hover {

    text-decoration: underline;

}

.card-grafico {

    background: white;

    border-radius: 15px;

    padding: 20px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.1);

}

</style>

</head>

<body>

<div class="container mt-4">

    <a href="../painel_diretor.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>

    <h2 class="header"><i class="fa-solid fa-chart-line"></i> Visão Geral do Sistema</h2>

    <!-- Cards Resumo -->

    <div class="row mt-4 text-center">

        <div class="col-md-3 mb-3">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-user-injured"></i> Pacientes</h4>

                <p><?= $total_pacientes ?></p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-flask-vial"></i> Exames</h4>

                <p><?= $total_exames ?></p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-user-tie"></i> Membros</h4>

                <p><?= $total_membros ?></p>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-scale-balanced"></i> Saldo</h4>

                <p>R$ <?= number_format($saldo, 2, ',', '.') ?></p>

            </div>

        </div>

    </div>

    <!-- Gráficos -->

    <div class="row mt-4">

        <div class="col-md-6 mb-4">

            <div class="card-grafico">

                <h5 class="text-center text-secondary"><i class="fa-solid fa-coins"></i> Financeiro</h5>

                <canvas id="graficoFinanceiro"></canvas>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card-grafico">

                <h5 class="text-center text-secondary"><i class="fa-solid fa-vial"></i> Status dos Exames</h5>

                <canvas id="graficoExames"></canvas>

            </div>

        </div>

    </div>

    <!-- Últimos Exames -->

    <div class="card-grafico mt-4">

        <h5 class="text-secondary"><i class="fa-solid fa-clock-rotate-left"></i> Últimos Exames Registrados</h5>

        <div class="table-responsive mt-3">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Paciente</th>

                        <th>Tipo de Exame</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if ($ultimos_exames): ?>

                        <?php foreach ($ultimos_exames as $ex): ?>

                            <tr>

                                <td><?= $ex['id'] ?></td>

                                <td><?= htmlspecialchars($ex['paciente']) ?></td>

                                <td><?= htmlspecialchars($ex['tipo_exame']) ?></td>

                                <td>

                                    <?php if ($ex['status'] == 'pendente'): ?>

                                        <span class="badge bg-warning text-dark">Pendente</span>

                                    <?php elseif ($ex['status'] == 'concluído'): ?>

                                        <span class="badge bg-success">Concluído</span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary"><?= htmlspecialchars($ex['status']) ?></span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr><td colspan="4" class="text-center text-muted">Nenhum exame registrado</td></tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

const ctxFinanceiro = document.getElementById('graficoFinanceiro');

new Chart(ctxFinanceiro, {

    type: 'doughnut',

    data: {

        labels: ['Entradas', 'Saídas'],

        datasets: [{

            data: [<?= $total_entradas ?>, <?= $total_saidas ?>],

            backgroundColor: ['#b8860b', '#ffb300'],

            borderWidth: 1

        }]

    },

    options: {

        plugins: { legend: { position: 'bottom' } }

    }

});

const ctxExames = document.getElementById('graficoExames');

new Chart(ctxExames, {

    type: 'bar',

    data: {

        labels: ['Pendentes', 'Concluídos', 'Outros'],

        datasets: [{

            label: 'Exames',

            data: [

                <?= $pdo->query("SELECT COUNT(*) FROM sadt WHERE status='pendente'")->fetchColumn() ?>,

                <?= $pdo->query("SELECT COUNT(*) FROM sadt WHERE status='concluído'")->fetchColumn() ?>,

                <?= $pdo->query("SELECT COUNT(*) FROM sadt WHERE status NOT IN ('pendente','concluído')")->fetchColumn() ?>

            ],

            backgroundColor: ['#ffca28', '#81c784', '#e0e0e0']

        }]

    },

    options: {

        plugins: { legend: { display: false } },

        scales: { y: { beginAtZero: true } }

    }

});

</script>

</body>

</html>