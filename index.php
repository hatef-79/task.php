<?php
include 'config/db_connect.php';

$sql = 'SELECT * FROM `list of notes`';
$result = mysqli_query($conn,$sql);
$notes = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notebook</title>
    <style>
        body {
            padding: 20px;
            width: 80%;
            background-color:none;
        }
        label{
            font-size: 30px;
        }
        form {
            padding: 20px;
            margin: 10px;
        }
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 80%;
            margin-bottom: 30px;
        }
        td, th {
            border: 3px solid #dddddd;
            text-align: center;
            padding: 10px;
        }
        tr:nth-child(even) {
            background-color: #dddddd;
        }
        button, a.button {
            color: red;
            cursor: pointer;
            background: white;
            border: 2px gray solid;
            text-align: center;
            font-size: 55px
            font-weight: bold;
            padding:5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<label>Take a note</label>
<br><br>
<form action="add.php">
    <button type="submit" name="addnote">Add your note</button>
</form>
<br><br>
<label>Notes list</label>
<br><br>

<?php foreach($notes as $note){ ?>
<table>
    <tr>
        <th>id</th>
        <th>title</th> 
        <th>date</th>
        <th>note</th>
        <th>correction</th>
    </tr>
   
    <tr>
  
        <td><?php echo htmlspecialchars($note['id']); ?></td>
        <td><?php echo htmlspecialchars($note['tittle']); ?></td>
        <td><?php echo htmlspecialchars($note['date']); ?></td>
        <td><?php echo htmlspecialchars($note['note']); ?></td>
        <td><a class="button" href="correct.php?id=<?php echo $note['id']; ?>">correct</a></td>
    </tr>
</table>
<?php } ?>

</body>
</html>
