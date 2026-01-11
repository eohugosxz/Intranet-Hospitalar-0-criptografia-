<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../login.php");

    exit();

}

// Verifica se o ID do atestado foi passado

if (!isset($_GET['id']) || empty($_GET['id'])) {

    header("Location: atestados.php");

    exit();

}

$atestado_id = $_GET['id'];

// Buscar informações do atestado

// MODIFICADO: Buscando registro_profissional e assinatura_hash do médico (u)

$stmt = $pdo->prepare("

    SELECT a.*, p.nome AS paciente_nome, p.cpf, p.data_nascimento, p.telefone, 

           u.nome AS medico_nome, u.registro_profissional, u.assinatura_hash AS medico_assinatura_hash,

           ad.hash_assinatura AS atestado_assinatura_hash

    FROM atestados a

    JOIN pacientes p ON a.paciente_id = p.id

    JOIN usuarios u ON a.profissional_id = u.id

    LEFT JOIN assinaturas_digitais ad 

           ON ad.documento_tipo = 'atestado' AND ad.documento_id = a.id

    WHERE a.id = :id

");

$stmt->execute([':id' => $atestado_id]);

$atestado = $stmt->fetch(PDO::FETCH_ASSOC);

// Se não encontrar o atestado

if (!$atestado) {

    header("Location: atestados.php");

    exit();

}

// Calcula a idade (apenas para exibição)

$dataNascimento = new DateTime($atestado['data_nascimento']);

$hoje = new DateTime();

$idade = $hoje->diff($dataNascimento)->y;

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Visualização Atestado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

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

        background: var(--cor-fundo);

        font-family: 'Poppins', sans-serif;

        color: var(--cor-texto);

    }

    .container {

        padding-top: 50px;

        padding-bottom: 50px;

    }

    /* Card Principal */

    .card-custom {

        background: white;

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        padding: 30px;

        animation: fadeIn 0.6s ease-out;

    }

    /* Títulos e Ícones */

    h3, h4 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        border-bottom: 2px solid var(--cor-vinho-claro);

        padding-bottom: 10px;

        margin-bottom: 20px;

        font-weight: 700;

        font-size: 1.6rem;

    }

    h3 i, h4 i {

        margin-right: 10px;

        color: var(--cor-vinho-claro);

    }

    /* Labels de Informação */

    .info-label {

        font-weight: 600;

        color: var(--cor-vinho-claro);

        margin-right: 5px;

    }

    .info-item {

        margin-bottom: 8px;

    }

    

    .info-item p {

        margin-bottom: 0;

    }

    /* Box de Assinatura */

    .signature-box {

        background: #f8f0f0; /* Fundo mais claro */

        border-left: 6px solid var(--cor-vinho);

        padding: 20px;

        border-radius: 10px;

        margin-top: 25px;

        transition: 0.3s;

        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);

    }

    .signature-box:hover {

        background: #fdfafa;

        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

    }

    .signature-box p, .signature-box code {

        font-size: 0.95em;

    }

    .signature-box code {

        display: block;

        word-break: break-all;

        background: white;

        padding: 8px;

        border-radius: 6px;

        border: 1px dashed #ccc;

        font-weight: 500;

        color: var(--cor-texto);

    }

    

    /* Botões */

    .btn-vinho {

        background: var(--cor-vinho);

        color: white;

        font-weight: 600;

        border-radius: 10px;

        padding: 10px 20px;

        transition: 0.3s ease, transform 0.1s;

        box-shadow: 0 4px 10px rgba(114, 0, 38, 0.3);

    }

    .btn-vinho:hover { 

        background: var(--cor-vinho-claro); 

        color: white;

        box-shadow: 0 6px 15px rgba(165, 42, 42, 0.4);

    }

    .btn-vinho:active {

        transform: scale(0.98);

    }

    /* Link Voltar */

    .btn-voltar {

        color: var(--cor-vinho-claro);

        font-weight: 500;

        transition: color 0.3s;

        margin-bottom: 20px;

        display: inline-flex;

        align-items: center;

    }

    .btn-voltar:hover {

        color: var(--cor-vinho);

    }

    

    .btn-voltar i {

        margin-right: 5px;

    }

    /* Responsividade */

    @media (max-width: 768px) {

        .card-custom {

            padding: 20px;

            border-radius: 15px;

        }

        h3, h4 {

            font-size: 1.4rem;

        }

        .container {

            padding-top: 20px;

            padding-bottom: 20px;

        }

    }

    

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; transform: translateY(15px); }

        to { opacity: 1; transform: translateY(0); }

    }

    

    .signature-box {

        animation: slideInUp 0.5s ease-out;

    }

    @keyframes slideInUp {

        from { opacity: 0; transform: translateY(20px); }

        to { opacity: 1; transform: translateY(0); }

    }

</style>

</head>

<body>

<div class="container">

    <a href="atestados.php" class="text-decoration-none btn-voltar">

        <i class="ri-arrow-left-line"></i> Voltar à Lista de Atestados

    </a>

    <div class="card-custom">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h3><i class="ri-heart-pulse-fill"></i> Detalhes do Atestado</h3>

            <span class="text-muted small" title="Data e Hora da Emissão">

                <i class="ri-time-line me-1"></i> Emissão: <?= date('d/m/Y H:i', strtotime($atestado['criado_em'])) ?>

            </span>

        </div>

        <div class="mb-4 p-3 bg-light rounded-3">

            <h4><i class="ri-user-3-line"></i> Paciente</h4>

            <div class="row">

                <div class="col-md-6 info-item">

                    <p><span class="info-label">Nome:</span> <?= htmlspecialchars($atestado['paciente_nome']) ?></p>

                </div>

                <div class="col-md-6 info-item">

                    <p><span class="info-label">CPF:</span> <?= htmlspecialchars($atestado['cpf']) ?></p>

                </div>

                <div class="col-md-6 info-item">

                    <p><span class="info-label">Nascimento:</span> <?= date('d/m/Y', strtotime($atestado['data_nascimento'])) ?> (<?= $idade ?> anos)</p>

                </div>

                <div class="col-md-6 info-item">

                    <p><span class="info-label">Telefone:</span> <?= htmlspecialchars($atestado['telefone']) ?></p>

                </div>

            </div>

        </div>

        <hr class="text-muted">

        <div class="mb-4">

            <h4><i class="ri-file-text-line"></i> Conteúdo do Atestado</h4>

            <div class="info-item">

                <p><span class="info-label">Diagnóstico:</span> <?= nl2br(htmlspecialchars($atestado['diagnostico'])) ?></p>

            </div>

            <div class="info-item">

                <p><span class="info-label">Afastamento:</span> <strong class="text-danger"><?= htmlspecialchars($atestado['dias_afastamento']) ?> dia(s)</strong></p>

            </div>

            <div class="info-item">

                <p><span class="info-label">Observações:</span> <?= nl2br(htmlspecialchars($atestado['observacoes'])) ?></p>

            </div>

        </div>

        <hr class="text-muted">

        <div class="mb-4">

            <h4><i class="ri-user-doctor-line"></i> Médico Responsável</h4>

            <div class="row">

                <div class="col-md-6 info-item">

                    <p><span class="info-label">Nome:</span> <?= htmlspecialchars($atestado['medico_nome']) ?></p>

                </div>

                <div class="col-md-6 info-item">

                    <p><span class="info-label">Registro Profissional:</span> <?= htmlspecialchars($atestado['registro_profissional']) ?></p>

                </div>

            </div>

        </div>

        <?php if (!empty($atestado['atestado_assinatura_hash'])): ?>

            <div class="signature-box mt-4">

                <p class="mb-1"><i class="ri-shield-check-line"></i> <strong>Assinatura Digital do Documento</strong></p>

                <p class="mb-2">Assinado Digitalmente por: <strong><?= htmlspecialchars($atestado['medico_nome']) ?></strong></p>

                

                <p class="mb-1">Código de Validação do Atestado:</p>

                <code><?= htmlspecialchars($atestado['atestado_assinatura_hash']) ?></code>

                

                <?php if (!empty($atestado['medico_assinatura_hash'])): ?>

                    <p class="mt-3 mb-1"><i class="ri-fingerprint-line"></i> Assinatura Digital do Médico:</p>

                    <code class="text-secondary"><?= htmlspecialchars($atestado['medico_assinatura_hash']) ?></code>

                <?php endif; ?>

            </div>

        <?php else: ?>

            <div class="alert alert-warning mt-4 signature-box">

                <i class="ri-alert-line"></i> Este atestado ainda não possui o Hash de Assinatura Digital do Documento.

            </div>

        <?php endif; ?>

        <div class="mt-5 text-center">

            <button onclick="window.print()" class="btn btn-vinho w-75">

                <i class="ri-printer-line"></i> Imprimir Atestado

            </button>

        </div>

    </div>

</div>

</body>

</html>

