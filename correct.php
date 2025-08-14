<?php
include 'config/db_connect.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM `list of notes` WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Note with this ID not found.";
    exit;
}

$note = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $title = $_POST['tittle'];
        $noteText = $_POST['note'];
        $noteEncoded = base64_encode($noteText);

        $update_sql = "UPDATE `list of notes` SET tittle = ?, date = CURRENT_DATE, note = ?, note_encoded = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssi", $title, $noteText, $noteEncoded, $id);
        $update_stmt->execute();

        header("Location: index.php");
        exit;
    }

    if (isset($_POST['delete'])) {
        $delete_sql = "DELETE FROM `list of notes` WHERE id = ?";
        $delete_stmt = $conn->prepare($delete_sql);
        $delete_stmt->bind_param("i", $id);
        $delete_stmt->execute();

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Note</title>
</head>
<body>
    <h2>Edit Note</h2>
    <form action="" method="POST">
        <label>Title:</label><br>
        <input type="text" name="tittle" value="<?php echo htmlspecialchars($note['tittle']); ?>"><br><br>

        <label>Date: (auto-updated)</label><br>
        <input type="text" value="<?php echo htmlspecialchars($note['date']); ?>" disabled><br><br>

        <label>Note:</label><br>
        <textarea name="note" rows="6" cols="40"><?php echo htmlspecialchars($note['note']); ?></textarea><br><br>

        <button type="submit" name="update">Save Changes</button>
        <button type="submit" name="delete" style="color:red;" onclick="return confirm('Are you sure you want to delete this note?')">Delete Note</button>
    </form>
</body>
</html>
