<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - Smart Event Campus' : 'Smart Event Campus'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="navbar">
    <div class="navbar-brand">
        <a href="index.php">🎓 Smart Event Campus</a>
    </div>
    <nav class="navbar-menu">
        <a href="index.php">Beranda</a>
        <?php if (isLoggedIn()): ?>
            <a href="dashboard.php">Dashboard Admin</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="login.php">Login Admin</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
