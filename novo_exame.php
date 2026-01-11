<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../login.php");

    exit();

}

$medico_id = $_SESSION['usuario_id'];

$mensagem = '';

// 1. Busca dados do médico para preenchimento automático

$stmtMedico = $pdo->prepare("SELECT nome, registro_profissional, assinatura_hash FROM usuarios WHERE id = ?");

$stmtMedico->execute([$medico_id]);

$medico = $stmtMedico->fetch(PDO::FETCH_ASSOC);

if (!$medico) {

    die("Dados do médico não encontrados. Por favor, verifique seu cadastro.");

}

// 2. Verifica se o ID do paciente foi passado

if (!isset($_GET['paciente_id']) || empty($_GET['paciente_id'])) {

    header("Location: solicitar_exames.php"); 

    exit();

}

$paciente_id = $_GET['paciente_id'];

// 3. Busca dados do paciente

$stmtPaciente = $pdo->prepare("SELECT id, nome, cpf FROM pacientes WHERE id = ?");

$stmtPaciente->execute([$paciente_id]);

$paciente = $stmtPaciente->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {

    die("Paciente não encontrado.");

}

// 4. Lógica de submissão do formulário (Salvar no DB)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tipo_exame = $_POST['tipo_exame'] ?? '';

    $suspeita_clinica = $_POST['suspeita_clinica'] ?? '';

    // O valor do checkbox é 'sim' se marcado, 'nao' caso contrário

    $prioridade = isset($_POST['prioridade']) ? 'sim' : 'nao'; 

    if (!empty($tipo_exame) && !empty($suspeita_clinica)) {

        try {

            // Alterado de 'solicitado' para 'pendente' conforme sua necessidade.

            $sql = "INSERT INTO sadt (paciente_id, medico_solicitante_id, tipo_exame, suspeita_clinica, prioridade, status, criado_em)

                    VALUES (:paciente_id, :medico_id, :tipo_exame, :suspeita_clinica, :prioridade, 'pendente', NOW())";

            

            $stmt = $pdo->prepare($sql);

            $stmt->execute([

                ':paciente_id' => $paciente_id,

                ':medico_id' => $medico_id,

                ':tipo_exame' => $tipo_exame,

                ':suspeita_clinica' => $suspeita_clinica,

                ':prioridade' => $prioridade

            ]);

            

            // SUCESSO: Redireciona para a página de visualização dos exames

            // Se você não tiver a página ver_exames.php, altere para 'solicitar_exames.php'

            header("Location: ver_exames.php?paciente_id=" . urlencode($paciente_id));

            exit();

            

        } catch (PDOException $e) {

            // ERRO DE DEBUG: Mostra o erro real do DB para o usuário corrigir o problema.

            $mensagem = '<div class="alert alert-danger mt-3"><i class="fa-solid fa-xmark-circle"></i> Erro ao registrar a solicitação. Detalhe do DB: ' . htmlspecialchars($e->getMessage()) . '</div>';

        }

    } else {

        $mensagem = '<div class="alert alert-warning mt-3"><i class="fa-solid fa-exclamation-triangle"></i> Preencha todos os campos obrigatórios.</div>';

    }

}

// Assinatura digital (exibir apenas os primeiros 20 caracteres)

$assinatura_display = !empty($medico['assinatura_hash']) ? substr($medico['assinatura_hash'], 0, 20) . '...' : 'Não cadastrada';

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Solicitar Exame SADT</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

/* 🎨 Cores Vinho */

:root {

    --cor-vinho: #720026; /* Vinho Escuro */

    --cor-vinho-claro: #A52A2A; /* Vinho Claro (secundário) */

    --cor-hover: #5a001e; /* Vinho mais escuro para hover */

    --cor-fundo-claro: #f8f0f0; /* Fundo suave com tom vinho */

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

label {

    font-weight: 600;

    color: #34495e;

    margin-bottom: 5px;

}

.form-section {

    padding: 20px;

    border: 1px solid #e0e0e0;

    border-left: 5px solid var(--cor-vinho-claro); 

    border-radius: 10px;

    margin-bottom: 25px;

    background-color: #fcfcfc;

}

.form-section h5 {

    color: var(--cor-vinho); 

    border-bottom: 2px solid #e0e0e0;

    padding-bottom: 10px;

    margin-bottom: 15px;

    font-family: 'Montserrat', sans-serif;

}

.info-box {

    background-color: var(--cor-fundo-claro); 

    border: 1px solid var(--cor-vinho-claro);

    padding: 15px;

    border-radius: 8px;

}

.info-box p {

    margin-bottom: 5px;

    font-size: 0.95rem;

}

.form-check-label {

    font-weight: 400;

    color: #2c3e50;

}

.btn-voltar {

    color: var(--cor-vinho);

    font-weight: 600;

}

.btn-voltar:hover {

    color: var(--cor-vinho-claro);

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="solicitar_exames.php" class="text-decoration-none mb-3 d-inline-block btn-voltar">

        <i class="fa-solid fa-arrow-left"></i> Voltar à Lista de Pacientes

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-vial-circle-check"></i> Solicitação de Exame SADT</h3>

        <?= $mensagem ?>

        <div class="info-box mb-4">

            <h5><i class="fa-solid fa-user-injured"></i> Paciente Selecionado</h5>

            <p><strong>Nome:</strong> <?= htmlspecialchars($paciente['nome']) ?></p>

            <p><strong>CPF:</strong> <?= htmlspecialchars($paciente['cpf']) ?></p>

        </div>

        <form method="POST">

            <div class="form-section">

                <h5><i class="fa-solid fa-flask"></i> Detalhes da Solicitação</h5>

                

                <div class="mb-3">

                    <label for="tipo_exame" class="form-label">Qual é o exame?</label>

                    <input type="text" class="form-control" id="tipo_exame" name="tipo_exame" placeholder="Ex: Hemograma Completo, Ultrassom, Ressonância Magnética..." required>

                </div>

                <div class="mb-3">

                    <label for="suspeita_clinica" class="form-label">Qual a Suspeita Clínica?</label>

                    <textarea class="form-control" id="suspeita_clinica" name="suspeita_clinica" rows="3" required></textarea>

                </div>

                <div class="mb-3">

                    <div class="form-check">

                        <input class="form-check-input" type="checkbox" value="sim" id="prioridade" name="prioridade">

                        <label class="form-check-label" for="prioridade">

                            Prioridade? (Marque para indicar urgência)

                        </label>

                    </div>

                </div>

            </div>

            <div class="form-section">

                <h5><i class="fa-solid fa-user-doctor"></i> Dados do Solicitante</h5>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Nome do Médico:</label>

                        <input type="text" class="form-control" value="<?= htmlspecialchars($medico['nome']) ?>" disabled>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>CRM:</label>

                        <input type="text" class="form-control" value="<?= htmlspecialchars($medico['registro_profissional']) ?>" disabled>

                    </div>

                    <div class="col-12 mb-3">

                        <label>Assinatura Eletrônica:</label>

                        <code class="d-block p-2 bg-light rounded text-break">

                            <?= htmlspecialchars($assinatura_display) ?>

                        </code>

                        <small class="text-muted">Este código é a representação da sua assinatura digital.</small>

                    </div>

                </div>

            </div>

            

            <button type="submit" class="btn btn-vinho w-100 mt-3">

                <i class="fa-solid fa-paper-plane"></i> Enviar Solicitação de Exame

            </button>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

