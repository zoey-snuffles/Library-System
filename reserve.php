<!-- reserve page-->

<?php
require_once 'includes/functions.php';
require_login();
require_once 'includes/db.php';
date_default_timezone_set('Europe/Dublin');
$isbn = (string)($_GET['isbn'] ?? '');
if ($isbn === '') { header('Location: home.php'); exit; }
$stmt = $pdo->prepare('SELECT Books.ISBN, Books.book_title, Books.author, Books.Image, Books.edition, Books.year, Books.reserved, Categories.category_description FROM Books JOIN Categories ON Books.category_id = Categories.category_id WHERE Books.ISBN = :isbn');
$stmt->execute(['isbn' => $isbn]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) { http_response_code(404); }
$error = '';
$success = false;
$dueDate = '';
if ($book && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!csrf_valid()) {
        $error = 'Your form expired. Refresh this page and try again.';
    } elseif ($username !== $_SESSION['username']) {
        $error = 'Please confirm the username of the account you are signed in with.';
    } else {
        $userStmt = $pdo->prepare('SELECT Password FROM Users WHERE Username = :username');
        $userStmt->execute(['username' => $_SESSION['username']]);
        $account = $userStmt->fetch(PDO::FETCH_ASSOC);
        if (!$account || !hash_equals((string)$account['Password'], $password)) {
            $error = 'Your password is incorrect. Please try again.';
        } else {
            try {
                $pdo->beginTransaction();
                // Conditional update prevents two users reserving the same available book.
                $update = $pdo->prepare("UPDATE Books SET reserved = 'Y' WHERE ISBN = :isbn AND reserved = 'N'");
                $update->execute(['isbn' => $isbn]);
                if ($update->rowCount() !== 1) {
                    $pdo->rollBack(); $error = 'Sorry, this book has already been reserved.';
                } else {
                    $today = date('Y-m-d');
                    $insert = $pdo->prepare('INSERT INTO Reservations (ISBN, username, reserved_date) VALUES (:isbn, :username, :reserved_date)');
                    $insert->execute(['isbn' => $isbn, 'username' => $_SESSION['username'], 'reserved_date' => $today]);
                    $pdo->commit();
                    $success = true;
                    $book['reserved'] = 'Y';
                    $dueDate = date('j F Y', strtotime($today . ' +14 days'));
                }
            } catch (PDOException $exception) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log($exception->getMessage());
                $error = 'We couldn’t complete your reservation. Please try again.';
            }
        }
    }
}
page_start('Reserve a book');
include 'includes/header.php';
?>
<main class="main-content detail-main">
    <a class="back-link" href="home.php">← Back to collection</a>
    <div class="page-heading compact"><div><span class="eyebrow">YOUR NEXT READ</span><h1>Reserve a <em>book.</em></h1><p>A good story is just around the corner.</p></div></div>
    <?php if (!$book): ?><div class="empty-state"><h2>Book not found</h2><p>This book is no longer in our collection.</p><a class="btn btn-primary" href="home.php">Browse books</a></div>
    <?php else: ?>
    <section class="detail-layout">
        <div class="detail-cover"><img src="book cover images/<?= rawurlencode($book['Image'] ?? '') ?>" alt="Cover of <?= e($book['book_title']) ?>"></div>
        <div class="detail-card"><span class="book-category"><?= e($book['category_description']) ?></span><h2><?= e($book['book_title']) ?></h2><p class="detail-author">by <?= e($book['author']) ?></p>
            <dl class="book-metadata"><div><dt>ISBN</dt><dd><?= e($book['ISBN']) ?></dd></div><div><dt>Edition</dt><dd><?= e($book['edition'] ?? '—') ?></dd></div><div><dt>Published</dt><dd><?= e($book['year'] ?? '—') ?></dd></div></dl>
            <?php if ($success): ?><div class="alert alert-success" role="status"><strong>Reservation confirmed!</strong><span>Your book is reserved. Please return it by <b><?= e($dueDate) ?></b>.</span></div><a class="btn btn-primary" href="my_reservations.php">View my reservations →</a>
            <?php elseif ($book['reserved'] !== 'N'): ?><div class="alert alert-warning" role="status">This book is currently reserved and cannot be booked again.</div><a class="btn btn-secondary" href="home.php">Explore other books</a>
            <?php else: ?>
                <div class="detail-divider"></div><h3>Confirm your reservation</h3><p class="muted">Enter your account details to reserve this book for two weeks.</p>
                <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
                <form class="form-stack reserve-form" action="reserve.php?isbn=<?= urlencode($isbn) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="form-field"><label for="reserveUsername">Username</label><input type="text" name="username" id="reserveUsername" value="<?= e($_SESSION['username']) ?>" autocomplete="username" required></div>
                    <div class="form-field"><label for="reservePassword">Password</label><input type="password" name="password" id="reservePassword" autocomplete="current-password" required></div>
                    <button class="btn btn-primary" type="submit">Confirm reservation →</button>
                </form>
            <?php endif; ?>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php include 'includes/footer.php'; page_end(); ?>
