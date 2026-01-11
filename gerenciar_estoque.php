<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'farmaceutico') {

    header("Location: ../../index.php");

    exit();

}

$farmaceutico_id = $_SESSION['usuario_id'];

// Criar novo medicamento

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_medicamento'])) {

    $nome = trim($_POST['nome']);

    $descricao = trim($_POST['descricao']);

    $quantidade = intval($_POST['quantidade']);

    $validade = $_POST['validade'];

    $stmt = $pdo->prepare("INSERT INTO medicamentos (id, nome, descricao, quantidade, validade, criado_por, criado_em)

                           VALUES (UUID(), ?, ?, ?, ?, ?, NOW())");

    $stmt->execute([$nome, $descricao, $quantidade, $validade, $farmaceutico_id]);

}

// Adicionar mais estoque

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_estoque'])) {

    $medicamento_id = $_POST['medicamento_id'];

    $quantidade = intval($_POST['quantidade']);

    $observacao = trim($_POST['observacao']);

    // Atualizar quantidade

    $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade + ? WHERE id = ?")

        ->execute([$quantidade, $medicamento_id]);

    // Registrar movimentação

    $pdo->prepare("INSERT INTO movimentacoes_estoque (id, medicamento_id, tipo, quantidade, realizado_por, observacao, criado_em)

                   VALUES (UUID(), ?, 'Entrada', ?, ?, ?, NOW())")

        ->execute([$medicamento_id, $quantidade, $farmaceutico_id, $observacao]);

}

// Paginação do histórico

$limite = 5;

$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

$offset = ($pagina - 1) * $limite;

// Histórico de movimentações

$stmt = $pdo->prepare("

    SELECT m.nome AS medicamento, mov.tipo, mov.quantidade, mov.observacao, mov.criado_em

    FROM movimentacoes_estoque mov

    JOIN medicamentos m ON mov.medicamento_id = m.id

    ORDER BY mov.criado_em DESC

    LIMIT :limite OFFSET :offset

");

$stmt->bindValue(':limite', $limite, PDO::PARAM_INT);

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$movimentacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total de registros

$totalStmt = $pdo->query("SELECT COUNT(*) FROM movimentacoes_estoque");

$total = $totalStmt->fetchColumn();

$totalPaginas = ceil($total / $limite);

// Buscar medicamentos para select

$medicamentos = $pdo->query("SELECT id, nome, quantidade FROM medicamentos ORDER BY nome ASC")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Estoque</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

<style>

body {

    background: #f5f3fa;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

    margin-bottom: 25px;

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

.btn-roxo:hover { background: #59359a; }

.table th {

    color: #6f42c1;

}

.pagination .page-link {

    color: #6f42c1;

}

.pagination .page-link:hover {

    background: #6f42c1;

    color: white;

}

@media (max-width: 768px) {

    .card-custom {

        padding: 15px;

    }

    .table-responsive {

        font-size: 14px;

    }

}

</style>

</head>

<body>

<div class="container mt-4 mb-5">

    <a href="../painel_farmaceutico.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <!-- ADICIONAR MEDICAMENTO -->

    <div class="card-custom">

        <h3><i class="fa-solid fa-pills"></i> Cadastrar Novo Medicamento</h3>

        <form method="POST" class="row g-3 mt-3">

            <div class="col-md-6">

                <label class="form-label">Nome</label>

                <input type="text" name="nome" class="form-control" required>

            </div>

            <div class="col-md-6">

                <label class="form-label">Descrição</label>

                <input type="text" name="descricao" class="form-control" required>

            </div>

            <div class="col-md-4">

                <label class="form-label">Quantidade Inicial</label>

                <input type="number" name="quantidade" class="form-control" required>

            </div>

            <div class="col-md-4">

                <label class="form-label">Validade</label>

                <input type="date" name="validade" class="form-control" required>

            </div>

            <div class="col-md-4 d-flex align-items-end">

                <button type="submit" name="add_medicamento" class="btn btn-roxo w-100">

                    <i class="fa-solid fa-plus"></i> Adicionar

                </button>

            </div>

        </form>

    </div>

    <!-- ADICIONAR ESTOQUE -->

    <div class="card-custom">

        <h3><i class="fa-solid fa-boxes-stacked"></i> Adicionar Estoque Existente</h3>

        <form method="POST" class="row g-3 mt-3">

            <div class="col-md-5">

                <label class="form-label">Medicamento</label>

                <select name="medicamento_id" class="form-select" required>

                    <option value="">Selecione...</option>

                    <?php foreach ($medicamentos as $m): ?>

                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nome']) ?> (<?= $m['quantidade'] ?> un.)</option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="col-md-3">

                <label class="form-label">Quantidade</label>

                <input type="number" name="quantidade" class="form-control" required>

            </div>

            <div class="col-md-4">

                <label class="form-label">Observação</label>

                <input type="text" name="observacao" class="form-control" placeholder="Ex: Reposição mensal">

            </div>

            <div class="col-12 text-end">

                <button type="submit" name="add_estoque" class="btn btn-roxo mt-2">

                    <i class="fa-solid fa-arrow-up-from-bracket"></i> Adicionar Estoque

                </button>

            </div>

        </form>

    </div>

    <!-- HISTÓRICO DE MOVIMENTAÇÕES -->

    <div class="card-custom">

        <h3><i class="fa-solid fa-clock-rotate-left"></i> Histórico de Movimentações</h3>

        <div class="table-responsive mt-3">

            <table class="table table-bordered align-middle text-center">

                <thead>

                    <tr>

                        <th>Medicamento</th>

                        <th>Tipo</th>

                        <th>Quantidade</th>

                        <th>Observação</th>

                        <th>Data</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if ($movimentacoes): ?>

                        <?php foreach ($movimentacoes as $mov): ?>

                            <tr>

                                <td><?= htmlspecialchars($mov['medicamento']) ?></td>

                                <td><?= htmlspecialchars($mov['tipo']) ?></td>

                                <td><?= htmlspecialchars($mov['quantidade']) ?></td>

                                <td><?= htmlspecialchars($mov['observacao']) ?></td>

                                <td><?= date('d/m/Y H:i', strtotime($mov['criado_em'])) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr><td colspan="5" class="text-muted">Nenhuma movimentação registrada.</td></tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Paginação -->

        <nav aria-label="Page navigation" class="mt-3">

            <ul class="pagination justify-content-center">

                <?php if ($pagina > 1): ?>

                    <li class="page-item">

                        <a class="page-link" href="?pagina=<?= $pagina - 1 ?>">

                            <i class="fa-solid fa-arrow-left"></i>

                        </a>

                    </li>

                <?php endif; ?>

                

                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>

                    <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">

                        <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>

                    </li>

                <?php endfor; ?>

                <?php if ($pagina < $totalPaginas): ?>

                    <li class="page-item">

                        <a class="page-link" href="?pagina=<?= $pagina + 1 ?>">

                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </li>

                <?php endif; ?>

            </ul>

        </nav>

    </div>

</div>

</body>

</html>