<!-- login page-->

<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
if (!empty($_SESSION['username'])) {
    header('Location: home.php'); exit;
}
$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if (!csrf_valid()) {
        $error = 'Your form expired. Refresh this page and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter both your username and password.';
    } else {
        $stmt = $pdo->prepare('SELECT Username, Password FROM Users WHERE Username = :username');
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        // Compatibility with the existing coursework database (plain-text six-character passwords).
        if ($user && hash_equals((string)$user['Password'], $password)) {
            session_regenerate_id(true);
            $_SESSION['username'] = $user['Username'];
            header('Location: home.php'); exit;
        }
        $error = 'That username or password doesn’t look right. Please try again.';
    }
}
page_start('Sign in');
?>
<main class="auth-screen">
    <div class="auth-backdrop" aria-hidden="true"></div>
    <div class="auth-layout">
        <section class="auth-intro"><span class="eyebrow light">WELCOME TO ZOEY'S LIBRARY</span><h1>Discover your <em>next favourite</em> story.</h1><p>Thoughtfully selected books, waiting to be explored.</p></section>
        <section class="auth-card" aria-labelledby="loginTitle">
            <div class="card-flourish" aria-hidden="true">✦</div>
            <span class="eyebrow">YOUR READING SPACE</span><h2 id="loginTitle">Welcome back</h2><p class="muted">Sign in to explore and reserve your next read.</p>
            <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-field"><label for="username">Username</label><input id="username" type="text" name="username" value="<?= e($username) ?>" autocomplete="username" required></div>
                <div class="form-field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
                <button class="btn btn-primary btn-full" type="submit">Sign in <span aria-hidden="true">→</span></button>
            </form>
            <p class="auth-switch">New to the library? <a href="create_account.php">Create an account</a></p>
        </section>
    </div>
</main>
<?php page_end(); ?>
