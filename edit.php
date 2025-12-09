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

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = trim($_POST['matric_no'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $level = (int)($_POST['level'] ?? 0);

    if ($matric_no === '') $errors[] = "Matric number required";
    if ($first_name === '') $errors[] = "First name required";
    if ($last_name === '') $errors[] = "Last name required";

    if (empty($errors)) {
        $sql = "UPDATE students SET matric_no=:matric_no, first_name=:first_name, last_name=:last_name, other_name=:other_name,
                email=:email, phone=:phone, date_of_birth=:dob, gender=:gender, faculty=:faculty, department=:department,
                program=:program, level=:level, address=:address, entry_year=:entry_year WHERE student_id=:id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':matric_no' => $matric_no,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':other_name' => trim($_POST['other_name'] ?? ''),
                ':email' => $email,
                ':phone' => $phone,
                ':dob' => $_POST['date_of_birth'] ?: null,
                ':gender' => $_POST['gender'] ?? 'Male',
                ':faculty' => $_POST['faculty'] ?? '',
                ':department' => $_POST['department'] ?? '',
                ':program' => $program,
                ':level' => $level ?: null,
                ':address' => $_POST['address'] ?? '',
                ':entry_year' => $_POST['entry_year'] ?: null,
                ':id' => $id
            ]);
            echo "<div class='notice success'>Student updated successfully. <a href='view.php?id=$id'>View</a></div>";
            // reload data
            $stmt2 = $pdo->prepare("SELECT * FROM students WHERE student_id=:id LIMIT 1");
            $stmt2->execute([':id' => $id]);
            $s = $stmt2->fetch();
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $errors[] = "Another student uses that matric number.";
            } else {
                $errors[] = "DB error: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}
?>

<h2>Edit Student</h2>

<?php if ($errors): ?>
  <div class="notice error"><ul><?php foreach ($errors as $err) echo "<li>".htmlspecialchars($err)."</li>"; ?></ul></div>
<?php endif; ?>

<form method="post" class="form">
  <label>Matric No:<input type="text" name="matric_no" required value="<?=htmlspecialchars($s['matric_no'])?>"></label>
  <label>First Name:<input type="text" name="first_name" required value="<?=htmlspecialchars($s['first_name'])?>"></label>
  <label>Last Name:<input type="text" name="last_name" required value="<?=htmlspecialchars($s['last_name'])?>"></label>
  <label>Other Name:<input type="text" name="other_name" value="<?=htmlspecialchars($s['other_name'])?>"></label>
  <label>Email:<input type="email" name="email" value="<?=htmlspecialchars($s['email'])?>"></label>
  <label>Phone:<input type="text" name="phone" value="<?=htmlspecialchars($s['phone'])?>"></label>
  <label>Date of Birth:<input type="date" name="date_of_birth" value="<?=htmlspecialchars($s['date_of_birth'])?>"></label>
  <label>Gender:
    <select name="gender">
      <option <?= ($s['gender']=='Male')? 'selected':'' ?>>Male</option>
      <option <?= ($s['gender']=='Female')? 'selected':'' ?>>Female</option>
      <option <?= ($s['gender']=='Other')? 'selected':'' ?>>Other</option>
    </select>
  </label>
  <label>Faculty:<input type="text" name="faculty" value="<?=htmlspecialchars($s['faculty'])?>"></label>
  <label>Department:<input type="text" name="department" value="<?=htmlspecialchars($s['department'])?>"></label>
  <label>Program:<input type="text" name="program" value="<?=htmlspecialchars($s['program'])?>"></label>
  <label>Level:<input type="number" name="level" value="<?=htmlspecialchars($s['level'])?>"></label>
  <label>Entry Year:<input type="number" name="entry_year" value="<?=htmlspecialchars($s['entry_year'])?>"></label>
  <label>Address:<textarea name="address"><?=htmlspecialchars($s['address'])?></textarea></label>

  <button type="submit">Save Changes</button>
</form>

<p><a href="view.php?id=<?= $s['student_id'] ?>">Cancel</a></p>

<?php require 'footer.php'; ?>
