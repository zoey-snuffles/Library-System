<!-- my reservation-->

<?php
require_once 'includes/functions.php';
require_login();
require_once 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        flash('error', 'Your form expired. Please try again.');
    } else {
        $isbn = (string)($_POST['isbn'] ?? '');
        if ($isbn !== '') {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare('DELETE FROM Reservations WHERE ISBN = :isbn AND username = :username');
                $stmt->execute(['isbn' => $isbn, 'username' => $_SESSION['username']]);
                if ($stmt->rowCount() === 1) {
                    $update = $pdo->prepare("UPDATE Books SET reserved = 'N' WHERE ISBN = :isbn");
                    $update->execute(['isbn' => $isbn]);
                    flash('success', 'Book successfully returned. Thank you for reading!');
                } else {
                    flash('error', 'That book was not found in your reservations.');
                }
                $pdo->commit();
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log($exception->getMessage());
                flash('error', 'Unable to return this book right now. Please try again.');
            }
        }
    }
    header('Location: my_reservations.php'); exit;
}
$stmt = $pdo->prepare('SELECT Books.ISBN, Books.book_title, Books.author, Books.Image, Reservations.reserved_date FROM Books JOIN Reservations ON Books.ISBN = Reservations.ISBN WHERE Reservations.username = :username ORDER BY Reservations.reserved_date DESC, Books.book_title');
$stmt->execute(['username' => $_SESSION['username']]);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
$message = take_flash();
page_start('My reservations');
include 'includes/header.php';
?>
<main class="main-content">
    <section class="page-heading"><div><span class="eyebrow">YOUR BOOKSHELF</span><h1>Your reserved <em>stories.</em></h1><p>All the books you've chosen, in one lovely place.</p></div><div class="heading-ornament" aria-hidden="true">✦</div></section>
    <?php if ($message): ?><div class="alert alert-<?= e($message['type']) ?>" role="status"><?= e($message['message']) ?></div><?php endif; ?>
    <section class="collection-section" aria-label="Your reserved books"><div class="section-bar"><div><h2>My reservations</h2><p><?= count($books) ?> <?= count($books) === 1 ? 'book' : 'books' ?> on your shelf</p></div></div>
        <?php if (!$books): ?><div class="empty-state"><span class="empty-symbol" aria-hidden="true">✧</span><h3>Your shelf is waiting</h3><p>Books you reserve will appear here.</p><a class="btn btn-primary" href="home.php">Explore the collection →</a></div><?php endif; ?>
        <div class="book-list">
        <?php foreach ($books as $book): ?>
            <article class="book"><div class="book-cover"><img class="book-img" src="book cover images/<?= rawurlencode($book['Image'] ?? '') ?>" alt="Cover of <?= e($book['book_title']) ?>" loading="lazy"></div>
            <div class="book-info"><span class="book-category">YOUR BOOKSHELF</span><h3><?= e($book['book_title']) ?></h3><p class="book-author">by <?= e($book['author']) ?></p><p class="book-isbn">ISBN <?= e($book['ISBN']) ?></p><p class="return-date">Return by <?= e(date('j F Y', strtotime($book['reserved_date'] . ' +14 days'))) ?></p></div>
            <div class="book-availability"><span class="status reserved"><span class="status-dot"></span> On your shelf</span><form action="my_reservations.php" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="isbn" value="<?= e($book['ISBN']) ?>"><button class="btn btn-secondary" type="submit">Return book ↗</button></form></div></article>
        <?php endforeach; ?>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; page_end(); ?>
