<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'farmaceutico') {

    header("Location: ../../index.php");

    exit();

}

$usuario_id = $_SESSION['usuario_id'];

$mensagem = "";

// Atualizar status (aprovação ou reprovação)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receita_id'], $_POST['acao'])) {

    $receita_id = $_POST['receita_id'];

    $acao = $_POST['acao'];

    $novo_status = ($acao === 'aprovar') ? 'aprovada' : 'reprovada';

    $update = $pdo->prepare("UPDATE receituarios 

                             SET status = ?, farmaceutico_aprovador_id = ? 

                             WHERE id = ?");

    if ($update->execute([$novo_status, $usuario_id, $receita_id])) {

        $mensagem = "Receita " . ($acao === 'aprovar' ? "aprovada" : "reprovada") . " com sucesso!";

    } else {

        $mensagem = "Erro ao atualizar status.";

    }

}

// Buscar receitas validadas pelo enfermeiro

$stmt = $pdo->query("

    SELECT r.id, r.status, r.criado_em, u.nome AS medico_nome

    FROM receituarios r

    JOIN usuarios u ON r.medico_id = u.id

    WHERE r.status = 'validado'

    ORDER BY r.criado_em DESC

");

$receitas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Aprovar Receituário</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f7f4fd;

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

    color: #6f42c1;

}

.btn-roxo {

    background: #6f42c1;

    color: white;

    font-weight: 600;

    border-radius: 8px;

    transition: 0.3s;

}

.btn-roxo:hover { background: #59359c; }

.btn-vermelho {

    background: #dc3545;

    color: white;

    border-radius: 8px;

}

.table th {

    color: #6f42c1;

}

.alerta {

    background: #e2d9f3;

    color: #3e2372;

    border: 1px solid #d0bdf4;

    padding: 10px 15px;

    border-radius: 8px;

    margin-bottom: 15px;

}

</style>

</head>

<body>

<div class="container mt-5 mb-5">

    <a href="../painel_farmaceutico.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-prescription-bottle-medical"></i> Aprovar Receituários</h3>

        <p class="text-muted mb-4">Veja as receitas validadas pelo enfermeiro e aprove ou reprove para dispensação.</p>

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

                        <th>Ações</th>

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

                                    <span class="badge text-bg-secondary"><?= htmlspecialchars($r['status']) ?></span>

                                </td>

                                <td>

                                    <form method="POST" style="display:inline;">

                                        <input type="hidden" name="receita_id" value="<?= $r['id'] ?>">

                                        <input type="hidden" name="acao" value="aprovar">

                                        <button type="submit" class="btn btn-roxo btn-sm">

                                            <i class="fa-solid fa-check"></i> Aprovar

                                        </button>

                                    </form>

                                    <form method="POST" style="display:inline;">

                                        <input type="hidden" name="receita_id" value="<?= $r['id'] ?>">

                                        <input type="hidden" name="acao" value="reprovar">

                                        <button type="submit" class="btn btn-vermelho btn-sm">

                                            <i class="fa-solid fa-xmark"></i> Reprovar

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="5" class="text-center text-muted">Nenhum receituário validado disponível.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>

</html>