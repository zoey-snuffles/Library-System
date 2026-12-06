<!-- header -->

<?php
// Include INSIDE <body>. The navigation behaviour is controlled by navigation.js.
$navCategories = $pdo->query('SELECT category_id, category_description FROM Categories ORDER BY category_description')->fetchAll(PDO::FETCH_ASSOC);
$navSearch = (string)($_GET['manual'] ?? '');
$navCategory = (string)($_GET['category'] ?? '');
?>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="home.php" aria-label="Zoey's Library home">
            <span class="brand-mark" aria-hidden="true">Z</span>
            <span class="brand-name">Zoey's <em>Library</em></span>
        </a>
        <button class="menu-toggle" type="button" id="menuToggle" aria-controls="siteNavigation" aria-expanded="false" aria-label="Open navigation menu">
            <span></span><span></span><span></span>
        </button>
        <nav id="siteNavigation" class="site-nav" aria-label="Main navigation">
            <a class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) === 'home.php' ? 'is-current' : '' ?>" href="home.php">Explore books</a>
            <a class="nav-link <?= basename($_SERVER['SCRIPT_NAME']) === 'my_reservations.php' ? 'is-current' : '' ?>" href="my_reservations.php">My reservations</a>
            <form class="header-search" action="home.php" method="get" role="search">
                <div class="search-field">
                    <label class="sr-only" for="navManual">Search by book title or author</label>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></svg>
                    <input id="navManual" name="manual" type="search" value="<?= e($navSearch) ?>" placeholder="Title or author…" autocomplete="off">
                </div>
                <label class="sr-only" for="navCategory">Book category</label>
                <select id="navCategory" name="category" class="category" aria-label="Filter by category">
                    <option value="">All categories</option>
                    <?php foreach ($navCategories as $category): ?>
                    <option value="<?= e($category['category_id']) ?>" <?= $navCategory === $category['category_id'] ? 'selected' : '' ?>><?= e($category['category_description']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-gold btn-search" type="submit">Search <span aria-hidden="true">→</span></button>
            </form>
            <a class="nav-link nav-signout" href="logout.php">Sign out</a>
        </nav>
    </div>
</header>
