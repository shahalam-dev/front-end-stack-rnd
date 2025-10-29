<?php
session_start();
$id = $_GET['id'] ?? 0;

$_SESSION['todos'] = array_filter($_SESSION['todos'], function($todo) use ($id) {
    return $todo['id'] != $id;
});

// Re-index array
$_SESSION['todos'] = array_values($_SESSION['todos']);

include 'todos-list.php';