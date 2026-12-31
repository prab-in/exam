<?php 
	require 'connect.php';

	if(isset($_GET['delete'])){
		$sql = "delete from students where std_id = ?";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([$_GET['delete']]);
		 header("Location: index.php");
    exit;
	}
	$edit_student = null;

// Get student details
if (isset($_GET['edit'])) {

    $sql = "SELECT * FROM std_table WHERE std_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['edit']]);

    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Update student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['std_id'])) {

    $sql = "UPDATE students SET name = ? WHERE std_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['name'], $_POST['std_id']]);

    $sql = "SELECT c_id FROM students WHERE std_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['std_id']]);
    $c_id = $stmt->fetchColumn();

    $sql = "UPDATE course SET c_name = ? WHERE c_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['c_name'], $c_id]);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<h1>Student Enrollment</h1>
<form method="post">

    <input type="hidden" name="std_id"
    value="<?= htmlspecialchars($edit_student['std_id'] ?? '') ?>">

    <label>Student name:</label>

    <input type="text" name="name"
    value="<?= htmlspecialchars($edit_student['name'] ?? '') ?>">

    <label>Course:</label>

    <input type="text" name="c_name"
    value="<?= htmlspecialchars($edit_student['c_name'] ?? '') ?>">

    <button type="submit">
        <?= $edit_student ? 'Update' : 'Add' ?>
    </button>

</form>
<?php
	$sql = "SELECT * from std_table";
// Execute the SQL query
$result = $pdo	->query($sql);

   while ($row = $result->fetch(PDO::FETCH_ASSOC)) {

    echo "<br>ID: " . htmlspecialchars($row['std_id']);
    echo " - Name: " . htmlspecialchars($row['name']);
    echo " - Course: " . htmlspecialchars($row['c_name']);

    echo " <a href='index.php?edit=" . 
         htmlspecialchars($row['std_id']) . "'>Edit</a>";

    echo " <a href='index.php?delete=" . 
         htmlspecialchars($row['std_id']) . "'>Delete</a>";


    echo "<br>";
}

	if($_SERVER['REQUEST_METHOD']=='POST'){

	$sql = "INSERT INTO course (c_name) VALUES (?)";
  // Prepare the SQL query template
   $stmt = $pdo->prepare($sql);
  // Execute with values
  $stmt->execute([$_POST['c_name']]);

$c_id = $pdo->lastInsertID();

	$sql = "INSERT INTO students (name,c_id) VALUES (?,?)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Execute with values
  $stmt->execute([$_POST['name'],$c_id]);
  		echo "Added successfully";
  	}

  ?>


</body>
</html>
