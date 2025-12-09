<?php
require_once 'db.php';
require 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo "<div class='notice error'>No student specified. <a href='index.php'>Back</a></div>";
    require 'footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$s = $stmt->fetch();

if (!$s) {
    echo "<div class='notice error'>Student not found. <a href='index.php'>Back</a></div>";
    require 'footer.php';
    exit;
}
?>

<h2>Student Details</h2>

<table class="detail">
  <tr><th>Matric No</th><td><?= htmlspecialchars($s['matric_no']) ?></td></tr>
  <tr><th>Name</th><td><?= htmlspecialchars($s['last_name'].' '.$s['first_name'].' '.$s['other_name']) ?></td></tr>
  <tr><th>Email</th><td><?= htmlspecialchars($s['email']) ?></td></tr>
  <tr><th>Phone</th><td><?= htmlspecialchars($s['phone']) ?></td></tr>
  <tr><th>DOB</th><td><?= htmlspecialchars($s['date_of_birth']) ?></td></tr>
  <tr><th>Gender</th><td><?= htmlspecialchars($s['gender']) ?></td></tr>
  <tr><th>Faculty</th><td><?= htmlspecialchars($s['faculty']) ?></td></tr>
  <tr><th>Department</th><td><?= htmlspecialchars($s['department']) ?></td></tr>
  <tr><th>Program</th><td><?= htmlspecialchars($s['program']) ?></td></tr>
  <tr><th>Level</th><td><?= htmlspecialchars($s['level']) ?></td></tr>
  <tr><th>Entry Year</th><td><?= htmlspecialchars($s['entry_year']) ?></td></tr>
  <tr><th>Address</th><td><?= nl2br(htmlspecialchars($s['address'])) ?></td></tr>
  <tr><th>Created</th><td><?= htmlspecialchars($s['created_at']) ?></td></tr>
  <tr><th>Updated</th><td><?= htmlspecialchars($s['updated_at']) ?></td></tr>
</table>

<p>
  <a href="edit.php?id=<?= $s['student_id'] ?>">Edit</a> |
  <a href="delete.php?id=<?= $s['student_id'] ?>" onclick="return confirm('Delete this student?')">Delete</a> |
  <a href="index.php">Back to List</a>
</p>

<?php require 'footer.php'; ?>
