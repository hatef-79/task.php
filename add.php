<?php
include 'config/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['note'], $_POST['tittle']) &&
        !empty(trim($_POST['note'])) &&
        !empty(trim($_POST['tittle']))
    ) {
        $tittle = trim($_POST['tittle']);
        $note = trim($_POST['note']);
        $date = date('Y-m-d');

        $sql = "INSERT INTO `list of notes` (tittle, date, note) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $tittle, $date, $note);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Please fill in both the title and the note.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add a Note</title>
</head>
<body>
    <h1>Add a Note</h1>
    <form action="" method="POST">
        <label for="tittle">Title:</label><br>
        <input type="text" name="tittle" id="tittle"><br><br>
        <label for="note">Note:</label><br>
        <textarea name="note" id="note" cols="30" rows="10"></textarea><br><br>
        <button type="submit" name="addnote">Add</button>
    </form>
</body>
</html>
