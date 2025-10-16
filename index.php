<?php

session_start();

if (!isset($_SESSION['tasks'])) {
    $_SESSION['tasks'] = [];
}

function addTask(string $task_text): bool {
    $task_text = trim($task_text);
    
    if (empty($task_text)) {
        return false;
    }

    $_SESSION['tasks'][] = [
        'text' => $task_text,
        'completed' => false,
        'id' => time() . uniqid()
    ];
    
    return true;
}

function deleteTask(string $id): void {
    foreach ($_SESSION['tasks'] as $index => $task) {
        if ($task['id'] === $id) {
            unset($_SESSION['tasks'][$index]);
            $_SESSION['tasks'] = array_values($_SESSION['tasks']); 
            return;
        }
    }
}

function toggleTaskCompletion(string $id): void {
    foreach ($_SESSION['tasks'] as $index => $task) {
        if ($task['id'] === $id) {
            $_SESSION['tasks'][$index]['completed'] = !$_SESSION['tasks'][$index]['completed'];
            return;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['new_task_text'])) {
        addTask($_POST['new_task_text']);
    }

    if (isset($_POST['delete_task_id'])) {
        deleteTask($_POST['delete_task_id']);
    }
    
    if (isset($_POST['toggle_task_id'])) {
        toggleTaskCompletion($_POST['toggle_task_id']);
    }

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP To-Do List Simples</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <main class="container">
        <h1 class="header">Gerenciador de Tarefas PHP Simples</h1>

        <form action="index.php" method="POST" class="input-group">
            <input 
                type="text" 
                id="task-input" 
                name="new_task_text" 
                placeholder="Insira uma nova tarefa aqui..."
                required
            >
            <button type="submit">Adicionar</button>
        </form>

        <ul class="task-list">
            <?php if (empty($_SESSION['tasks'])): ?>
                <p class="text-secondary" style="text-align: center;">Nenhuma tarefa pendente! Adicione uma para começar.</p>
            <?php else: ?>
                <?php foreach ($_SESSION['tasks'] as $task): 
                    $task_class = $task['completed'] ? 'completed' : '';
                    $button_text = $task['completed'] ? 'Desfazer' : 'Concluir';
                    $button_class = $task['completed'] ? '' : 'complete';
                ?>
                    <li class="task-item">
                        <span class="task-text <?php echo $task_class; ?>">
                            <?php echo htmlspecialchars($task['text']); ?>
                        </span>
                        
                        <div class="action-buttons">
                            <form action="index.php" method="POST" style="display: inline;">
                                <input type="hidden" name="toggle_task_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="<?php echo $button_class; ?>">
                                    <?php echo $button_text; ?>
                                </button>
                            </form>
                            
                            <form action="index.php" method="POST" style="display: inline;">
                                <input type="hidden" name="delete_task_id" value="<?php echo $task['id']; ?>">
                                <button type="submit" class="delete">Excluir</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>

    </main>
</body>
</html>