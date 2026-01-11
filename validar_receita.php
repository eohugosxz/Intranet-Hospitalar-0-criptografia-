<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'enfermeiro') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

// Atualizar status (validação)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receita_id'])) {

    $receita_id = $_POST['receita_id'];

    $update = $pdo->prepare("UPDATE receituarios 

                             SET status = 'validado', enfermeiro_validador_id = ? 

                             WHERE id = ?");

    if ($update->execute([$usuario_id, $receita_id])) {

        $mensagem = "Receita validada com sucesso!";

    } else {

        $mensagem = "Erro ao validar receita.";

    }

}

// Buscar receitas pendentes

$stmt = $pdo->query("

    SELECT r.id, r.status, r.criado_em, u.nome AS medico_nome

    FROM receituarios r

    JOIN usuarios u ON r.medico_id = u.id

    WHERE r.status = 'pendente'

    ORDER BY r.criado_em DESC

");

$receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Validar Receituário</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f4fdf5;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

}

h3 {

    font-family: 'Montserrat', sans-serif;

    color: #198754;

}

.btn-verde {

    background: #198754;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-verde:hover { background: #157347; }

.table th {

    color: #198754;

}

.alerta {

    background: #d1e7dd;

    color: #0f5132;

    border: 1px solid #badbcc;

    padding: 10px 15px;

    border-radius: 8px;

    margin-bottom: 15px;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_enfermeiro.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-file-medical"></i> Validar Receituários</h3>

        <p class="text-muted mb-4">Confira as receitas emitidas pelos médicos e valide antes de enviar à farmácia.</p>

        <?php if (!empty($mensagem)): ?>

            <div class="alerta"><?= htmlspecialchars($mensagem) ?></div>

        <?php endif; ?>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Médico</th>

                        <th>Data de Emissão</th>

                        <th>Status</th>

                        <th>Ação</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($receitas) > 0): ?>

                        <?php foreach ($receitas as $r): ?>

                            <tr>

                                <td><?= htmlspecialchars($r['id']) ?></td>

                                <td><?= htmlspecialchars($r['medico_nome']) ?></td>

                                <td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td>

                                <td>

                                    <?php if ($r['status'] === 'pendente'): ?>

                                        <span class="badge text-bg-warning">Pendente</span>

                                    <?php else: ?>

                                        <span class="badge text-bg-success"><?= htmlspecialchars($r['status']) ?></span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <form method="POST" style="display:inline;">

                                        <input type="hidden" name="receita_id" value="<?= $r['id'] ?>">

                                        <button type="submit" class="btn btn-verde btn-sm">

                                            <i class="fa-solid fa-check"></i> Validar

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-muted">Nenhum receituário pendente encontrado.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>