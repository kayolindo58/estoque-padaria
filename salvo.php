<?php
declare(strict_types=1);

require 'conexao.php';

session_start();
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query('SELECT id, nome, preco FROM produtos ORDER BY id DESC');
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos · Pão Nosso</title>
    <link rel="icon" href="data:,">
    <style>
        :root {
            color-scheme: light;
            --bg: #faf6ef;
            --surface: #fffdf9;
            --surface-2: #f6efe5;
            --border: #eadfce;
            --border-strong: #d9c8b5;
            --text: #35251c;
            --text-soft: #59473b;
            --muted: #756357;
            --primary: #b4532a;
            --primary-dark: #963f1d;
            --success: #1d7349;
            --success-soft: #e8f4ed;
            --danger: #b42318;
            --danger-soft: #fdeceb;
            --shadow: 0 18px 42px -26px rgba(53, 37, 28, .40);
            --font-body: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, "Helvetica Neue", Arial, sans-serif;
            --font-title: Georgia, "Times New Roman", serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            -webkit-text-size-adjust: 100%;
            background:
                radial-gradient(circle at 8% 0%, rgba(217, 154, 43, .13), transparent 34%),
                radial-gradient(circle at 95% 5%, rgba(180, 83, 42, .10), transparent 32%),
                var(--bg);
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--text);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        ::selection {
            background: #f0cfbb;
            color: var(--text);
        }

        :focus-visible {
            outline: 3px solid rgba(180, 83, 42, .4);
            outline-offset: 2px;
        }

        a {
            color: var(--primary-dark);
            font-weight: 600;
        }

        .app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .container {
            width: min(960px, 100% - 40px);
            margin: 0 auto;
        }

        /* ---------- Cabeçalho ---------- */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 10;
            border-bottom: 1px solid var(--border);
            background: rgba(250, 246, 239, .92);
            backdrop-filter: blur(8px);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 68px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
            text-decoration: none;
        }

        .brand-icon {
            display: grid;
            place-items: center;
            flex: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary);
            color: #fff;
            box-shadow: 0 8px 16px -10px rgba(180, 83, 42, .9);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-text strong {
            font-family: var(--font-title);
            font-size: 1.15rem;
        }

        .brand-text small {
            color: var(--muted);
            font-size: .72rem;
            font-weight: 500;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link {
            padding: 8px 12px;
            border-radius: 10px;
            color: var(--muted);
            font-size: .9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .15s ease, color .15s ease;
        }

        .nav-link:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .nav-link.ativo {
            background: var(--surface-2);
            color: var(--primary-dark);
        }

        /* ---------- Botões ---------- */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 44px;
            padding: 0 18px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: transparent;
            color: var(--text);
            font: inherit;
            font-size: .92rem;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease, transform .1s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-sm {
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            font-size: .84rem;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 10px 20px -12px rgba(180, 83, 42, .95);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            color: #fff;
        }

        .btn-ghost {
            color: var(--muted);
        }

        .btn-ghost:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .btn-outline {
            border-color: var(--border-strong);
            background: #fff;
            color: var(--text-soft);
        }

        .btn-outline:hover {
            border-color: var(--primary);
            color: var(--primary-dark);
        }

        .btn-danger-ghost {
            color: var(--danger);
        }

        .btn-danger-ghost:hover {
            background: var(--danger-soft);
        }

        /* ---------- Conteúdo ---------- */

        .page {
            flex: 1;
            padding: 44px 0 64px;
        }

        .eyebrow {
            display: inline-block;
            margin-bottom: 8px;
            color: var(--primary);
            font-size: .74rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 12px;
            font-family: var(--font-title);
            font-size: clamp(2rem, 5vw, 2.7rem);
            font-weight: 700;
            letter-spacing: -.025em;
            line-height: 1.08;
        }

        .lead {
            max-width: 560px;
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 26px;
        }

        .alerta {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 12px 16px;
            border: 1px solid #bfe1ce;
            border-radius: 14px;
            background: var(--success-soft);
            color: var(--success);
            font-size: .92rem;
            font-weight: 600;
        }

        /* ---------- Tabela de produtos ---------- */

        .card {
            border: 1px solid var(--border);
            border-radius: 22px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .tabela-wrap {
            overflow-x: auto;
        }

        .tabela {
            width: 100%;
            border-collapse: collapse;
        }

        .tabela th {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
            background: var(--surface-2);
            color: var(--muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .09em;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .tabela td {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        .tabela tbody tr {
            transition: background-color .15s ease;
        }

        .tabela tbody tr:hover {
            background: #fdfaf5;
        }

        .tabela tbody tr:last-child td {
            border-bottom: 0;
        }

        .tabela-wrap:has(tbody:empty)::after {
            content: "Nenhum produto cadastrado ainda. Use “Novo produto” para começar.";
            display: block;
            padding: 28px 22px;
            color: var(--muted);
            font-size: .92rem;
        }

        .coluna-id {
            width: 1%;
            white-space: nowrap;
        }

        .id-chip {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 99px;
            background: var(--surface-2);
            color: var(--muted);
            font-size: .78rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .produto-nome {
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .preco {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .acoes {
            width: 1%;
            white-space: nowrap;
        }

        .acoes-grupo {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .form-excluir {
            display: inline-flex;
            margin: 0;
        }

        /* ---------- Formulários ---------- */

        .form-layout {
            display: grid;
            gap: 24px;
            width: min(600px, 100%);
            margin: 0 auto;
        }

        .voltar {
            display: flex;
            width: fit-content;
            align-items: center;
            gap: 7px;
            margin-bottom: 22px;
            color: var(--muted);
            font-size: .88rem;
            font-weight: 600;
            text-decoration: none;
        }

        .voltar:hover {
            color: var(--primary-dark);
        }

        .form-card {
            padding: 28px;
        }

        .form-card h2 {
            margin: 0 0 4px;
            font-family: var(--font-title);
            font-size: 1.3rem;
        }

        .card-subtitulo {
            margin: 0 0 22px;
            color: var(--muted);
            font-size: .9rem;
        }

        .campo {
            margin-bottom: 18px;
        }

        .campo label {
            display: block;
            margin-bottom: 7px;
            color: var(--text-soft);
            font-size: .9rem;
            font-weight: 650;
        }

        .campo input {
            width: 100%;
            height: 46px;
            padding: 0 14px;
            border: 1px solid var(--border-strong);
            border-radius: 12px;
            background: #fff;
            color: var(--text);
            font: inherit;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .campo input::placeholder {
            color: #a39386;
        }

        .campo input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(180, 83, 42, .12);
        }

        .campo-ajuda {
            display: block;
            margin-top: 6px;
            color: var(--muted);
            font-size: .8rem;
        }

        .input-preco {
            position: relative;
        }

        .input-preco span {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: .9rem;
            font-weight: 600;
            pointer-events: none;
        }

        .input-preco input {
            padding-left: 40px;
        }

        .form-acoes {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        /* ---------- Rodapé ---------- */

        .footer {
            padding: 22px 0;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: .82rem;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .footer-links {
            display: flex;
            gap: 14px;
        }

        .footer a {
            color: var(--muted);
            font-weight: 600;
            text-decoration: none;
        }

        .footer a:hover {
            color: var(--primary-dark);
        }

        /* ---------- Celular ---------- */

        @media (max-width: 640px) {
            .container {
                width: calc(100% - 32px);
            }

            .topbar-inner {
                min-height: 60px;
            }

            .brand-text small,
            .nav-link {
                display: none;
            }

            .page {
                padding: 30px 0 48px;
            }

            .page-head {
                flex-direction: column;
                align-items: stretch;
                gap: 16px;
            }

            .page-head > .btn {
                align-self: flex-start;
            }

            .card {
                border-radius: 18px;
            }

            .tabela thead {
                display: none;
            }

            .tabela,
            .tabela tbody,
            .tabela tr,
            .tabela td {
                display: block;
                width: 100%;
            }

            .tabela tbody tr {
                padding: 16px;
                border-bottom: 1px solid var(--border);
            }

            .tabela tbody tr:last-child {
                border-bottom: 0;
            }

            .tabela td {
                padding: 0;
                border: 0;
            }

            .tabela td + td {
                margin-top: 8px;
            }

            .tabela td.preco {
                font-size: 1.05rem;
            }

            .tabela td.acoes {
                width: auto;
                margin-top: 14px;
            }

            .acoes-grupo {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            .form-excluir .btn {
                width: 100%;
                border-color: var(--border-strong);
                background: #fff;
            }

            .form-card {
                padding: 22px 18px;
                border-radius: 18px;
            }

            .form-acoes {
                flex-direction: column-reverse;
            }

            .form-acoes .btn {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
<div class="app">
    <header class="topbar">
        <div class="container topbar-inner">
            <a class="brand" href="salvo.php" aria-label="Pão Nosso — ver produtos">
                <span class="brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 11c0-3.3 3.1-6 7-6s7 2.7 7 6c0 .9-.4 1.7-1 2.2V18a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-4.8c-.6-.5-1-1.3-1-2.2Z"/>
                        <path d="M9 10.5 10.5 8M13 10.5 14.5 8"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>Pão Nosso</strong>
                    <small>Controle de produtos</small>
                </span>
            </a>

            <nav class="nav" aria-label="Navegação principal">
                <a class="nav-link ativo" href="salvo.php" aria-current="page">Produtos</a>
                <a class="btn btn-primary btn-sm" href="novo.php">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span>Novo produto</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="container page">
        <?php if (isset($_GET['criado'])): ?>
            <div class="alerta" role="status">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8.5 12.2 2.4 2.4 4.6-5"/>
                </svg>
                <span>Produto #<?= (int) $_GET['criado'] ?> Cadastrado com sucesso!</span>
            </div>
        <?php endif; ?>

        <section class="page-head">
            <div>
                <span class="eyebrow">Catálogo</span>
                <h1>Produtos</h1>
                <p class="lead">Este é o painel de produtos da padaria. Use os caminhos abaixo para cadastrar, editar ou excluir itens.</p>
            </div>
            <a class="btn btn-primary" href="novo.php">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Novo produto
            </a>
        </section>

        <section class="card" aria-label="Lista de produtos">
            <div class="tabela-wrap">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Preço</th>
                            <th scope="col" class="acoes">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td class="coluna-id" data-label="ID">
                                    <span class="id-chip">#<?= (int) $produto['id'] ?></span>
                                </td>
                                <td class="coluna-produto" data-label="Nome">
                                    <strong class="produto-nome"><?= e($produto['nome']) ?></strong>
                                </td>
                                <td class="preco" data-label="Preço">R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                                <td class="acoes" data-label="Ações">
                                    <div class="acoes-grupo">
                                        <a class="btn btn-outline btn-sm" href="editar.php?id=<?= (int) $produto['id'] ?>">
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3Z"/>
                                                <path d="m13.5 7.5 3 3"/>
                                            </svg>
                                            Editar
                                        </a>
                                        <form class="form-excluir" method="post" action="excluir.php" onsubmit="return confirm('Excluir este produto? Essa ação não pode ser desfeita.');">
                                            <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                            <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                                            <button type="submit" class="btn btn-danger-ghost btn-sm">
                                                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M4 7h16M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M6.5 7l.8 12a2 2 0 0 0 2 1.8h5.4a2 2 0 0 0 2-1.8l.8-12M10 11v5.5M14 11v5.5"/>
                                                </svg>
                                                Excluir
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>Pão Nosso · Gestão de produtos</span>
            <nav class="footer-links" aria-label="Links do rodapé">
                <a href="salvo.php">Produtos</a>
                <a href="novo.php">Novo produto</a>
            </nav>
        </div>
    </footer>
</div>
</body>
</html>
