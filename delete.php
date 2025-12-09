<?php
require_once 'db.php';
require 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo "<div class='notice error'>No student specified. <a href='index.php'>Back</a></div>";
    require 'footer.php';
    exit;
}

// Optionally show confirmation (we used confirm() from links). Here we'll delete directly if accessed.
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['confirm'])) {
    $stmt = $pdo->prepare("DELETE FROM students WHERE student_id = :id");
    $stmt->execute([':id' => $id]);
    echo "<div class='notice success'>Student deleted. <a href='index.php'>Back to list</a></div>";
    require 'footer.php';
    exit;
}

// Fetch student name to show
$stmt = $pdo->prepare("SELECT first_name,last_name,matric_no FROM students WHERE student_id=:id LIMIT 1");
$stmt->execute([':id' => $id]);
$s = $stmt->fetch();
if (!$s) {
    echo "<div class='notice error'>Student not found. <a href='index.php'>Back</a></div>";
    require 'footer.php';
    exit;
}
?>

<h2>Delete Student</h2>
<p>Are you sure you want to delete <?=htmlspecialchars($s['last_name'].' '.$s['first_name'].' ('.$s['matric_no'].')')?>?</p>

<form method="post">
  <button type="submit">Yes, delete</button>
  <a href="view.php?id=<?= $id ?>">Cancel</a>
</form>

<?php require 'footer.php'; ?>
