<?php

session_start();

require_once '../../conexao.php';

// Proteção de acesso

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

$mensagem = "";

// Verifica se veio o ID do paciente

if (!isset($_GET['paciente_id'])) {

    header("Location: ficha_atendimento.php");

    exit();

}

$paciente_id = $_GET['paciente_id'];

// Busca dados do paciente

$stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");

$stmt->execute([$paciente_id]);

$paciente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    die("Paciente não encontrado. ID buscado: " . htmlspecialchars($paciente_id));

}

// Calcula a idade

$dataNascimento = new DateTime($paciente['data_nascimento']);

$hoje = new DateTime();

$idade = $hoje->diff($dataNascimento)->y;

// ---------------------------

// SALVAR FICHA DE ATENDIMENTO

// ---------------------------

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $sql = "INSERT INTO fichas_atendimento (paciente_id, medico_id, diagnostico, observacoes, criado_em)

            VALUES (:paciente_id, :medico_id, :diagnostico, :observacoes, NOW())";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        ':paciente_id' => $paciente_id,

        ':medico_id' => $_SESSION['usuario_id'],

        ':diagnostico' => $_POST['diagnostico'],

        ':observacoes' => $_POST['observacoes']

    ]);

    $mensagem = "✅ Ficha de atendimento registrada com sucesso!";

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Nova Ficha de Atendimento</title>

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

        background-color: var(--cor-fundo);

        font-family: 'Poppins', sans-serif;

        color: var(--cor-texto);

        min-height: 100vh;

        display: flex;

        flex-direction: column;

    }

    .container {

        max-width: 750px;

        margin: 40px auto;

        width: 90%;

    }

    /* Card Principal */

    .card-custom {

        background: white;

        padding: 30px;

        border-radius: 20px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        animation: fadeIn 0.6s ease-out;

    }

    /* Títulos */

    h3 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho);

        font-weight: 700;

        font-size: 1.8rem;

        padding-bottom: 10px;

        border-bottom: 2px solid var(--cor-vinho-claro);

        margin-bottom: 25px;

    }

    h3 i {

        margin-right: 10px;

        color: var(--cor-vinho-claro);

    }

    h5 {

        font-family: 'Montserrat', sans-serif;

        color: var(--cor-vinho-claro);

        font-weight: 600;

        font-size: 1.2rem;

        margin-bottom: 15px;

        display: flex;

        align-items: center;

    }

    h5 i {

        margin-right: 8px;

    }

    /* Dados do Paciente */

    .paciente-info-box {

        background: #f8f0f0; /* Fundo suave */

        padding: 15px;

        border-radius: 10px;

        border-left: 5px solid var(--cor-vinho);

        margin-bottom: 25px;

        animation: slideInLeft 0.5s ease-out;

    }

    .paciente-info-box p {

        margin-bottom: 5px;

    }

    .paciente-info-box strong {

        font-weight: 600;

        color: var(--cor-vinho);

    }

    /* Formulário */

    .form-group-custom {

        margin-bottom: 20px;

    }

    label {

        font-weight: 600;

        color: var(--cor-texto);

        display: block;

        margin-bottom: 5px;

        display: flex;

        align-items: center;

    }

    label i {

        margin-right: 8px;

        color: var(--cor-vinho);

        font-size: 1.1em;

    }

    textarea.form-control {

        padding: 12px;

        border-radius: 10px;

        border: 1px solid #ddd;

        font-size: 15px;

        width: 100%;

        box-sizing: border-box;

        transition: border-color 0.3s, box-shadow 0.3s;

        font-family: 'Poppins', sans-serif;

    }

    textarea.form-control:focus {

        border-color: var(--cor-vinho-claro);

        box-shadow: 0 0 0 3px rgba(165, 42, 42, 0.1);

        outline: none;

    }

    /* Botão Salvar */

    .btn-vinho {

        background: var(--cor-vinho);

        color: white;

        font-weight: 600;

        border-radius: 10px;

        padding: 12px 20px;

        border: none;

        transition: 0.3s ease, transform 0.1s;

        text-transform: uppercase;

        letter-spacing: 0.5px;

        display: flex;

        align-items: center;

        justify-content: center;

        box-shadow: 0 5px 15px rgba(114, 0, 38, 0.3);

    }

    .btn-vinho:hover { 

        background: var(--cor-vinho-claro); 

        color: white;

        box-shadow: 0 6px 15px rgba(165, 42, 42, 0.4);

    }

    .btn-vinho:active {

        transform: scale(0.98);

    }

    .btn-vinho i {

        margin-right: 10px;

        font-size: 1.2em;

    }

    /* Mensagem de Sucesso */

    .alert-success {

        background: #e9f7ef;

        color: #388e3c;

        border: 1px solid #c8e6c9;

        padding: 15px;

        border-radius: 10px;

        font-weight: 600;

        animation: slideInDown 0.5s ease-out;

        margin-bottom: 25px;

    }

    /* Link Voltar */

    .btn-voltar-link {

        color: var(--cor-vinho-claro);

        font-weight: 500;

        transition: color 0.3s;

        margin-bottom: 20px;

        display: inline-flex;

        align-items: center;

        text-decoration: none;

    }

    .btn-voltar-link:hover {

        color: var(--cor-vinho);

        text-decoration: none;

    }

    .btn-voltar-link i {

        margin-right: 5px;

    }

    /* Responsividade */

    @media (max-width: 768px) {

        .container {

            margin: 20px 10px;

            padding: 0;

        }

        .card-custom {

            padding: 20px;

            border-radius: 15px;

        }

        h3 {

            font-size: 1.5rem;

        }

        h5 {

            font-size: 1.1rem;

        }

    }

    /* Animações */

    @keyframes fadeIn {

        from { opacity: 0; }

        to { opacity: 1; }

    }

    @keyframes slideInLeft {

        from { opacity: 0; transform: translateX(-20px); }

        to { opacity: 1; transform: translateX(0); }

    }

    @keyframes slideInDown {

        from { opacity: 0; transform: translateY(-20px); }

        to { opacity: 1; transform: translateY(0); }

    }

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="ficha_atendimento.php" class="btn-voltar-link">

        <i class="ri-arrow-left-line"></i> Voltar à Lista de Pacientes

    </a>

    <div class="card-custom">

        <h3><i class="ri-heart-pulse-fill"></i> Nova Ficha de Atendimento</h3>

        <?php if ($mensagem): ?>

            <div class="alert alert-success"><?= $mensagem ?></div>

        <?php endif; ?>

        <div class="paciente-info-box">

            <h5><i class="ri-user-3-line"></i> Dados do Paciente</h5>

            <div class="row">

                <div class="col-md-6">

                    <p><strong>Nome:</strong> <?= htmlspecialchars($paciente['nome']) ?></p>

                </div>

                <div class="col-md-6">

                    <p><strong>CPF:</strong> <?= htmlspecialchars($paciente['cpf']) ?></p>

                </div>

                <div class="col-md-6">

                    <p><strong>Data Nasc:</strong> <?= date("d/m/Y", strtotime($paciente['data_nascimento'])) ?> (<?= $idade ?> anos)</p>

                </div>

                <div class="col-md-6">

                    <p><strong>Telefone:</strong> <?= htmlspecialchars($paciente['telefone']) ?></p>

                </div>

            </div>

        </div>

        <form method="POST">

            <div class="form-group-custom">

                <label for="diagnostico"><i class="ri-microscope-line"></i> Diagnóstico (CID/Descrição)</label>

                <textarea name="diagnostico" id="diagnostico" class="form-control" rows="3" required placeholder="Ex: Influenza H3N2, Fratura Exposta, etc."></textarea>

            </div>

            <div class="form-group-custom">

                <label for="observacoes"><i class="ri-chat-3-line"></i> Observações / Procedimentos Realizados (opcional)</label>

                <textarea name="observacoes" id="observacoes" class="form-control" rows="4" placeholder="Descreva exames, tratamentos aplicados ou outras notas relevantes."></textarea>

            </div>

            <button type="submit" class="btn-vinho mt-3">

                <i class="ri-save-line"></i> Salvar Ficha de Atendimento

            </button>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

