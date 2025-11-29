<?php
session_start();
$id = $_GET['id'] ?? 0;

foreach ($_SESSION['todos'] as &$todo) {
    if ($todo['id'] == $id) {
        $todo['done'] = !$todo['done'];
        break;
    }
}

include 'todos-list.php';