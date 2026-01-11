<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../../index.php");

    exit();

}

$diretor_id = $_SESSION['usuario_id'];

// Paginação

$registros_por_pagina = 10;

$pagina_atual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;

$offset = ($pagina_atual - 1) * $registros_por_pagina;

// Adicionar nova transação

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tipo = $_POST['tipo'];

    $valor = $_POST['valor'];

    $descricao = $_POST['descricao'];

    $data = $_POST['data'];

    $stmt = $pdo->prepare("INSERT INTO financeiro (tipo, valor, descricao, data, diretor_id) VALUES (?, ?, ?, ?, ?)");

    $stmt->execute([$tipo, $valor, $descricao, $data, $diretor_id]);

    header("Location: financeiro.php");

    exit();

}

// Buscar total de registros para paginação

$total_registros = $pdo->query("SELECT COUNT(*) FROM financeiro")->fetchColumn();

$total_paginas = ceil($total_registros / $registros_por_pagina);

// Buscar transações paginadas

$stmt = $pdo->prepare("SELECT * FROM financeiro ORDER BY data DESC LIMIT :limit OFFSET :offset");

$stmt->bindValue(':limit', $registros_por_pagina, PDO::PARAM_INT);

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$transacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Cálculos gerais

$total_entradas = $pdo->query("SELECT SUM(valor) FROM financeiro WHERE tipo = 'entrada'")->fetchColumn() ?? 0;

$total_saidas = $pdo->query("SELECT SUM(valor) FROM financeiro WHERE tipo = 'saida'")->fetchColumn() ?? 0;

$saldo = $total_entradas - $total_saidas;

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Amil | Financeiro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>

body {

    background-color: #fff8e1;

    font-family: 'Poppins', sans-serif;

}

.card-financeiro {

    background: white;

    border-radius: 15px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.1);

    padding: 25px;

    margin-top: 25px;

}

.header {

    color: #b8860b;

    font-weight: 700;

    text-align: center;

}

.btn-dourado {

    background-color: #b8860b;

    color: white;

    font-weight: 600;

}

.btn-dourado:hover {

    background-color: #a67c00;

    color: white;

}

.table thead {

    background-color: #b8860b;

    color: white;

}

.table tbody tr:hover {

    background-color: #fff3cd;

}

.card-resumo {

    background: linear-gradient(135deg, #ffecb3, #ffd54f);

    border-radius: 15px;

    padding: 20px;

    text-align: center;

    color: #4e342e;

    font-weight: 600;

    box-shadow: 0 3px 10px rgba(0,0,0,0.1);

}

.card-resumo h4 {

    color: #b8860b;

}

.btn-voltar {

    color: #b8860b;

    text-decoration: none;

    font-weight: 600;

}

.btn-voltar:hover {

    text-decoration: underline;

}

.pagination {

    justify-content: center;

}

.pagination .page-link {

    color: #b8860b;

}

.pagination .page-item.active .page-link {

    background-color: #b8860b;

    border-color: #b8860b;

}

</style>

</head>

<body>

<div class="container mt-4">

    <a href="../painel_diretor.php" class="btn-voltar"><i class="fa-solid fa-arrow-left"></i> Voltar</a>

    <h2 class="header mt-3"><i class="fa-solid fa-coins"></i> Painel Financeiro</h2>

    <div class="row text-center mt-4">

        <div class="col-md-4">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-circle-arrow-up"></i> Entradas</h4>

                <p>R$ <?= number_format($total_entradas, 2, ',', '.') ?></p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-circle-arrow-down"></i> Saídas</h4>

                <p>R$ <?= number_format($total_saidas, 2, ',', '.') ?></p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-resumo">

                <h4><i class="fa-solid fa-scale-balanced"></i> Saldo</h4>

                <p><strong>R$ <?= number_format($saldo, 2, ',', '.') ?></strong></p>

            </div>

        </div>

    </div>

    <div class="card-financeiro mt-4">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="text-secondary"><i class="fa-solid fa-file-invoice-dollar"></i> Histórico Financeiro</h5>

            <button class="btn btn-dourado" data-bs-toggle="modal" data-bs-target="#novaTransacao"><i class="fa-solid fa-plus"></i> Nova Transação</button>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>

                        <th>Tipo</th>

                        <th>Valor</th>

                        <th>Descrição</th>

                        <th>Data</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if ($transacoes): ?>

                        <?php foreach ($transacoes as $t): ?>

                            <tr>

                                <td>

                                    <?php if ($t['tipo'] === 'entrada'): ?>

                                        <span class="text-success fw-bold">Entrada</span>

                                    <?php else: ?>

                                        <span class="text-danger fw-bold">Saída</span>

                                    <?php endif; ?>

                                </td>

                                <td>R$ <?= number_format($t['valor'], 2, ',', '.') ?></td>

                                <td><?= htmlspecialchars($t['descricao']) ?></td>

                                <td><?= date('d/m/Y', strtotime($t['data'])) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr><td colspan="4" class="text-center text-muted">Nenhuma transação registrada</td></tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <!-- Paginação -->

        <nav aria-label="Paginação do histórico" class="mt-3">

            <ul class="pagination">

                <li class="page-item <?= $pagina_atual == 1 ? 'disabled' : '' ?>">

                    <a class="page-link" href="?pagina=<?= $pagina_atual - 1 ?>">Anterior</a>

                </li>

                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>

                    <li class="page-item <?= $i == $pagina_atual ? 'active' : '' ?>">

                        <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>

                    </li>

                <?php endfor; ?>

                <li class="page-item <?= $pagina_atual == $total_paginas ? 'disabled' : '' ?>">

                    <a class="page-link" href="?pagina=<?= $pagina_atual + 1 ?>">Próximo</a>

                </li>

            </ul>

        </nav>

    </div>

</div>

<!-- Modal Nova Transação -->

<div class="modal fade" id="novaTransacao" tabindex="-1">

  <div class="modal-dialog">

    <div class="modal-content">

      <div class="modal-header" style="background:#b8860b;color:white;">

        <h5 class="modal-title"><i class="fa-solid fa-plus"></i> Nova Transação</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>

      </div>

      <form method="POST">

        <div class="modal-body">

          <div class="mb-3">

            <label class="form-label">Tipo</label>

            <select name="tipo" class="form-select" required>

              <option value="">Selecione...</option>

              <option value="entrada">Entrada</option>

              <option value="saida">Saída</option>

            </select>

          </div>

          <div class="mb-3">

            <label class="form-label">Valor (R$)</label>

            <input type="number" step="0.01" name="valor" class="form-control" required>

          </div>

          <div class="mb-3">

            <label class="form-label">Descrição</label>

            <input type="text" name="descricao" class="form-control" required>

          </div>

          <div class="mb-3">

            <label class="form-label">Data</label>

            <input type="date" name="data" class="form-control" required>

          </div>

        </div>

        <div class="modal-footer">

          <button type="submit" class="btn btn-dourado">Salvar</button>

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

        </div>

      </form>

    </div>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>