<?php
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // If the form is submitted, delete the record
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM crud WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    header("Location: crudmain.php");
    exit;
} elseif (isset($_GET['id'])) {
    // If the page is accessed with an ID, show the confirmation form
    $id = $_GET['id'];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Delete Confirmation</title>        
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #f4f4f4;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .container {
                background: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                text-align: center;
            }
            h3 {
                margin-bottom: 20px;
            }
            button, a {
                margin: 5px;
                padding: 10px 20px;
                text-decoration: none;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }
            button {
                background-color: #d9534f;
                color: white;
            }
            a {
                background-color: #5bc0de;
                color: white;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h3>Are you sure you want to delete the person with ID <?php echo htmlspecialchars($id); ?>?</h3>
            <form method="POST" action="delete.php">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                <button type="submit">Yes, delete</button>
                <a href="crudmain.php">Cancel</a>
            </form>
        </div>
    </body>
    </html>
    <?php
} else {
    // If no ID is provided, redirect to the main page
    header("Location: crudmain.php");
    exit;
}
?>
