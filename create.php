<?php

require 'database.php';

// Zet de PDO error mode op Exception, zodat fouten netjes worden afgehandeld.
// Dit zorgt ervoor dat je bij een databasefout een duidelijke foutmelding krijgt.
try {
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Verbinding mislukt: " . $e->getMessage());
}

$errors = [];

// Mogelijke klassen waaruit gekozen kan worden in het formulier.
$klassen = ['1A', '1B', '1C'];
// Opties voor het aantal minuten te laat, gebruikt in de dropdown.
$minuten_opties = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100, 105, 110, 115, 120];

$max_naam = 40;
$max_reden = 100;

// Controleer of het formulier is verstuurd via POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Haal de waarden uit het formulier op, of gebruik een lege string als ze niet gezet zijn.
    $naam = ($_POST['Naam'] ?? '');
    $klas = ($_POST['Klas'] ?? '');
    $minuten = ($_POST['Minutentelaat'] ?? '');
    $reden = ($_POST['Reden'] ?? '');

    // Validatie: controleer of naam is ingevuld en niet te lang is.
    if ($naam === '') {
        $errors[] = "Naam is verplicht.";
    } elseif (mb_strlen($naam) > $max_naam) {
        $errors[] = "Naam mag maximaal $max_naam tekens zijn.";
    } 
    // Validatie: controleer of klas is gekozen en of deze in de lijst voorkomt.
    if ($klas === '' || !in_array($klas, $klassen)) {
        $errors[] = "Klas is verplicht.";
    }
    // Validatie: controleer of minuten een getal is tussen 0 en 120.
    if (!is_numeric($minuten) || (int)$minuten < 0 || (int)$minuten > 120) {
        $errors[] = "Minuten te laat moet een getal tussen 0 en 120 zijn.";
    }
    // Validatie: controleer of reden is ingevuld en niet te lang is.
    if ($reden === '') {
        $errors[] = "Reden is verplicht.";
    } elseif (mb_strlen($reden) > $max_reden) {
        $errors[] = "Reden mag maximaal $max_reden tekens zijn.";
    }

    // Als er geen fouten zijn, sla de gegevens op in de database.
    if (empty($errors)) {
        // Gebruik een prepared statement om SQL-injectie te voorkomen.
        $stmt = $conn->prepare("INSERT INTO crud (Naam, Klas, Minutentelaat, Reden) VALUES (?, ?, ?, ?)");
        $stmt->execute([$naam, $klas, $minuten, $reden]);
        // Na het opslaan, stuur de gebruiker terug naar het overzicht.
        header("Location: crudmain.php");
        exit;
    }
}
?>
 
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Te laat registratie</title>
    <style>
        body {
            background: #e8f5e9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 0;
            margin: 0;
        }
        .container {
            background: #e3f2fd;
            max-width: 600px;
            margin: 60px auto;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #343a40;
            margin-bottom: 20px;
        }
        form label {
            display: block;
            margin-bottom: 10px;
            color: #495057;
            font-weight: 600;
        }
        input[type="text"], select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            background: #f8f9fa;
            box-sizing: border-box;
        }
        button[type="submit"] {
            background: #28a745;
            color: #ffffff;
            border: none;
            padding: 10px 0;
            width: 100%;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        button[type="submit"]:hover {
            background: #218838;
        }
        ul {
            color: #dc3545;
            margin-bottom: 15px;
            padding-left: 20px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Te laat registratie</h1>
        <?php if (!empty($errors)): ?>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= ($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post">
            <label>Naam:
                <input type="text" name="Naam" maxlength="<?= $max_naam ?>" value="<?= ($_POST['Naam'] ?? '') ?>">
            </label>
            <label>Klas:
                <select name="Klas">
                    <option value="">-- Kies klas --</option>
                    <?php foreach ($klassen as $optie): ?>
                        <option value="<?= $optie ?>" <?= (isset($_POST['Klas']) && $_POST['Klas'] === $optie) ? 'selected' : '' ?>><?= $optie ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Minuten te laat:
                <select name="Minutentelaat">
                    <?php foreach ($minuten_opties as $optie): ?>
                        <option value="<?= $optie ?>" <?= (isset($_POST['Minutentelaat']) && $_POST['Minutentelaat'] == $optie) ? 'selected' : '' ?>><?= $optie ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Reden:
                <input type="text" name="Reden" maxlength="<?= $max_reden ?>" value="<?= ($_POST['Reden'] ?? '') ?>">
            </label>
            <button type="submit">Opslaan</button>
        </form>
        <a href="crudmain.php" class="back-link">&larr; Terug naar overzicht</a>
    </div>
</body>
</html>