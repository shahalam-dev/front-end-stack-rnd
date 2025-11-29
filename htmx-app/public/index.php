<?php
// Start session to store todos (in production, use a database)
session_start();
if (!isset($_SESSION['todos'])) {
    $_SESSION['todos'] = [
        ['id' => 1, 'text' => 'Learn HTMX', 'done' => false],
        ['id' => 2, 'text' => 'Build with PHP', 'done' => true],
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>HTMX Todo App</title>
    <script src="https://unpkg.com/htmx.org@1.9.12"></script>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; }
        .todo { display: flex; align-items: center; padding: 10px; border-bottom: 1px solid #eee; }
        .todo.done { text-decoration: line-through; color: #999; }
        .todo button { margin-left: auto; background: #ff4444; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        input[type="text"] { width: 70%; padding: 10px; }
        button[type="submit"] { width: 25%; padding: 10px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .htmx-indicator { display: none; }
        .htmx-request .htmx-indicator { display: inline; }
    </style>
</head>
<body>
    <h1>📝 HTMX Todo List</h1>
    
    <!-- Add Todo Form -->
    <form hx-post="add-todo.php" 
          hx-target="#todo-list" 
          hx-swap="innerHTML"
          hx-on::after-request="this.reset()">
        <input type="text" name="text" placeholder="What needs to be done?" required>
        <button type="submit">Add</button>
    </form>
    
    <!-- Todo List -->
    <div id="todo-list" hx-get="todos-list.php" hx-trigger="load">
        <!-- Loaded automatically on page load -->
    </div>
</body>
</html>