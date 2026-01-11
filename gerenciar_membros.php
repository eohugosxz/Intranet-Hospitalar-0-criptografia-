<?php

session_start();

require_once '../../conexao.php';

// Proteção

if (!isset($_SESSION['usuario_id']) || $_SESSION['cargo'] !== 'diretor') {

    header("Location: ../../index.php");

    exit();

}

// Mensagens

$mensagem = "";

$erro = "";

// Cadastrar novo membro

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar'])) {

    $nome = trim($_POST['nome']);

    $email = trim($_POST['email']);

    $senha = trim($_POST['senha']);

    $cargo = trim($_POST['cargo']);

    $registro_profissional = trim($_POST['registro_profissional']);

    $senha_hash = hash('sha256', $senha);

    try {

        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha_hash, cargo, registro_profissional, ativo, criado_em) VALUES (?, ?, ?, ?, ?, 1, NOW())");

        $stmt->execute([$nome, $email, $senha_hash, $cargo, $registro_profissional]);

        $mensagem = "✅ Membro cadastrado com sucesso!";

    } catch (PDOException $e) {

        $erro = "Erro ao cadastrar: " . $e->getMessage();

    }

}

// Redefinir senha

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['redefinir'])) {

    $id = $_POST['id'];

    $novaSenha = $_POST['nova_senha'];

    $senha_hash = hash('sha256', $novaSenha);

    try {

        $stmt = $pdo->prepare("UPDATE usuarios SET senha_hash = ? WHERE id = ?");

        $stmt->execute([$senha_hash, $id]);

        $mensagem = "🔑 Senha redefinida com sucesso!";

    } catch (PDOException $e) {

        $erro = "Erro ao redefinir senha: " . $e->getMessage();

    }

}

// Excluir membro

if (isset($_GET['excluir'])) {

    $id = $_GET['excluir'];

    try {

        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");

        $stmt->execute([$id]);

        $mensagem = "🗑️ Membro excluído com sucesso!";

    } catch (PDOException $e) {

        $erro = "Erro ao excluir: " . $e->getMessage();

    }

}

// Buscar todos os usuários

$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY criado_em DESC");

$membros = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gerenciar Membros - Diretor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body {

    background: #fffbea;

    font-family: 'Poppins', sans-serif;

}

.card-custom {

    background: #fff;

    border-radius: 15px;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    padding: 25px;

}

.btn-dourado {

    background: #d4af37;

    color: white;

    border: none;

    border-radius: 8px;

    font-weight: 600;

    transition: 0.3s;

}

.btn-dourado:hover { background: #c19e35; }

h3 {

    color: #b8860b;

    font-weight: 700;

}

</style>

</head>

<body>

<div class="container mt-4 mb-5">

    <a href="../painel_diretor.php" class="text-decoration-none mb-3 d-inline-block">

        <i class="fa-solid fa-arrow-left"></i> Voltar

    </a>

    <div class="card-custom">

        <h3><i class="fa-solid fa-users-gear"></i> Gerenciar Membros</h3>

        <p class="text-muted mb-4">Adicione, visualize, edite ou redefina a senha dos membros do sistema.</p>

        <?php if ($mensagem): ?>

            <div class="alert alert-success"><?= $mensagem ?></div>

        <?php elseif ($erro): ?>

            <div class="alert alert-danger"><?= $erro ?></div>

        <?php endif; ?>

        <!-- Formulário de novo membro -->

        <form method="POST" class="row g-3 mb-4">

            <div class="col-md-3">

                <input type="text" name="nome" class="form-control" placeholder="Nome" required>

            </div>

            <div class="col-md-3">

                <input type="email" name="email" class="form-control" placeholder="Email" required>

            </div>

            <div class="col-md-2">

                <input type="password" name="senha" class="form-control" placeholder="Senha" required>

            </div>

            <div class="col-md-2">

                <select name="cargo" class="form-select" required>

                    <option value="">Cargo...</option>

                    <option value="medico">Médico</option>

                    <option value="enfermeiro">Enfermeiro</option>

                    <option value="farmaceutico">Farmacêutico</option>

                    <option value="biomedico">Biomédico</option>

                    <option value="diretor">Diretor</option>

                </select>

            </div>

            <div class="col-md-2">

                <input type="text" name="registro_profissional" class="form-control" placeholder="Registro">

            </div>

            <div class="col-12 text-end">

                <button type="submit" name="cadastrar" class="btn btn-dourado">

                    <i class="fa-solid fa-user-plus"></i> Adicionar

                </button>

            </div>

        </form>

        <!-- Tabela de membros -->

        <div class="table-responsive">

            <table class="table align-middle text-center">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Nome</th>

                        <th>Email</th>

                        <th>Cargo</th>

                        <th>Registro</th>

                        <th>Status</th>

                        <th>Criado em</th>

                        <th>Ações</th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($membros as $m): ?>

                    <tr>

                        <td><?= $m['id'] ?></td>

                        <td><?= htmlspecialchars($m['nome']) ?></td>

                        <td><?= htmlspecialchars($m['email']) ?></td>

                        <td><?= ucfirst($m['cargo']) ?></td>

                        <td><?= htmlspecialchars($m['registro_profissional'] ?? '-') ?></td>

                        <td><?= $m['ativo'] ? '<span class="text-success">Ativo</span>' : '<span class="text-danger">Inativo</span>' ?></td>

                        <td><?= date('d/m/Y', strtotime($m['criado_em'])) ?></td>

                        <td>

                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalSenha<?= $m['id'] ?>">

                                <i class="fa-solid fa-key"></i>

                            </button>

                            <a href="?excluir=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Excluir este membro?')">

                                <i class="fa-solid fa-trash"></i>

                            </a>

                        </td>

                    </tr>

                    <!-- Modal redefinir senha -->

                    <div class="modal fade" id="modalSenha<?= $m['id'] ?>" tabindex="-1">

                      <div class="modal-dialog">

                        <div class="modal-content">

                          <div class="modal-header bg-warning text-dark">

                            <h5 class="modal-title"><i class="fa-solid fa-key"></i> Redefinir Senha</h5>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                          </div>

                          <form method="POST">

                            <div class="modal-body">

                              <input type="hidden" name="id" value="<?= $m['id'] ?>">

                              <label>Nova Senha:</label>

                              <input type="password" name="nova_senha" class="form-control" required>

                            </div>

                            <div class="modal-footer">

                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

                              <button type="submit" name="redefinir" class="btn btn-dourado">Salvar</button>

                            </div>

                          </form>

                        </div>

                      </div>

                    </div>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>