<?php

session_start();

require_once '../../conexao.php';

// Proteção de acesso

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'biomedico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Atualizar status do exame

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sadt_id'])) {

    $sadt_id = $_POST['sadt_id'];

    $acao = $_POST['acao'];

    $novo_status = ($acao === 'aprovar') ? 'autorizado' : 'reprovado';

    $stmt = $pdo->prepare("

        UPDATE sadt 

        SET biomedico_responsavel_id = ?, status = ?, atualizado_em = NOW()

        WHERE id = ?

    ");

    $stmt->execute([$usuario_id, $novo_status, $sadt_id]);

    echo "<script>alert('Exame " . ($acao === 'aprovar' ? "autorizado" : "reprovado") . " com sucesso!'); window.location.href='autorizar_exames.php';</script>";

    exit();

}

// Buscar exames pendentes

$stmt = $pdo->query("

    SELECT sadt.id, sadt.tipo_exame, sadt.status, sadt.criado_em,

           p.nome AS paciente_nome, m.nome AS medico_nome

    FROM sadt

    JOIN usuarios p ON sadt.paciente_id = p.id

    JOIN usuarios m ON sadt.medico_solicitante_id = m.id

    WHERE sadt.status = 'pendente'

    ORDER BY sadt.criado_em DESC

");

$exames = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Autorizar Exames</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

body {

    background-color: #f8f4f8;

    font-family: 'Poppins', sans-serif;

}

.container {

    max-width: 1000px;

    margin-top: 50px;

}

.card {

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    margin-bottom: 20px;

    border-left: 8px solid #800040;

}

h3 {

    color: #800040;

    font-weight: 600;

}

.btn-aprovar {

    background-color: #800040;

    color: white;

}

.btn-aprovar:hover {

    background-color: #a00050;

}

.btn-reprovar {

    background-color: #6c757d;

    color: white;

}

.btn-reprovar:hover {

    background-color: #5a6268;

}

.btn-voltar {

    color: #800040;

    text-decoration: none;

    font-weight: 600;

}

.btn-voltar:hover {

    text-decoration: underline;

}

</style>

</head>

<body>

<div class="container">

    <div class="mb-3">

        <a href="../painel_biomedico.php" class="btn-voltar">

            <i class="fa-solid fa-arrow-left"></i> Voltar ao painel

        </a>

    </div>

    <h3><i class="fa-solid fa-flask-vial"></i> Autorizar Exames</h3>

    <p class="text-muted">Analise e aprove ou rejeite exames solicitados pelos médicos.</p>

    <?php if (count($exames) > 0): ?>

        <?php foreach ($exames as $exame): ?>

            <div class="card p-3">

                <h5><i class="fa-solid fa-vial-circle-check"></i> <?= htmlspecialchars($exame['tipo_exame']) ?></h5>

                <p><strong>Paciente:</strong> <?= htmlspecialchars($exame['paciente_nome']) ?></p>

                <p><strong>Médico Solicitante:</strong> <?= htmlspecialchars($exame['medico_nome']) ?></p>

                <p><strong>Data da Solicitação:</strong> <?= date('d/m/Y H:i', strtotime($exame['criado_em'])) ?></p>

                <form method="POST" class="mt-3 d-flex gap-2">

                    <input type="hidden" name="sadt_id" value="<?= $exame['id'] ?>">

                    <button type="submit" name="acao" value="aprovar" class="btn btn-aprovar">

                        <i class="fa-solid fa-check"></i> Aprovar

                    </button>

                    <button type="submit" name="acao" value="reprovar" class="btn btn-reprovar">

                        <i class="fa-solid fa-xmark"></i> Reprovar

                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="alert alert-secondary text-center">

            Nenhum exame pendente no momento.

        </div>

    <?php endif; ?>

</div>

</body>

</html>