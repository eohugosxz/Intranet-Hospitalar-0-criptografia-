<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'farmaceutico') {

    header("Location: ../../index.php");

    exit();

}

$farmaceutico_id = $_SESSION['usuario_id'];

$mensagem = $erro = "";

// Buscar receitas aprovadas

$sql = "SELECT r.id, r.criado_em, u.nome AS medico_nome

        FROM receituarios r

        JOIN usuarios u ON r.medico_id = u.id

        WHERE r.status = 'Aprovada'

        ORDER BY r.criado_em DESC";

$receitas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

// Dispensar medicamento

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $receita_id = $_POST['receita_id'];

    try {

        $pdo->beginTransaction();

        // Buscar os itens da receita

        $stmt_itens = $pdo->prepare("

            SELECT ir.medicamento_id, ir.dosagem, ir.frequencia, ir.duracao, m.nome, m.quantidade

            FROM itens_receituario ir

            JOIN medicamentos m ON ir.medicamento_id = m.id

            WHERE ir.receituario_id = ?

        ");

        $stmt_itens->execute([$receita_id]);

        $itens = $stmt_itens->fetchAll(PDO::FETCH_ASSOC);

        if (count($itens) === 0) {

            throw new Exception("Nenhum item encontrado na receita.");

        }

        // Atualiza estoque e registra movimentação

        foreach ($itens as $item) {

            if ($item['quantidade'] <= 0) {

                throw new Exception("Medicamento {$item['nome']} está em falta no estoque!");

            }

            // Atualiza estoque

            $stmt_update = $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade - 1 WHERE id = ?");

            $stmt_update->execute([$item['medicamento_id']]);

            // Registrar movimentação

            $stmt_mov = $pdo->prepare("

                INSERT INTO movimentacoes_estoque (medicamento_id, tipo, quantidade, realizado_por, observacao, criado_em)

                VALUES (?, 'Saída', 1, ?, 'Dispensação via receita #$receita_id', NOW())

            ");

            $stmt_mov->execute([$item['medicamento_id'], $farmaceutico_id]);

        }

        // Atualizar status da receita

        $stmt_status = $pdo->prepare("UPDATE receituarios SET status = 'Dispensada' WHERE id = ?");

        $stmt_status->execute([$receita_id]);

        $pdo->commit();

        $mensagem = "💊 Receita #$receita_id dispensada com sucesso!";

    } catch (Exception $e) {

        $pdo->rollBack();

        $erro = "Erro ao dispensar receita: " . $e->getMessage();

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Dispensar Medicamentos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f8f9fa;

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

    color: #0dcaf0;

}

.btn-azul {

    background: #0dcaf0;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-azul:hover { background: #0bb8dd; }

.table th { color: #0dcaf0; }

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_farmaceutico.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-prescription-bottle-medical"></i> Dispensar Medicamentos</h3>

        <p class="text-muted mb-4">Selecione uma receita aprovada para realizar a dispensação.</p>

        <?php if ($mensagem): ?>

            <div class="alert alert-success"><?= htmlspecialchars($mensagem) ?></div>

        <?php elseif ($erro): ?>

            <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>

        <?php endif; ?>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Médico Solicitante</th>

                        <th>Data</th>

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

                                <td><span class="badge bg-info"><?= htmlspecialchars($r['status']) ?></span></td>

                                <td>

                                    <form method="POST" class="d-inline">

                                        <input type="hidden" name="receita_id" value="<?= $r['id'] ?>">

                                        <button type="submit" class="btn btn-azul btn-sm">

                                            <i class="fa-solid fa-pills"></i> Dispensar

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-muted">Nenhuma receita aprovada encontrada.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>