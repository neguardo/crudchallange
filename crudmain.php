<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Main</title>
    <style>
    body {
        font-family: 'Roboto', Arial, sans-serif;
        background: #e8f5e9;
        color: #333;
        margin: 0;
        padding: 0;
    }
    table {
        border-collapse: collapse;
        width: 90%;
        margin: 40px auto;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }
    th, td {
        padding: 16px 20px;
        text-align: left;
    }
    th {
        background: #2e7d32;
        color: #ffffff;
        font-weight: bold;
        text-transform: uppercase;
    }
    tr:nth-child(even) {
        background: #f1f8e9;
    }
    tr:nth-child(odd) {
        background: #e3f2fd;
    }
    tr:hover {
        background: #c8e6c9;
    }
    h2 {
        text-align: center;
        color: #1b5e20;
        margin-top: 20px;
    }
    .verwijder-btn, .update-btn, .toevoegen-btn {
        display: inline-block;
        padding: 10px 16px;
        border: none;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .verwijder-btn {
        background: #e53935;
        color: #ffffff;
    }
    .verwijder-btn:hover {
        background: #c62828;
    }
    .update-btn {
        background: #1e88e5;
        color: #ffffff;
    }
    .update-btn:hover {
        background: #1565c0;
    }
    .toevoegen-btn {
        background: #43a047;
        color: #ffffff;
        font-size: 16px;
        margin-bottom: 20px;
        text-align: center;
    }
    .toevoegen-btn:hover {
        background: #2e7d32;
    }
    .top-bar {
        width: 90%;
        margin: 20px auto;
        text-align: right;
    }
    .stat-box {
        width: 90%;
        margin: 30px auto 40px auto;
        background: #fffde7;
        border: 1px solid #ffe082;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        padding: 24px 32px;
        color: #795548;
        font-size: 18px;
        text-align: center;
    }
    .stat-box span {
        font-weight: bold;
        color: #2e7d32;
    }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="create.php" class="toevoegen-btn">Weer eentje te laat!</a>
    </div>
    <?php
    require 'database.php';

    $sql = "SELECT * FROM crud";
    $result = $conn->query($sql);

    // Gather statistics
    $total = 0;
    $totalMinutes = 0;
    foreach ($result as $row) {
        $total++;
        $totalMinutes += (int)$row['Minutentelaat'];
    }
    // Reset result pointer and fetch data again for table
    $result = $conn->query($sql);

    echo "<table border='0'>";
    echo "<tr><th>Naam</th><th>Klas</th><th>Minuten te laat</th><th>Reden</th><th>Acties</th></tr>";
    foreach ($result as $row) {
        echo "<tr>";
        echo "<td>" . ($row['Naam']) . "</td>";
        echo "<td>" . ($row['Klas']) . "</td>";
        echo "<td>" . ($row['Minutentelaat']) . "</td>";
        echo "<td>" . ($row['Reden']) . "</td>";
        echo "<td>
            <a class='verwijder-btn' href='delete.php?id=" . ($row['ID']) . "'>Verwijderen</a>
            <a class='update-btn' href='update.php?id=" . ($row['ID']) . "'>Updaten</a>
        </td>";
        echo "</tr>";
    }
    echo "</table>";

    // Statistic box at the bottom
    echo "<div class='stat-box'>";
    echo "Totaal aantal te laat meldingen: <span>$total</span><br>";
    echo "Totaal aantal minuten te laat: <span>$totalMinutes</span>";
    echo "</div>";
    ?>
</body>
</html>