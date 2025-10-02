<?php
// Carica gli appuntamenti dal file JSON
$file = 'data.json';
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}
$appuntamenti = json_decode(file_get_contents($file), true);

// Gestione aggiunta
if (isset($_POST['add'])) {
    $data = $_POST['data'] ?? '';
    $ora = $_POST['ora'] ?? '';
    $desc = $_POST['desc'] ?? '';
    if ($data && $ora && $desc) {
        $appuntamenti[] = [
            'data' => $data,
            'ora' => $ora,
            'desc' => $desc
        ];
        file_put_contents($file, json_encode($appuntamenti, JSON_PRETTY_PRINT));
    }
}

// Gestione eliminazione
if (isset($_GET['delete'])) {
    $index = intval($_GET['delete']);
    if (isset($appuntamenti[$index])) {
        array_splice($appuntamenti, $index, 1);
        file_put_contents($file, json_encode($appuntamenti, JSON_PRETTY_PRINT));
    }
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestore Appuntamenti</title>
    <link href="style.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <header class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white p-6 text-center">
        <h1 class="text-3xl font-bold">Gestore Appuntamenti</h1>
        <p class="mt-2">Aggiungi, visualizza ed elimina appuntamenti facilmente</p>
    </header>

    <main class="max-w-4xl mx-auto p-6">
        <!-- Form per aggiungere appuntamento -->
        <form method="POST" class="bg-white p-6 rounded shadow-md mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="date" name="data" required class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <input type="time" name="ora" required class="border rounded p-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <input type="text" name="desc" placeholder="Descrizione" required class="border rounded p-2 col-span-1 md:col-span-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
            <button type="submit" name="add" class="bg-indigo-600 text-white rounded p-2 hover:bg-indigo-700 transition">Aggiungi</button>
        </form>

        <!-- Tabella appuntamenti -->
        <div class="bg-white rounded shadow-md overflow-hidden">
            <table class="min-w-full text-left">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="p-4">Data</th>
                        <th class="p-4">Ora</th>
                        <th class="p-4">Descrizione</th>
                        <th class="p-4">Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($appuntamenti as $i => $app): ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4"><?php echo htmlspecialchars($app['data']); ?></td>
                        <td class="p-4"><?php echo htmlspecialchars($app['ora']); ?></td>
                        <td class="p-4"><?php echo htmlspecialchars($app['desc']); ?></td>
                        <td class="p-4">
                            <a href="?delete=<?php echo $i; ?>" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">Elimina</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($appuntamenti)) : ?>
                    <tr>
                        <td colspan="4" class="text-center p-4 text-gray-500">Nessun appuntamento presente.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
