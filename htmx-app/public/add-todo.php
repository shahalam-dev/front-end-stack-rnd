<?php
session_start();
$text = trim($_POST['text'] ?? '');

if (!empty($text)) {
    $newId = empty($_SESSION['todos']) ? 1 : max(array_column($_SESSION['todos'], 'id')) + 1;
    $_SESSION['todos'][] = ['id' => $newId, 'text' => $text, 'done' => false];
}

// Return updated list
include 'todos-list.php';