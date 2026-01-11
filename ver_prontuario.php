<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || strtolower($_SESSION['cargo']) !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

// Verifica se o ID do paciente foi passado

if (!isset($_GET['id']) || empty($_GET['id'])) {

    header("Location: prontuario.php");

    exit();

}

$paciente_id = $_GET['id'];

// 1. Busca dados do paciente

$stmt = $pdo->prepare("SELECT id, nome, cpf, data_nascimento, telefone FROM pacientes WHERE id = ?");

$stmt->execute([$paciente_id]);

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    die("Paciente não encontrado.");

}

// Calcula a idade

$dataNascimento = new DateTime($paciente['data_nascimento']);

$hoje = new DateTime();

$idade = $hoje->diff($dataNascimento)->y;

// 2. Busca Fichas de Atendimento (Histórico)

$stmtFichas = $pdo->prepare("

    SELECT fa.*, u.nome AS medico_nome 

    FROM fichas_atendimento fa

    JOIN usuarios u ON fa.medico_id = u.id

    WHERE fa.paciente_id = ?

    ORDER BY fa.criado_em DESC

");

$stmtFichas->execute([$paciente_id]);

$fichas = $stmtFichas->fetchAll(PDO::FETCH_ASSOC);

// 3. Busca Atestados Emitidos

$stmtAtestados = $pdo->prepare("

    SELECT a.*, u.nome AS medico_nome 

    FROM atestados a

    JOIN usuarios u ON a.profissional_id = u.id

    WHERE a.paciente_id = ?

    ORDER BY a.criado_em DESC

");

$stmtAtestados->execute([$paciente_id]);

$atestados = $stmtAtestados->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Prontuário de <?= htmlspecialchars($paciente['nome']) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700&display=swap" rel="stylesheet">

<style>

    /* Variáveis de Cores Vinho */

    :root {

        --cor-vinho: #720026; /* Vinho principal escuro */

        --cor-vinho-claro: #A52A2A; /* Marrom-vinho para detalhes */

        --cor-fundo: #fbfbfd;

        --cor-texto: #333;

        --cor-sombra: rgba(114, 0, 38, 0.1);

    }

    /* Base */

    body {

        font-family: 'Poppins', sans-serif;

        background-color: var(--cor-fundo);

        padding: 40px 20px;

    }

    /* Contêiner Principal */

    .container-custom {

        background-color: #ffffff;

        padding: 40px;

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        width: 100%;

        max-width: 1200px;

        animation: fadeIn 0.8s ease-out;

    }

    /* Cabeçalho */

    h1 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        margin-bottom: 30px;

        font-size: 2.2rem;

        font-weight: 700;

    }

    

    h1 i {

        margin-right: 10px;

        color: var(--cor-vinho-claro);

        animation: pulse 2s infinite;

    }

    

    h4 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho-claro);

        font-weight: 600;

        margin-top: 30px;

        padding-bottom: 10px;

        border-bottom: 2px solid #eee;

        display: flex;

        align-items: center;

    }

    

    h4 i {

        margin-right: 10px;

    }

    /* Dados do Paciente (Bloco Principal) */

    .paciente-header {

        background: #f8f0f0;

        border-left: 6px solid var(--cor-vinho);

        padding: 20px;

        border-radius: 10px;

        margin-bottom: 30px;

        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);

    }

    

    .paciente-header strong {

        color: var(--cor-vinho);

        font-weight: 600;

    }

    /* Botão Voltar */

    .btn-voltar {

        color: var(--cor-vinho-claro);

        font-weight: 500;

        transition: color 0.3s;

        margin-bottom: 20px;

        display: inline-flex;

        align-items: center;

        text-decoration: none;

    }

    .btn-voltar:hover {

        color: var(--cor-vinho);

    }

    /* Fichas e Atestados (Cards de Histórico) */

    .history-card {

        background: #f9f9f9;

        border: 1px solid #eee;

        border-radius: 15px;

        padding: 20px;

        margin-bottom: 15px;

        transition: transform 0.3s, box-shadow 0.3s;

        animation: slideInUp 0.5s ease-out;

    }

    

    .history-card:hover {

        transform: translateY(-3px);

        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);

    }

    .card-title-item {

        font-weight: 600;

        color: var(--cor-vinho);

        display: flex;

        align-items: center;

        gap: 8px;

    }

    

    .card-footer-item {

        font-size: 0.85em;

        color: #777;

    }

    /* Botões de Ação Rápida */

    .quick-actions a {

        background-color: var(--cor-vinho-claro);

        color: white;

        font-weight: 500;

        border-radius: 8px;

        padding: 10px 15px;

        transition: 0.3s ease, transform 0.1s;

        text-decoration: none;

        display: inline-flex;

        align-items: center;

    }

    

    .quick-actions a:hover {

        background-color: var(--cor-vinho);

        transform: translateY(-1px);

    }

    

    .quick-actions i {

        margin-right: 5px;

    }

    

    /* Responsividade */

    @media (max-width: 768px) {

        body {

            padding: 20px 10px;

        }

        .container-custom {

            padding: 20px;

        }

        h1 {

            font-size: 1.8rem;

        }

        .paciente-header {

            padding: 15px;

        }

        .quick-actions {

            flex-direction: column;

            gap: 10px;

        }

    }

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; transform: translateY(20px); }

        to { opacity: 1; transform: translateY(0); }

    }

    @keyframes pulse {

        0% { transform: scale(1); }

        50% { transform: scale(1.03); }

        100% { transform: scale(1); }

    }

    @keyframes slideInUp {

        from { opacity: 0; transform: translateY(10px); }

        to { opacity: 1; transform: translateY(0); }

    }

</style>

</head>

<body>

<div class="container-custom">

    <a href="prontuario.php" class="btn-voltar">

        <i class="ri-arrow-left-line"></i> Voltar à Lista de Pacientes

    </a>

    <h1><i class="ri-pulse-line"></i> Prontuário Médico Digital</h1>

    <h2 class="h5 text-muted">Paciente: <strong class="text-dark"><?= htmlspecialchars($paciente['nome']) ?></strong></h2>

    <div class="paciente-header row">

        <div class="col-md-3"><strong>CPF:</strong> <?= htmlspecialchars($paciente['cpf']) ?></div>

        <div class="col-md-4"><strong>Nasc:</strong> <?= date('d/m/Y', strtotime($paciente['data_nascimento'])) ?> (<?= $idade ?> anos)</div>

        <div class="col-md-5"><strong>Telefone:</strong> <?= htmlspecialchars($paciente['telefone']) ?></div>

    </div>

    

    <div class="quick-actions d-flex gap-3 justify-content-end mb-4">

        <a href="nova_ficha.php?paciente_id=<?= urlencode($paciente['id']) ?>" class="btn-quick-ficha">

            <i class="ri-file-add-line"></i> Nova Ficha de Atendimento

        </a>

        <a href="novo_atestado.php?paciente_id=<?= urlencode($paciente['id']) ?>" class="btn-quick-atestado">

            <i class="ri-file-shield-line"></i> Emitir Novo Atestado

        </a>

    </div>

    <hr class="text-muted">

    <h4><i class="ri-history-line"></i> Histórico de Fichas de Atendimento (<?= count($fichas) ?>)</h4>

    

    <?php if (count($fichas) > 0): ?>

        <div class="row">

        <?php foreach ($fichas as $f): ?>

            <div class="col-md-6">

                <div class="history-card">

                    <div class="card-title-item"><i class="ri-stethoscope-fill"></i> Atendimento em: <?= date('d/m/Y H:i', strtotime($f['criado_em'])) ?></div>

                    <p class="mt-2 mb-1"><strong>Diagnóstico:</strong> <?= nl2br(htmlspecialchars($f['diagnostico'])) ?></p>

                    <p class="mb-2"><strong>Observações:</strong> <?= nl2br(htmlspecialchars($f['observacoes'])) ?></p>

                    <div class="card-footer-item">

                        <i class="ri-user-star-line"></i> Médico: <?= htmlspecialchars($f['medico_nome']) ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center mt-3">

            <i class="ri-information-line"></i> Nenhuma ficha de atendimento registrada para este paciente.

        </div>

    <?php endif; ?>

    <hr class="text-muted mt-4">

    <h4><i class="ri-file-text-line"></i> Atestados Emitidos (<?= count($atestados) ?>)</h4>

    <?php if (count($atestados) > 0): ?>

        <div class="row">

        <?php foreach ($atestados as $a): ?>

            <div class="col-md-6">

                <div class="history-card">

                    <div class="card-title-item text-danger"><i class="ri-calendar-event-line"></i> Afastamento: <?= htmlspecialchars($a['dias_afastamento']) ?> dia(s)</div>

                    <p class="mt-2 mb-1"><strong>Diagnóstico:</strong> <?= nl2br(htmlspecialchars($a['diagnostico'])) ?></p>

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="card-footer-item">

                            <i class="ri-user-star-line"></i> Médico: <?= htmlspecialchars($a['medico_nome']) ?>

                        </div>

                        <a href="visualizar_atestado.php?id=<?= urlencode($a['id']) ?>" class="btn-ver btn btn-sm" style="background-color: var(--cor-vinho); color: white; border-radius: 6px;">

                            <i class="ri-eye-line"></i> Ver

                        </a>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="alert alert-info text-center mt-3">

            <i class="ri-information-line"></i> Nenhum atestado médico emitido para este paciente.

        </div>

    <?php endif; ?>

    

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

