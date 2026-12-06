<!-- home page-->

<?php
require_once 'includes/functions.php';
require_login();
require_once 'includes/db.php';
$search = trim((string)($_GET['manual'] ?? ''));
$category = trim((string)($_GET['category'] ?? ''));
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$filters = [];
$params = [];
if ($search !== '') {
    $filters[] = '(LOWER(Books.book_title) LIKE LOWER(:title) OR LOWER(Books.author) LIKE LOWER(:author))';
    $params['title'] = '%' . $search . '%';
    $params['author'] = '%' . $search . '%';
}
if ($category !== '') {
    $filters[] = 'Books.category_id = :category';
    $params['category'] = $category;
}
$where = $filters ? ' WHERE ' . implode(' AND ', $filters) : '';
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM Books' . $where);
$countStmt->execute($params);
$totalBooks = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($totalBooks / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$sql = 'SELECT Books.ISBN, Books.book_title, Books.author, Books.Image, Books.reserved, Categories.category_description FROM Books JOIN Categories ON Books.category_id = Categories.category_id' . $where . ' ORDER BY Books.book_title LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $name => $value) $stmt->bindValue(':' . $name, $value);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
$queryLink = function ($targetPage) use ($search, $category) {
    return 'home.php?' . http_build_query(['manual' => $search, 'category' => $category, 'page' => $targetPage]);
};
$message = take_flash();
page_start('Explore books');
include 'includes/header.php';
?>
<main class="main-content">
    <section class="page-heading">
        <div><span class="eyebrow">THE COLLECTION</span><h1>Find your next <em>great read.</em></h1><p>Discover a new favourite, one page at a time.</p></div>
        <div class="heading-ornament" aria-hidden="true">✦</div>
    </section>
    <?php if ($message): ?><div class="alert alert-<?= e($message['type']) ?>" role="status"><?= e($message['message']) ?></div><?php endif; ?>
    <section aria-label="Books in the collection" class="collection-section">
        <div class="section-bar"><div><h2><?= ($search || $category) ? 'Search results' : 'Explore the shelves' ?></h2><p><?= $totalBooks ?> <?= $totalBooks === 1 ? 'book' : 'books' ?> found</p></div><span class="section-detail"><?= $totalBooks ? 'Page ' . $page . ' of ' . $totalPages : 'No results' ?></span></div>
        <?php if (!$books): ?>
        <div class="empty-state"><span class="empty-symbol" aria-hidden="true">⌕</span><h3>No books found</h3><p>Try a different title, author, or category.</p><a class="btn btn-primary" href="home.php">Show all books</a></div>
        <?php endif; ?>
        <div class="book-list">
            <?php foreach ($books as $book): ?>
            <article class="book">
                <div class="book-cover"><img class="book-img" src="book cover images/<?= rawurlencode($book['Image'] ?? '') ?>" alt="Cover of <?= e($book['book_title']) ?>" loading="lazy"></div>
                <div class="book-info"><span class="book-category"><?= e($book['category_description']) ?></span><h3><?= e($book['book_title']) ?></h3><p class="book-author">by <?= e($book['author']) ?></p><p class="book-isbn">ISBN <?= e($book['ISBN']) ?></p></div>
                <div class="book-availability">
                <?php if ($book['reserved'] === 'N'): ?><span class="status available"><span class="status-dot"></span> Available</span><a class="btn btn-primary" href="reserve.php?isbn=<?= urlencode($book['ISBN']) ?>">Reserve book <span aria-hidden="true">→</span></a>
                <?php else: ?><span class="status reserved"><span class="status-dot"></span> Reserved</span><button class="btn btn-disabled" disabled>Unavailable</button><?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php if ($totalPages > 1): ?><nav class="pages" aria-label="Search result pages">
            <?php if ($page > 1): ?><a class="page-arrow" href="<?= e($queryLink($page - 1)) ?>">← Previous</a><?php endif; ?>
            <?php for ($number = 1; $number <= $totalPages; $number++): ?><a class="page-number <?= $number === $page ? 'is-active' : '' ?>" href="<?= e($queryLink($number)) ?>" <?= $number === $page ? 'aria-current="page"' : '' ?>><?= $number ?></a><?php endfor; ?>
            <?php if ($page < $totalPages): ?><a class="page-arrow" href="<?= e($queryLink($page + 1)) ?>">Next →</a><?php endif; ?>
        </nav><?php endif; ?>
    </section>
</main>
<?php include 'includes/footer.php'; page_end(); ?>
