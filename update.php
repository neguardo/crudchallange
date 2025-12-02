<?php
require 'database.php';

try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Verbinding mislukt: " . $e->getMessage());
}

$errors = [];

$klassen = ['1A', '1B', '1C'];
$minuten_opties = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100, 105, 110, 115, 120];

$max_naam = 40;
$max_reden = 100;

$id = $_GET['id'] ?? null;
$melding = null;

// Ophalen bestaande data als id is meegegeven
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM crud WHERE id = ?");
    $stmt->execute([$id]);
    $melding = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$melding) {
        die("Melding niet gevonden.");
    }
}

// POST: verwerken update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $naam = trim($_POST['naam'] ?? '');
    $klas = trim($_POST['klas'] ?? '');
    $minuten = trim($_POST['minuten'] ?? '');
    $reden = trim($_POST['reden'] ?? '');

    if ($naam === '') {
        $errors[] = "Naam is verplicht.";
    } elseif (mb_strlen($naam) > $max_naam) {
        $errors[] = "Naam mag maximaal $max_naam tekens zijn.";
    }
    if ($klas === '' || !in_array($klas, $klassen)) {
        $errors[] = "Klas is verplicht.";
    }
    if (!is_numeric($minuten) || (int)$minuten < 0 || (int)$minuten > 120) {
        $errors[] = "Minuten te laat moet een getal tussen 0 en 120 zijn.";
    }
    if ($reden === '') {
        $errors[] = "Reden is verplicht.";
    } elseif (mb_strlen($reden) > $max_reden) {
        $errors[] = "Reden mag maximaal $max_reden tekens zijn.";
    }

    if (empty($errors)) {
        if ($id) {
            // Update bestaande melding
            $stmt = $conn->prepare("UPDATE crud SET naam=?, klas=?, minutentelaat=?, reden=? WHERE id=?");
            $stmt->execute([$naam, $klas, $minuten, $reden, $id]);
        } else {
            // Nieuwe melding toevoegen
            $stmt = $conn->prepare("INSERT INTO crud (naam, klas, minutentelaat, reden, datum) VALUES (?, ?, ?, ?, NOW())");
            $stmt->execute([$naam, $klas, $minuten, $reden]);
        }
        header("Location: crudmain.php");
        exit;
    }
} else if ($melding) {
    // Prefill form met bestaande data
    $_POST['naam'] = $melding['Naam'];
    $_POST['klas'] = $melding['Klas'];
    $_POST['minuten'] = $melding['Minutentelaat'];
    $_POST['reden'] = $melding['Reden'];
}    

header("Location: crudmain.php");

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Te laat registratie</title>
<style>
    body {
        background: #f4f6f8;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    .container {
        background: #fff;
        max-width: 500px;
        margin: 40px auto;
        padding: 32px 40px 24px 40px;
        border-radius: 8px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
    }
    h1 {
        font-size: 1.7em;
        margin-bottom: 24px;
        color: #333;
        text-align: center;
    }
    form label {
        display: block;
        margin-bottom: 18px;
        color: #222;
        font-weight: 500;
    }
    input[type="text"], select {
        width: 100%;
        padding: 8px 10px;
        margin-top: 6px;
        border: 1px solid #bbb;
        border-radius: 4px;
        font-size: 1em;
        box-sizing: border-box;
        background: #fafbfc;
        transition: border 0.2s;
    }
    input[type="text"]:focus, select:focus {
        border-color: #2e7d32;
        outline: none;
    }
    button[type="submit"] {
        background: #2e7d32;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 4px;
        font-size: 1em;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.2s;
    }
    button[type="submit"]:hover {
        background: #2e7d32;
    }
    ul {
        background: #ffeaea;
        border: 1px solid #ffb3b3;
        color: #b30000;
        padding: 12px 18px;
        border-radius: 4px;
        margin-bottom: 18px;
        list-style: disc inside;
    }
    .back-link {
        display: inline-block;
        margin-top: 18px;
        color: #2e7d32;
        text-decoration: none;
        font-size: 1em;
        transition: color 0.2s;
    }
    .back-link:hover {
        color: #2e7d32;
        text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h1><?= $id ? 'Melding bijwerken' : 'Te laat registratie' ?></h1>
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= ($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post">
            <label>Naam:
                <input type="text" name="naam" maxlength="<?= $max_naam ?>" value="<?= htmlspecialchars($_POST['naam'] ?? '') ?>">
            </label>
            <label>Klas:
                <select name="klas">
                    <option value="">-- Kies klas --</option>
                    <?php foreach ($klassen as $optie): ?>
                        <option value="<?= $optie ?>" <?= (isset($_POST['klas']) && $_POST['klas'] === $optie) ? 'selected' : '' ?>><?= $optie ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Minuten te laat:
                <select name="minuten">
                    <?php foreach ($minuten_opties as $optie): ?>
                        <option value="<?= $optie ?>" <?= (isset($_POST['minuten']) && $_POST['minuten'] == $optie) ? 'selected' : '' ?>><?= $optie ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Reden:
                <input type="text" name="reden" maxlength="<?= $max_reden ?>" value="<?= htmlspecialchars($_POST['reden'] ?? '') ?>">
            </label>
            <button type="submit"><?= $id ? 'Bijwerken' : 'Opslaan' ?></button>
        </form>
        <a href="crudmain.php" class="back-link">&larr; Terug naar overzicht</a>
    </div>
</body>
</html>
