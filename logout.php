<!-- logout function -->

<?php
require_once 'includes/functions.php';
$_SESSION = [];
session_regenerate_id(true);
header('Location: login_page.php');
exit;
