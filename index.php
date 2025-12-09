<?php
require_once 'db.php';
require 'header.php';


$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$params = [];
$sql = "SELECT * FROM students";

if ($q !== '') {
    $sql .= " WHERE matric_no LIKE :q OR first_name LIKE :q OR last_name LIKE :q OR email LIKE :q";
    $params[':q'] = "%$q%";
}
$sql .= " ORDER BY last_name, first_name LIMIT 500";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$students = $stmt->fetchAll();
?>

<h2>Student List</h2>

<form method="get" class="search-form">
  <input type="text" name="q" placeholder="Search name, matric no, email..." value="<?=htmlspecialchars($q)?>">
  <button type="submit">Search</button>
  <a href="index.php">Reset</a>
</form>

<table class="table">
  <thead>
    <tr>
      <th>#</th>
      <th>Matric No</th>
      <th>Name</th>
      <th>Program</th>
      <th>Level</th>
      <th>Contact</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php if ($students): foreach ($students as $s): ?>
    <tr>
      <td><?= $s['student_id'] ?></td>
      <td><?= htmlspecialchars($s['matric_no']) ?></td>
      <td><?= htmlspecialchars($s['last_name'] . ' ' . $s['first_name']) ?></td>
      <td><?= htmlspecialchars($s['program']) ?></td>
      <td><?= htmlspecialchars($s['level']) ?></td>
      <td><?= htmlspecialchars($s['phone']) ?></td>
      <td>
        <a href="view.php?id=<?= $s['student_id'] ?>">View</a> |
        <a href="edit.php?id=<?= $s['student_id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $s['student_id'] ?>" onclick="return confirm('Delete this record?')">Delete</a>
      </td>
    </tr>
  <?php endforeach; else: ?>
    <tr><td colspan="7">No students found.</td></tr>
  <?php endif; ?>
  </tbody>
</table>

<?php require 'footer.php'; ?>
