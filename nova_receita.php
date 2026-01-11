<?php

session_start();

require_once '../../conexao.php';

// Proteção — apenas médicos

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'medico') {

    header("Location: ../../index.php");

    exit();

}

$medico_id = $_SESSION['usuario_id'];

// Buscar pacientes

$stmtPacientes = $pdo->query("SELECT id, nome FROM pacientes ORDER BY nome ASC");

$pacientes = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);

// Buscar medicamentos

$stmtMedicamentos = $pdo->query("SELECT id, nome, quantidade FROM medicamentos ORDER BY nome ASC");

$medicamentos = $stmtMedicamentos->fetchAll(PDO::FETCH_ASSOC);

// Quando o médico envia a receita

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $paciente_id = $_POST['paciente_id'];

        $observacoes = $_POST['observacoes'] ?? '';

        $medicamento_id = $_POST['medicamento_id'];

        $dosagem = $_POST['dosagem'];

        $frequencia = $_POST['frequencia'];

        $duracao = $_POST['duracao'];

        // Gera ID único (UUID estilo CHAR(36))

        $receituario_id = bin2hex(random_bytes(16));

        // Inicia transação

        $pdo->beginTransaction();

        // Inserir a receita principal

        $stmt = $pdo->prepare("

            INSERT INTO receituarios (id, medico_id, enfermeiro_validador_id, farmaceutico_aprovador_id, status, observacoes, criado_em)

            VALUES (?, ?, NULL, NULL, 'pendente', ?, NOW())

        ");

        $stmt->execute([$receituario_id, $medico_id, $observacoes]);

        // Inserir o medicamento vinculado

        $stmtItem = $pdo->prepare("

            INSERT INTO itens_receituario (id, receituario_id, medicamento_id, dosagem, frequencia, duracao)

            VALUES (?, ?, ?, ?, ?, ?)

        ");

        $stmtItem->execute([

            bin2hex(random_bytes(16)), // id do item

            $receituario_id,

            $medicamento_id,

            $dosagem,

            $frequencia,

            $duracao

        ]);

        $pdo->commit();

        echo "<script>alert('Receita enviada com sucesso para validação do enfermeiro.');window.location.href='receitas.php';</script>";

        exit();

    } catch (Exception $e) {

        $pdo->rollBack();

        // Alterado para um estilo mais Bootstrap de alerta

        echo "<div class='alert alert-danger mt-3'>Erro ao emitir a receita: " . htmlspecialchars($e->getMessage()) . "</div>";

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Nova Receita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

/* 🎨 Cores Vinho */

:root {

    --cor-vinho: #720026; /* Vinho Escuro */

    --cor-vinho-claro: #A52A2A; /* Vinho Claro (secundário) */

    --cor-hover: #5a001e; /* Vinho mais escuro para hover */

}

body {

    background: #f5f6fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: #fff;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

    max-width: 700px;

    margin: 40px auto;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: var(--cor-vinho); /* COR VINHO */

}

.btn-vinho { /* RENOMEADO DE .btn-azul */

    background: var(--cor-vinho); /* COR VINHO */

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

    

    border: none;

}

.btn-vinho:hover { 

    background: var(--cor-hover); /* COR HOVER VINHO */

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

<div class="container mt-4">

    <a href="receitas.php" class="text-decoration-none mb-3 d-inline-block btn-voltar"> <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-prescription"></i> Emitir Nova Receita</h3>

        <p class="text-muted mb-4">Preencha as informações abaixo para enviar a receita.</p>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">Paciente</label>

                <select name="paciente_id" class="form-select" required>

                    <option value="">Selecione um paciente</option>

                    <?php foreach ($pacientes as $p): ?>

                        <option value="<?= htmlspecialchars($p['id']) ?>"><?= htmlspecialchars($p['nome']) ?></option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Medicamento</label>

                <select name="medicamento_id" class="form-select" required>

                    <option value="">Selecione um medicamento</option>

                    <?php foreach ($medicamentos as $m): ?>

                        <option value="<?= htmlspecialchars($m['id']) ?>">

                            <?= htmlspecialchars($m['nome']) ?> (<?= htmlspecialchars($m['quantidade']) ?> unid.)

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label class="form-label">Dosagem</label>

                    <input type="text" name="dosagem" class="form-control" placeholder="Ex: 500mg" required>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Frequência</label>

                    <input type="text" name="frequencia" class="form-control" placeholder="Ex: 2x ao dia" required>

                </div>

                <div class="col-md-4 mb-3">

                    <label class="form-label">Duração</label>

                    <input type="text" name="duracao" class="form-control" placeholder="Ex: 7 dias" required>

                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Observações</label>

                <textarea name="observacoes" class="form-control" rows="3" placeholder="Observações adicionais (opcional)"></textarea>

            </div>

            <button type="submit" class="btn btn-vinho w-100 mt-3"> <i class="fa-solid fa-paper-plane"></i> Enviar para Enfermagem

            </button>

        </form>

    </div>

</div>

</body>

</html>

