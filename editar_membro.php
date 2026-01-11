<?php

require_once '../../conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['usuario_id'];

    $nome = $_POST['nome'];

    $email = $_POST['email'];

    $cargo = $_POST['cargo'];

    $registro = $_POST['registro_profissional'];

    $novaSenha = $_POST['nova_senha'];

    if (!empty($novaSenha)) {

        $hash = password_hash($novaSenha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET nome=?, email=?, cargo=?, registro_profissional=?, senha_hash=? WHERE id=?";

        $params = [$nome, $email, $cargo, $registro, $hash, $id];

    } else {

        $sql = "UPDATE usuarios SET nome=?, email=?, cargo=?, registro_profissional=? WHERE id=?";

        $params = [$nome, $email, $cargo, $registro, $id];

    }

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

}

header("Location: gerenciar_membros.php");

exit();