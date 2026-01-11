<?php

session_start();

require_once '../../conexao.php'; 

// Verifica se o usuário está logado e se é médico

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

$nome = htmlspecialchars($_SESSION['nome']);

$cargo = htmlspecialchars($_SESSION['cargo']); 

// 🎯 BUSCA DO REGISTRO PROFISSIONAL (CRM) E ASSINATURA EXISTENTE

$sql_user_data = "SELECT registro_profissional, assinatura_hash FROM usuarios WHERE id = :id AND ativo = 1";

$stmt_user_data = $pdo->prepare($sql_user_data);

$stmt_user_data->bindParam(':id', $usuario_id);

$stmt_user_data->execute();

$user_data = $stmt_user_data->fetch(PDO::FETCH_ASSOC);

// Define as variáveis com os dados reais do BD

$crm = $user_data ? htmlspecialchars($user_data['registro_profissional']) : 'Não Informado';

$assinatura_hash_atual = $user_data ? $user_data['assinatura_hash'] : null;

// Exibe a assinatura de forma truncada ou a mensagem de status

$assinatura_display = $assinatura_hash_atual 

                      ? (substr($assinatura_hash_atual, 0, 20) . '...') 

                      : 'Não cadastrada.';

// Lógica de processamento do formulário de assinatura

$mensagem_sucesso = "";

$mensagem_erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    

    // ----------------------------------------------------

    // LÓGICA PRINCIPAL: CADASTRO/RENOVAÇÃO DA ASSINATURA

    // ----------------------------------------------------

    if (isset($_POST['cadastrar_assinatura']) || isset($_POST['renovar_certificado'])) {

        $senha_assinatura = $_POST['senha_assinatura'] ?? null;

        $confirmar_senha = $_POST['confirmar_senha'] ?? null;

        if (empty($senha_assinatura) || empty($confirmar_senha)) {

            $mensagem_erro = "Por favor, preencha ambos os campos de senha de assinatura.";

        } elseif ($senha_assinatura !== $confirmar_senha) {

            $mensagem_erro = "As senhas não coincidem. Tente novamente.";

        } else {

            try {

                // 1. Cria o hash SHA-256 da senha de assinatura (Conforme solicitado)

                $hash_assinatura = hash('sha256', $senha_assinatura); 

                // 2. Atualiza o campo assinatura_hash no banco

                $sql_update = "UPDATE usuarios SET assinatura_hash = :hash WHERE id = :id";

                $stmt_update = $pdo->prepare($sql_update);

                $stmt_update->bindParam(':hash', $hash_assinatura);

                $stmt_update->bindParam(':id', $usuario_id);

                $stmt_update->execute();

                $mensagem_sucesso = "Sua Assinatura Digital foi cadastrada/atualizada com sucesso! Guarde sua senha.";

                

                // Atualiza o display após o sucesso

                $assinatura_display = substr($hash_assinatura, 0, 20) . '...';

                

            } catch (PDOException $e) {

                $mensagem_erro = "Erro ao salvar a assinatura digital: " . $e->getMessage();

            }

        }

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Assinatura Digital - Médico | E-Amil</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

/* 🍷 Cores Vinho */

:root {

  --cor-principal: #720026; /* Vinho Escuro */

  --cor-hover: #A52A2A; /* Vinho Claro (Hover/Destaque) */

  --bg-claro: #f4f7ff;

}

body {

    background: var(--bg-claro);

    font-family: 'Poppins', sans-serif;

}

.container-assinatura {

    max-width: 800px;

    margin: 50px auto;

}

.form-card {

    background: white;

    padding: 30px;

    border-radius: 15px;

    box-shadow: 0 4px 20px rgba(0,0,0,0.1);

    margin-bottom: 25px;

}

.form-card h4 {

    /* COR VINHO NO TÍTULO */

    color: var(--cor-principal); 

    border-bottom: 2px solid #eee;

    padding-bottom: 10px;

    margin-bottom: 20px;

    font-family: 'Montserrat', sans-serif;

    font-weight: 700;

}

.btn-principal {

    /* COR VINHO NO BOTÃO */

    background-color: var(--cor-principal);

    color: white;

    border: none;

    padding: 10px 20px;

    border-radius: 8px;

    transition: background-color 0.3s;

}

.btn-principal:hover {

    /* COR VINHO CLARO NO HOVER */

    background-color: var(--cor-hover);

    color: white;

}

code {

    background: #e9ecef;

    color: #495057;

    padding: 2px 5px;

    border-radius: 5px;

    font-size: 0.9rem;

}

</style>

</head>

<body>

<div class="container-assinatura">

    

    <div class="text-center mb-4">

        <h2><i class="fa-solid fa-signature"></i> Gestão de Assinatura Digital</h2>

        <p class="text-muted">Área de cadastro e gerenciamento da sua chave de segurança.</p>

    </div>

    <?php if ($mensagem_sucesso): ?>

        <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i><?= $mensagem_sucesso ?></div>

    <?php endif; ?>

    <?php if ($mensagem_erro): ?>

        <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark me-2"></i><?= $mensagem_erro ?></div>

    <?php endif; ?>

    <div class="form-card">

        <h4><i class="fa-solid fa-lock me-2"></i> Status da Chave Atual</h4>

        <div class="row">

            <div class="col-md-6 mb-3">

                <p><strong>Médico(a):</strong> <?= $nome ?></p>

                <p><strong>CRM:</strong> <?= $crm ?></p>

            </div>

            <div class="col-md-6 mb-3">

                <p><strong>Status:</strong> 

                    <?php if ($assinatura_hash_atual): ?>

                        <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Ativa</span>

                    <?php else: ?>

                        <span class="badge bg-warning text-dark"><i class="fa-solid fa-exclamation-triangle me-1"></i> Pendente</span>

                    <?php endif; ?>

                </p>

                <p><strong>Assinatura Hash:</strong> <code class="d-inline-block text-break"><?= $assinatura_display ?></code></p>

            </div>

        </div>

    </div>

  

    <div class="form-card">

        <h4><i class="fa-solid fa-key me-2"></i> Cadastrar/Renovar Assinatura</h4>

        <p class="text-muted">A senha de assinatura digital é usada para validar documentos como atestados e receitas. Ela é diferente da sua senha de login.</p>

        

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">Nova Senha de Assinatura</label>

                    <input type="password" name="senha_assinatura" class="form-control" required>

                    <small class="text-muted">Mínimo 6 caracteres.</small>

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">Confirmar Senha</label>

                    <input type="password" name="confirmar_senha" class="form-control" required>

                </div>

            </div>

            

            <button type="submit" name="cadastrar_assinatura" class="btn-principal w-100 mt-3">

                <i class="fa-solid fa-upload me-1"></i> <?= $assinatura_hash_atual ? 'Renovar Chave de Assinatura' : 'Cadastrar Assinatura' ?>

            </button>

        </form>

    </div>

    

    <div class="form-card">

        <h4>Ajuda e Suporte</h4>

        <div class="row">

            <div class="col-md-6">

                <p><i class="fa-solid fa-headset me-2 text-muted"></i> Em caso de perda da senha, entre em contato com o suporte técnico.</p>

            </div>

            <div class="col-md-6 text-md-end">

                <a href="../painel_medico.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Painel</a>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

