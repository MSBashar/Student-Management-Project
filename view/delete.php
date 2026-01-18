<?php
require_once '../StudentManager.php';

if (isset($_GET['id'])) {
    $manager = new StudentManager($dbPath);
    $manager->delete($_GET['id']);
}

header("Location: {$fullUrl}/");
exit;
?>