<?php

session_start();

require_once '../../conexao.php';

// Verifica se o usuário está logado e é médico

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header('Location: ../../index.php');

    exit;

}

$profissional_id = $_SESSION['usuario_id'];

$msg = '';

// Busca lista de pacientes

$stmt = $pdo->query("SELECT id, nome FROM pacientes ORDER BY nome ASC");

$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Quando o formulário é enviado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $paciente_id = $_POST['paciente_id'] ?? null;

    $diagnostico = $_POST['diagnostico'] ?? null;

    $dias_afastamento = $_POST['dias_afastamento'] ?? null;

    $observacoes = $_POST['observacoes'] ?? null;

    if ($paciente_id && $diagnostico && $dias_afastamento) {

        try {

            // Cria o ID do atestado

            $atestado_id = bin2hex(random_bytes(16));

            // Insere o atestado

            $sql = "INSERT INTO atestados (id, paciente_id, profissional_id, diagnostico, dias_afastamento, observacoes, criado_em)

                    VALUES (:id, :paciente_id, :profissional_id, :diagnostico, :dias_afastamento, :observacoes, NOW())";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([

                ':id' => $atestado_id,

                ':paciente_id' => $paciente_id,

                ':profissional_id' => $profissional_id,

                ':diagnostico' => $diagnostico,

                ':dias_afastamento' => $dias_afastamento,

                ':observacoes' => $observacoes

            ]);

            // Gera assinatura digital fictícia

            $hash = sha1($profissional_id . $atestado_id . time());

            $sqlAssinatura = "INSERT INTO assinaturas_digitais (id, usuario_id, documento_tipo, documento_id, hash_assinatura)

                              VALUES (UUID(), :usuario_id, 'atestado', :documento_id, :hash)";

            $stmtAss = $pdo->prepare($sqlAssinatura);

            $stmtAss->execute([

                ':usuario_id' => $profissional_id,

                ':documento_id' => $atestado_id,

                ':hash' => $hash

            ]);

            $msg = '<div class="success"><i class="ri-check-line"></i> Atestado emitido e assinado digitalmente!</div>';

        } catch (Exception $e) {

            $msg = '<div class="error"><i class="ri-close-line"></i> Erro ao emitir o atestado: ' . $e->getMessage() . '</div>';

        }

    } else {

        $msg = '<div class="error"><i class="ri-alert-line"></i> Preencha todos os campos obrigatórios.</div>';

    }

}

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Emitir Atestado</title>

<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Montserrat:wght@600;700&display=swap" rel="stylesheet">

<style>

    /* Variáveis CSS para o tema Vinho */

    :root {

        --cor-principal: #800020; /* Vinho (Bordô) */

        --cor-secundaria: #B03A5B; /* Rosa escuro */

        --cor-fundo: #f8f0f3; /* Fundo mais claro */

        --cor-texto: #333;

        --cor-sombra: rgba(128, 0, 32, 0.2);

    }

    body {

        font-family: 'Poppins', sans-serif;

        background-color: var(--cor-fundo);

        margin: 0;

        padding: 20px;

        display: flex;

        justify-content: center;

        align-items: flex-start;

        min-height: 100vh;

    }

    .container {

        width: 100%;

        max-width: 600px;

        background: #fff;

        border-radius: 20px;

        padding: 40px;

        box-shadow: 0 10px 30px var(--cor-sombra);

        animation: fadeIn 0.6s ease-out;

        transition: transform 0.3s ease;

    }

    .container:hover {

        transform: translateY(-3px);

    }

    h1 {

        font-family: 'Montserrat', sans-serif;

        text-align: center;

        color: var(--cor-principal);

        margin-bottom: 20px; /* Reduzido para dar espaço ao botão de voltar */

        font-weight: 700;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 10px;

    }

    h1 i {

        font-size: 1.5em;

    }

    /* Estilo para o novo botão de voltar */

    .back-button {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        text-decoration: none;

        padding: 10px 15px;

        background-color: #f1f1f1; /* Cor de fundo clara */

        color: var(--cor-principal);

        font-weight: 600;

        border: 2px solid var(--cor-principal);

        border-radius: 10px;

        transition: background-color 0.3s, transform 0.2s, color 0.3s;

        margin-bottom: 25px;

        width: fit-content;

        margin-left: auto;

        margin-right: auto;

        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);

    }

    .back-button:hover {

        background-color: var(--cor-principal);

        color: #fff;

        transform: translateY(-2px);

        box-shadow: 0 5px 10px rgba(128, 0, 32, 0.3);

    }

    

    .back-button i {

        font-size: 1.1em;

    }

    /* Fim do estilo do botão de voltar */

    .form-group {

        margin-bottom: 20px;

        position: relative;

    }

    label {

        font-weight: 600;

        color: var(--cor-texto);

        display: block;

        margin-bottom: 5px;

        font-size: 0.95em;

    }

    .input-icon {

        position: relative;

    }

    .input-icon i {

        position: absolute;

        left: 15px;

        top: 50%;

        transform: translateY(-50%);

        color: var(--cor-secundaria);

        pointer-events: none;

        transition: color 0.3s;

    }

    select, input[type="number"], textarea {

        padding: 12px 12px 12px 45px; /* Aumenta o padding para o ícone */

        border-radius: 10px;

        border: 2px solid #ddd;

        font-size: 15px;

        width: 100%;

        box-sizing: border-box;

        transition: border-color 0.3s, box-shadow 0.3s;

        font-family: 'Poppins', sans-serif;

    }

    

    select:focus, input[type="number"]:focus, textarea:focus {

        border-color: var(--cor-principal);

        box-shadow: 0 0 0 3px rgba(128, 0, 32, 0.1);

        outline: none;

    }

    select {

        -webkit-appearance: none;

        -moz-appearance: none;

        appearance: none;

        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="292.4" height="292.4"><path fill="%23800020" d="M287 69.4a17.6 17.6 0 0 0-13-5.4H18.4c-5.7 0-11.3 2.3-15.5 6.4-9.3 9.7-9.3 25.4 0 35.1l128 131c4.5 4.7 10.9 7.4 17.4 7.4s12.9-2.7 17.4-7.4l128-131c9.2-9.6 9.2-25.3 0-35z"/></svg>');

        background-repeat: no-repeat;

        background-position: right 15px center;

        background-size: 10px;

    }

    

    /* Corrige o padding para inputs sem ícone (Dias de Afastamento) */

    .form-group:nth-child(4) input[type="number"] {

         padding: 12px 15px;

    }

    button {

        padding: 15px 20px;

        background-color: var(--cor-principal);

        color: #fff;

        font-weight: 600;

        border: none;

        cursor: pointer;

        border-radius: 10px;

        font-size: 16px;

        transition: background-color 0.3s, transform 0.2s, box-shadow 0.3s;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 10px;

        margin-top: 15px;

    }

    button:hover {

        background-color: var(--cor-secundaria);

        transform: translateY(-2px);

        box-shadow: 0 5px 15px rgba(128, 0, 32, 0.3);

    }

    

    button:active {

        transform: translateY(0);

    }

    .success, .error {

        padding: 15px;

        border-radius: 10px;

        margin-top: 20px;

        text-align: center;

        font-weight: 600;

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 10px;

        font-size: 1em;

        animation: slideIn 0.5s ease;

    }

    .success { 

        background: #e8f5e9; 

        color: #388e3c; 

        border: 1px solid #a5d6a7;

    }

    .error { 

        background: #ffebee; 

        color: #c62828; 

        border: 1px solid #ef9a9a;

    }

    

    /* Animações */

    @keyframes fadeIn { 

        from { opacity: 0; transform: translateY(20px); } 

        to { opacity: 1; transform: translateY(0); } 

    }

    

    @keyframes slideIn {

        from { opacity: 0; transform: translateX(-10px); }

        to { opacity: 1; transform: translateX(0); }

    }

    

    /* Responsividade */

    @media (max-width: 768px) {

        .container {

            margin: 20px;

            padding: 30px 20px;

            border-radius: 15px;

        }

        

        h1 {

            font-size: 1.5em;

        }

        

        button {

            padding: 12px;

        }

    }

    

    @media (max-width: 480px) {

         body {

            padding: 10px;

        }

        .container {

            margin: 10px;

        }

    }

</style>

</head>

<body>

<div class="container">

    <h1><i class="ri-heart-pulse-fill"></i> Emitir Atestado Médico</h1>

    

    <a href="../painel_medico.php" class="back-button">

        <i class="ri-dashboard-2-line"></i> Voltar ao Dashboard

    </a>

    <?= $msg ?>

    <form method="POST">

        

        <div class="form-group">

            <label for="paciente_id">Paciente:</label>

            <div class="input-icon">

                 <i class="ri-user-2-fill"></i>

                 <select name="paciente_id" id="paciente_id" required>

                    <option value="">Selecione um paciente</option>

                    <?php foreach ($pacientes as $p): ?>

                        <option value="<?= htmlspecialchars($p['id']) ?>"><?= htmlspecialchars($p['nome']) ?></option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

        <div class="form-group">

            <label for="diagnostico">Diagnóstico (CID/Descrição):</label>

             <div class="input-icon">

                <i class="ri-microscope-line"></i>

                <textarea name="diagnostico" id="diagnostico" rows="3" required></textarea>

            </div>

        </div>

        <div class="form-group">

            <label for="dias_afastamento">Dias de afastamento:</label>

            <div class="input-icon">

                 <i class="ri-calendar-event-line"></i>

                 <input type="number" name="dias_afastamento" id="dias_afastamento" min="1" required>

            </div>

        </div>

        <div class="form-group">

            <label for="observacoes">Observações (Opcional):</label>

            <div class="input-icon">

                <i class="ri-chat-1-line"></i>

                <textarea name="observacoes" id="observacoes" rows="2"></textarea>

            </div>

        </div>

        <button type="submit"><i class="ri-file-cloud-line"></i> Gerar e Assinar Atestado</button>

    </form>

</div>

</body>

</html>

