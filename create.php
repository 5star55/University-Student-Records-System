<?php
require_once 'db.php';
require 'header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect + simple validation
    $matric_no = trim($_POST['matric_no'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $program = trim($_POST['program'] ?? '');
    $level = (int)($_POST['level'] ?? 0);
    $department = trim($_POST['department'] ?? '');
    $faculty = trim($_POST['faculty'] ?? '');
    $dob = $_POST['date_of_birth'] ?? null;
    $gender = $_POST['gender'] ?? 'Male';
    $address = trim($_POST['address'] ?? '');
    $entry_year = $_POST['entry_year'] ?? null;

    if ($matric_no === '') $errors[] = "Matriculation number is required.";
    if ($first_name === '') $errors[] = "First name is required.";
    if ($last_name === '') $errors[] = "Last name is required.";

    if (empty($errors)) {
        // insert
        $sql = "INSERT INTO students (matric_no, first_name, last_name, other_name, email, phone, date_of_birth, gender, faculty, department, program, level, address, entry_year)
                VALUES (:matric_no, :first_name, :last_name, :other_name, :email, :phone, :dob, :gender, :faculty, :department, :program, :level, :address, :entry_year)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                ':matric_no' => $matric_no,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':other_name' => trim($_POST['other_name'] ?? ''),
                ':email' => $email,
                ':phone' => $phone,
                ':dob' => $dob ?: null,
                ':gender' => $gender,
                ':faculty' => $faculty,
                ':department' => $department,
                ':program' => $program,
                ':level' => $level ?: null,
                ':address' => $address,
                ':entry_year' => $entry_year ?: null
            ]);
            echo "<div class='notice success'>Student added successfully. <a href='index.php'>Back to list</a></div>";
        } catch (PDOException $e) {
            // handle unique matric_no collisions etc.
            if ($e->errorInfo[1] == 1062) {
                $errors[] = "A student with that matric number already exists.";
            } else {
                $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
            }
        }
    }
}
?>

<h2>Add New Student</h2>

<?php if ($errors): ?>
  <div class="notice error">
    <ul>
    <?php foreach ($errors as $err): ?>
      <li><?= htmlspecialchars($err) ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" class="form">
  <label>Matric No:<input type="text" name="matric_no" required value="<?=htmlspecialchars($_POST['matric_no'] ?? '')?>"></label>
  <label>First Name:<input type="text" name="first_name" required value="<?=htmlspecialchars($_POST['first_name'] ?? '')?>"></label>
  <label>Last Name:<input type="text" name="last_name" required value="<?=htmlspecialchars($_POST['last_name'] ?? '')?>"></label>
  <label>Other Name:<input type="text" name="other_name" value="<?=htmlspecialchars($_POST['other_name'] ?? '')?>"></label>
  <label>Email:<input type="email" name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
  <label>Phone:<input type="text" name="phone" value="<?=htmlspecialchars($_POST['phone'] ?? '')?>"></label>
  <label>Date of Birth:<input type="date" name="date_of_birth" value="<?=htmlspecialchars($_POST['date_of_birth'] ?? '')?>"></label>
  <label>Gender:
    <select name="gender">
      <option <?= (($_POST['gender'] ?? '')=='Male')? 'selected':'' ?>>Male</option>
      <option <?= (($_POST['gender'] ?? '')=='Female')? 'selected':'' ?>>Female</option>
      <option <?= (($_POST['gender'] ?? '')=='Other')? 'selected':'' ?>>Other</option>
    </select>
  </label>
  <label>Faculty:<input type="text" name="faculty" value="<?=htmlspecialchars($_POST['faculty'] ?? '')?>"></label>
  <label>Department:<input type="text" name="department" value="<?=htmlspecialchars($_POST['department'] ?? '')?>"></label>
  <label>Program:<input type="text" name="program" value="<?=htmlspecialchars($_POST['program'] ?? '')?>"></label>
  <label>Level:<input type="number" name="level" value="<?=htmlspecialchars($_POST['level'] ?? '')?>"></label>
  <label>Entry Year:<input type="number" min="1900" max="2100" name="entry_year" value="<?=htmlspecialchars($_POST['entry_year'] ?? '')?>"></label>
  <label>Address:<textarea name="address"><?=htmlspecialchars($_POST['address'] ?? '')?></textarea></label>

  <button type="submit">Add Student</button>
</form>

<?php require 'footer.php'; ?>
