<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Assim Saúde') ?></title>
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="/?r=home">Assim Saúde</a>
        <nav class="nav">
            <a href="/?r=cadastro">Cadastro</a>
            <a href="/?r=relatorio">Relatório</a>
        </nav>
    </header>

    <main class="container">
        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-<?= htmlspecialchars($_SESSION['flash']['type']) ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <?= $conteudo ?>
    </main>

    <script src="/assets/js/app.js"></script>
</body>
</html>
