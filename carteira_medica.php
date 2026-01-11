<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || strtolower($_SESSION['cargo']) !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Buscar dados do médico

$stmt = $pdo->prepare("SELECT nome, email, registro_profissional, assinatura_hash, criado_em FROM usuarios WHERE id = ?");

$stmt->execute([$usuario_id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Simulação de Data de Validade (Ex: 5 anos após o cadastro)

$validade = date('d/m/Y', strtotime($usuario['criado_em'] . ' + 5 years'));

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Identidade Profissional</title>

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

        --cor-sombra: rgba(114, 0, 38, 0.2);

    }

    /* Base */

    body {

        background: var(--cor-fundo);

        font-family: 'Poppins', sans-serif;

        color: var(--cor-texto);

        min-height: 100vh;

        display: flex;

        flex-direction: column;

    }

    /* Botão Voltar */

    .btn-voltar-top {

        color: var(--cor-vinho-claro);

        font-weight: 500;

        transition: color 0.3s;

        display: inline-flex;

        align-items: center;

        text-decoration: none;

        margin: 20px 0;

    }

    .btn-voltar-top:hover {

        color: var(--cor-vinho);

    }

    /* Estilo da Carteira (ID Card) */

    .card-carteira {

        background: linear-gradient(135deg, #ffffff 0%, #f7f7f7 100%);

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        max-width: 450px;

        width: 90%;

        margin: 0 auto 60px; /* Ajuste para centralizar e dar espaço no final */

        padding: 30px;

        position: relative;

        overflow: hidden;

        border: 1px solid #eee;

        animation: fadeIn 0.8s ease-out;

    }

    /* Efeito de background circular Vinho */

    .card-carteira::before {

        content: "";

        position: absolute;

        top: -100px;

        right: -100px;

        width: 250px;

        height: 250px;

        background: radial-gradient(circle, rgba(165, 42, 42, 0.15) 0%, rgba(114, 0, 38, 0.1) 80%);

        border-radius: 50%;

        transition: 0.5s;

    }

    .card-carteira:hover::before {

         top: -120px;

         right: -120px;

         opacity: 0.9;

    }

    /* Header da Carteira */

    .card-header-carteira {

        border-bottom: 2px solid var(--cor-vinho-claro);

        padding-bottom: 15px;

        margin-bottom: 20px;

    }

    h3 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        font-weight: 700;

        font-size: 1.8rem;

    }

    h3 i {

        margin-right: 10px;

        font-size: 1.1em;

        animation: heartbeat 2s infinite;

    }

    /* Informações */

    .info-item {

        display: flex;

        align-items: center;

        margin-bottom: 12px;

        background: #fdfdff;

        padding: 8px;

        border-radius: 8px;

        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);

        transition: transform 0.3s;

    }

    

    .info-item:hover {

        transform: translateX(5px);

    }

    .info-item i {

        color: var(--cor-vinho);

        font-size: 1.2em;

        margin-right: 10px;

        width: 25px; /* Fixa a largura para alinhamento */

    }

    .info-label {

        font-weight: 600;

        color: var(--cor-vinho-claro);

        margin-right: 5px;

    }

    code {

        background: #f5f5f5;

        padding: 2px 5px;

        border-radius: 4px;

        font-size: 0.85em;

        color: var(--cor-texto);

        word-break: break-all;

    }

    .qrcode-box {

        margin-top: 25px;

        padding-top: 15px;

        border-top: 1px dashed #ccc;

        text-align: center;

    }

    .qrcode-box img {

        width: 140px;

        height: 140px;

        border: 4px solid var(--cor-vinho);

        border-radius: 10px;

        transition: transform 0.4s;

    }

    .qrcode-box img:hover {

        transform: scale(1.05) rotate(2deg);

    }

    /* Rodapé da Carteira (Validade/Emissão) */

    .card-footer-carteira {

        display: flex;

        justify-content: space-between;

        margin-top: 20px;

        padding-top: 15px;

        border-top: 1px solid #eee;

    }

    .card-footer-carteira span {

        font-size: 0.85em;

    }

    

    .validade {

        font-weight: 600;

        color: var(--cor-vinho-claro);

    }

    

    .valido {

        color: #28a745;

        animation: blink 1s infinite;

    }

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; transform: translateY(20px); }

        to { opacity: 1; transform: translateY(0); }

    }

    @keyframes heartbeat {

        0% { transform: scale(1); }

        25% { transform: scale(1.05); }

        50% { transform: scale(1); }

        75% { transform: scale(1.05); }

        100% { transform: scale(1); }

    }

    @keyframes blink {

        0%, 100% { opacity: 1; }

        50% { opacity: 0.5; }

    }

</style>

</head>

<body class="d-flex align-items-center justify-content-center">

<div class="container text-center" style="max-width: 500px;">

    <a href="../painel_medico.php" class="btn-voltar-top">

        <i class="ri-arrow-left-line"></i> Voltar ao Painel

    </a>

</div>

<div class="card-carteira">

    <div class="card-header-carteira text-center">

        <h3><i class="ri-stethoscope-line"></i> Identidade Profissional</h3>

        <p class="text-muted"><small>Hospital Brasileiro Amil</small></p>

    </div>

    <div class="info text-start">

        

        <div class="info-item">

            <i class="ri-user-line"></i>

            <span class="info-label">Nome:</span>

            <?= htmlspecialchars($usuario['nome']) ?>

        </div>

        

        <div class="info-item">

            <i class="ri-mail-line"></i>

            <span class="info-label">Email:</span>

            <?= htmlspecialchars($usuario['email']) ?>

        </div>

        

        <div class="info-item">

            <i class="ri-id-card-line"></i>

            <span class="info-label">Registro Profissional:</span>

            <strong class="text-secondary"><?= htmlspecialchars($usuario['registro_profissional']) ?></strong>

        </div>

        

        <div class="info-item">

            <i class="ri-nurse-line"></i>

            <span class="info-label">Cargo:</span>

            Médico

        </div>

        

        <div class="info-item">

            <i class="ri-shield-keyhole-line"></i>

            <span class="info-label">Assinatura Digital:</span> 

            <?php if ($usuario['assinatura_hash']): ?>

                <code><?= substr($usuario['assinatura_hash'], 0, 20) ?>...</code>

            <?php else: ?>

                <span class="text-danger"><i class="ri-error-warning-line"></i> Não cadastrada</span>

            <?php endif; ?>

        </div>

        

        <div class="info-item">

            <i class="ri-calendar-check-line"></i>

            <span class="info-label">Cadastro desde:</span>

            <?= date('d/m/Y', strtotime($usuario['criado_em'])) ?>

        </div>

    </div>

    <div class="qrcode-box">

        <p class="mb-2"><small>QR Code de Autenticação</small></p>

        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($usuario['nome'] . ' - ' . $usuario['registro_profissional']) ?>" alt="QR Code" title="Dados para verificação">

    </div>

    <div class="card-footer-carteira">

        <span class="validade">

            <i class="ri-calendar-todo-line"></i> Válido até: <?= $validade ?>

        </span>

        <span class="valido">

             <i class="ri-check-line"></i> Ativo

        </span>

    </div>

</div>

</body>

</html>

