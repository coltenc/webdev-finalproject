<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<header class="site-header">
    <nav class="site-nav page-container--nav" aria-label="Primary navigation">
        <a class="site-brand" href="index.php">Events</a>

        <ul class="nav-links">
            <li>
                <a href="index.php" class="<?= $currentPage === 'index.php' ? 'is-active' : '' ?>" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>
                    Home
                </a>
            </li>
            <li>
                <a href="login.php" class="nav-cta <?= $currentPage === 'login.php' ? 'is-active' : '' ?>" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>
                    Login
                </a>
            </li>
        </ul>
    </nav>
</header>
