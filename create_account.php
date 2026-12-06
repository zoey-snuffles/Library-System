<!--create account page-->

<?php
require_once 'includes/functions.php';
require_once 'includes/db.php';
if (!empty($_SESSION['username'])) { header('Location: home.php'); exit; }
$error = '';
$fields = ['username', 'first_name', 'surname', 'address_1', 'address_2', 'city', 'telephone', 'mobile'];
$values = array_fill_keys($fields, '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($fields as $field) $values[$field] = trim((string)($_POST[$field] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirmation = (string)($_POST['con_password'] ?? '');
    if (!csrf_valid()) {
        $error = 'Your form expired. Refresh this page and try again.';
    } elseif (in_array('', $values, true) || $password === '' || $confirmation === '') {
        $error = 'Please fill out every field before creating your account.';
    } elseif (!preg_match('/^[0-9]{10}$/', $values['mobile'])) {
        $error = 'Mobile numbers must contain exactly 10 digits.';
    } elseif (strlen($password) !== 6) {
        $error = 'Your password must be exactly 6 characters long.';
    } elseif ($password !== $confirmation) {
        $error = 'Your passwords don’t match. Please check both fields.';
    } elseif (strlen($values['username']) > 50) {
        $error = 'Please use a username of 50 characters or fewer.';
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM Users WHERE Username = :username');
        $stmt->execute(['username' => $values['username']]);
        if ((int)$stmt->fetchColumn() > 0) {
            $error = 'That username is already taken. Please choose another.';
        } else {
            try {
                $stmt = $pdo->prepare('INSERT INTO Users (Username, Password, first_name, surname, address_line1, address_line2, city, telephone, mobile) VALUES (:username, :password, :first_name, :surname, :address_1, :address_2, :city, :telephone, :mobile)');
                $stmt->execute([
                    'username' => $values['username'], 'password' => $password,
                    'first_name' => $values['first_name'], 'surname' => $values['surname'],
                    'address_1' => $values['address_1'], 'address_2' => $values['address_2'],
                    'city' => $values['city'], 'telephone' => $values['telephone'], 'mobile' => $values['mobile']
                ]);
                session_regenerate_id(true);
                $_SESSION['username'] = $values['username'];
                flash('success', 'Your account is ready. Welcome to the library!');
                header('Location: home.php'); exit;
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    $error = 'That username is already taken. Please try another.';
                } else { error_log($exception->getMessage()); $error = 'We couldn’t create your account just now. Please try again.'; }
            }
        }
    }
}
page_start('Create account');
?>
<main class="auth-screen auth-register">
    <div class="auth-backdrop" aria-hidden="true"></div>
    <div class="auth-layout">
        <section class="auth-intro"><span class="eyebrow light">A NEW CHAPTER AWAITS</span><h1>Make room for <em>more stories.</em></h1><p>Create your library account and start exploring.</p></section>
        <section class="auth-card register-card" aria-labelledby="registerTitle">
            <span class="eyebrow">JOIN THE COLLECTION</span><h2 id="registerTitle">Create an account</h2><p class="muted">Your reading journey starts here.</p>
            <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="form-grid">
                    <?php
                    $labels = ['username'=>'Username', 'first_name'=>'First name', 'surname'=>'Surname', 'address_1'=>'Address line 1', 'address_2'=>'Address line 2', 'city'=>'City', 'telephone'=>'Telephone', 'mobile'=>'Mobile (10 digits)'];
                    foreach ($labels as $field=>$label): ?>
                    <div class="form-field <?= in_array($field, ['username', 'address_1', 'address_2'], true) ? 'field-wide' : '' ?>">
                        <label for="<?= e($field) ?>"><?= e($label) ?></label>
                        <input id="<?= e($field) ?>" name="<?= e($field) ?>" type="<?= $field === 'mobile' || $field === 'telephone' ? 'tel' : 'text' ?>" value="<?= e($values[$field]) ?>" <?= $field === 'mobile' ? 'inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10"' : '' ?> required>
                    </div>
                    <?php endforeach; ?>
                    <div class="form-field"><label for="password">Password <small>(exactly 6 characters)</small></label><input id="password" name="password" type="password" minlength="6" maxlength="6" autocomplete="new-password" required></div>
                    <div class="form-field"><label for="con_password">Confirm password</label><input id="con_password" name="con_password" type="password" minlength="6" maxlength="6" autocomplete="new-password" required></div>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Create account <span aria-hidden="true">→</span></button>
            </form>
            <p class="auth-switch">Already have an account? <a href="login_page.php">Sign in</a></p>
        </section>
    </div>
</main>
<?php page_end(); ?>
