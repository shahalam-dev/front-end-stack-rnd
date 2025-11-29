<?php
session_start();
$todos = $_SESSION['todos'] ?? [];
?>
<?php if (empty($todos)): ?>
    <p style="text-align: center; color: #999; padding: 20px;">No todos yet. Add one above!</p>
<?php else: ?>
    <?php foreach ($todos as $todo): ?>
        <div class="todo <?= $todo['done'] ? 'done' : '' ?>" id="todo-<?= $todo['id'] ?>">
            <input type="checkbox" 
                   <?= $todo['done'] ? 'checked' : '' ?>
                   hx-post="toggle-todo.php?id=<?= $todo['id'] ?>"
                   hx-target="#todo-list"
                   hx-swap="innerHTML">
            
            <span style="margin-left: 10px;"><?= htmlspecialchars($todo['text']) ?></span>
            
            <button hx-delete="delete-todo.php?id=<?= $todo['id'] ?>"
                    hx-target="#todo-list"
                    hx-swap="innerHTML"
                    hx-confirm="Delete this todo?">×</button>
        </div>
    <?php endforeach; ?>
<?php endif; ?>