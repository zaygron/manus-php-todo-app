<?php
// Configuração do Banco de Dados SQLite
$db_file = 'database.sqlite';
$db = new PDO("sqlite:$db_file");
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Criar tabela se não existir
$db->exec("CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    task TEXT NOT NULL,
    completed INTEGER DEFAULT 0
)");

// Lógica para adicionar tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_task'])) {
    $task = trim($_POST['new_task']);
    if (!empty($task)) {
        $stmt = $db->prepare("INSERT INTO tasks (task) VALUES (:task)");
        $stmt->bindParam(':task', $task);
        $stmt->execute();
    }
    header('Location: index.php');
    exit;
}

// Lógica para marcar como concluída/excluir
if (isset($_GET['action'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] === 'complete') {
        $db->exec("UPDATE tasks SET completed = 1 WHERE id = $id");
    } elseif ($_GET['action'] === 'delete') {
        $db->exec("DELETE FROM tasks WHERE id = $id");
    }
    header('Location: index.php');
    exit;
}

// Buscar todas as tarefas
$tasks = $db->query("SELECT * FROM tasks ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manus PHP Demo - To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center text-blue-600">Minhas Tarefas (Manus Demo)</h1>
        
        <form action="index.php" method="POST" class="mb-6 flex gap-2">
            <input type="text" name="new_task" placeholder="Nova tarefa..." required 
                   class="flex-1 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Adicionar</button>
        </form>

        <ul class="space-y-3">
            <?php foreach ($tasks as $task): ?>
                <li class="flex items-center justify-between p-3 bg-gray-50 rounded border">
                    <span class="<?php echo $task['completed'] ? 'line-through text-gray-400' : 'text-gray-700'; ?>">
                        <?php echo htmlspecialchars($task['task']); ?>
                    </span>
                    <div class="flex gap-2">
                        <?php if (!$task['completed']): ?>
                            <a href="?action=complete&id=<?php echo $task['id']; ?>" 
                               class="text-green-500 hover:text-green-700 text-sm font-medium">Concluir</a>
                        <?php endif; ?>
                        <a href="?action=delete&id=<?php echo $task['id']; ?>" 
                           class="text-red-500 hover:text-red-700 text-sm font-medium">Excluir</a>
                    </div>
                </li>
            <?php endforeach; ?>
            <?php if (empty($tasks)): ?>
                <p class="text-center text-gray-500 italic">Nenhuma tarefa por enquanto.</p>
            <?php endif; ?>
        </ul>
        
        <div class="mt-8 pt-4 border-t text-xs text-gray-400 text-center">
            Desenvolvido autonomamente pelo Manus Agent
        </div>
    </div>
</body>
</html>
