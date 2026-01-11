<?php

session_start();

require_once 'conexao.php'; // conexão PDO

if (isset($_SESSION['usuario_id'])) {

    header("Location: dashboard.php");

    exit();

}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);

    $senha = trim($_POST['senha']); // Senha digitada pelo usuário

    // 🛑 IMPLEMENTAÇÃO INSEGURA (SHA-256) SOLICITADA

    // O hash SHA-256 da senha digitada

    $senha_hash_digitada = hash('sha256', $senha); 

    // Busca o usuário. Assume que a coluna 'senha_hash' no BD contém o hash SHA-256.

    $sql = "SELECT * FROM usuarios WHERE email = :email AND ativo = 1";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':email', $email);

    $stmt->execute();

    if ($stmt->rowCount() === 1) {

        $user = $stmt->fetch(PDO::FETCH_ASSOC); // Dados do usuário buscados

        // COMPARAÇÃO: Compara o hash SHA-256 da senha digitada com o hash armazenado

        if ($user && $user['senha_hash'] === $senha_hash_digitada) {

            // Login bem-sucedido

            $_SESSION['usuario_id'] = $user['id'];

            $_SESSION['nome'] = $user['nome'];

            $_SESSION['cargo'] = $user['cargo'];

            header("Location: dashboard.php");

            exit();

        } else {

            // Mensagem genérica para segurança (não diz se o email existe)

            $erro = "Email ou senha incorretos."; 

        }

    } else {

        // Mensagem genérica para segurança

        $erro = "Email ou senha incorretos.";

    }

}

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-amil | Autenticação</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        /* 🎨 Cores em Vinho (Burgundy) e Rosa Queimado */

        :root {

            --main-color: #800020; /* Vinho / Burgundy */

            --dark-color: #5C0016; /* Vinho Escuro para Hover */

            --light-bg-color: #C08080; /* Rosa Queimado Claro */

            --bg-size: 300%; /* Tamanho maior para o gradiente animado */

        }

        * {

            font-family: 'Poppins', 'Montserrat', sans-serif;

        }

        /* 🌟 Animação de Fundo (Background Animado) */

        @keyframes backgroundPan {

            0% { background-position: 0% 50%; }

            50% { background-position: 100% 50%; }

            100% { background-position: 0% 50%; }

        }

        body {

            /* Gradiente de fundo de Vinho para Rosa Queimado */

            background: linear-gradient(135deg, var(--main-color), var(--light-bg-color), var(--main-color), var(--light-bg-color));

            background-size: var(--bg-size); /* Ativa a animação */

            animation: backgroundPan 15s ease infinite; /* Animação */

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 15px;

        }

        /* 🖼️ Card de Login */

        .login-card {

            background: #fff;

            border-radius: 20px;

            box-shadow: 0 10px 30px rgba(0,0,0,0.3); /* Sombra mais profunda */

            padding: 40px 35px 25px;

            width: 100%;

            max-width: 420px;

            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Transição elástica */

            animation: fadeIn 0.7s ease-out;

        }

        @keyframes fadeIn {

            from { opacity: 0; transform: translateY(20px); }

            to { opacity: 1; transform: translateY(0); }

        }

        .login-card:hover {

            transform: translateY(-8px) scale(1.01); /* Mais destaque no hover */

            box-shadow: 0 15px 40px rgba(0,0,0,0.4);

        }

        .login-card h2 {

            text-align: center;

            margin-bottom: 25px;

            font-weight: 700;

            color: var(--main-color); 

        }

        /* 📝 Inputs e Foco (Animação de Borda) */

        .form-control {

            border-radius: 12px;

            border: 1px solid #ccc;

            transition: border-color 0.4s ease, box-shadow 0.4s ease; /* Transição suave */

        }

        .form-control:focus {

            border-color: var(--main-color); 

            box-shadow: 0 0 10px rgba(128, 0, 32, 0.6); /* Sombra de foco mais visível */

            transform: scale(1.005); /* Leve zoom no foco */

        }

        /* 🚀 Botão */

        .btn-primary {

            width: 100%;

            border-radius: 12px;

            background-color: var(--main-color); 

            border: none;

            font-weight: 600;

            padding: 10px 0; /* Mais espaçamento */

            transition: all 0.3s ease;

            position: relative;

            overflow: hidden; /* Para o efeito 'ripple' */

        }

        .btn-primary:hover {

            background-color: var(--dark-color); 

            box-shadow: 0 4px 15px rgba(128, 0, 32, 0.7); /* Sombra no hover */

            transform: translateY(-2px); /* Elevação sutil */

        }

        .icon {

            font-size: 3rem;

            color: var(--main-color); 

            text-align: center;

            margin-bottom: 15px;

            animation: pulse 2s infinite; /* Adicionando efeito de pulsar */

        }

        /* 💡 Animação de Pulsar para o Ícone */

        @keyframes pulse {

            0% { transform: scale(1); opacity: 1; }

            50% { transform: scale(1.05); opacity: 0.8; }

            100% { transform: scale(1); opacity: 1; }

        }

        .alert {

            border-radius: 12px;

        }

        .footer-text {

            text-align: center;

            font-size: 0.9rem;

            color: #888;

            margin-top: 25px;

            animation: slideUp 0.6s ease-out; /* Animação de entrada do rodapé */

        }

        @keyframes slideUp {

            from { opacity: 0; transform: translateY(10px); }

            to { opacity: 1; transform: translateY(0); }

        }

        @media (max-width: 600px) {

            .login-card {

                padding: 30px 25px;

            }

        }

    </style>

</head>

<body>

    <div class="login-card">

        <div class="icon"><i class="fa-solid fa-hospital"></i></div>

        <h2>E-Amil | Login</h2>

        <?php if ($erro): ?>

            <div class="alert alert-danger text-center"><?= htmlspecialchars($erro) ?></div>

        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">

                <label for="email" class="form-label"><i class="fa-solid fa-envelope"></i> Email</label>

                <input type="email" class="form-control" name="email" required placeholder="Digite seu email">

            </div>

            <div class="mb-3">

                <label for="senha" class="form-label"><i class="fa-solid fa-lock"></i> Senha</label>

                <input type="password" class="form-control" name="senha" required placeholder="Digite sua senha">

            </div>

            <button type="submit" class="btn btn-primary mt-2">

                <i class="fa-solid fa-right-to-bracket"></i> Entrar

            </button>

        </form>

        <div class="footer-text">

            &copy; <?= date('Y') ?> Hospital Brasileiro Amil • Todos seus direitos reservados.

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

