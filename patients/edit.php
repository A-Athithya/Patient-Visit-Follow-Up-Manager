<?php
require '../config/db.php';
include '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
$p->execute([$id]);
$patient = $p->fetch();

if (!$patient) {
    echo "<div class='alert alert-danger'>Patient not found.</div>";
    include '../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $join_date = $_POST['join_date'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';

    $check = $pdo->prepare("SELECT ? <= CURDATE()");
    $check->execute([$dob]);
    if (!$check->fetchColumn()) {
        echo "<div class='alert alert-danger'>DOB cannot be in the future.</div>";
    } else {
        $stmt = $pdo->prepare("UPDATE patients SET name=?, dob=?, join_date=?, phone=?, address=? WHERE patient_id = ?");
        $stmt->execute([$name, $dob, $join_date, $phone, $address, $id]);
        echo "<div class='alert alert-success'>Patient updated.</div>";
        $p = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
        $p->execute([$id]);
        $patient = $p->fetch();
    }
}
?>

<div class="card p-4 shadow">
  <h4>Edit Patient</h4>
  <form method="post">
    <div class="mb-2">
      <input name="name" class="form-control" value="<?= htmlspecialchars($patient['name']) ?>" required>
    </div>
    <div class="mb-2">
      <label class="form-label small">DOB</label>
      <input name="dob" type="date" class="form-control" value="<?= $patient['dob'] ?>" required>
    </div>
    <div class="mb-2">
      <label class="form-label small">Join Date</label>
      <input name="join_date" type="date" class="form-control" value="<?= $patient['join_date'] ?>" required>
    </div>
    <div class="mb-2">
      <input name="phone" class="form-control" value="<?= htmlspecialchars($patient['phone']) ?>">
    </div>
    <div class="mb-2">
      <textarea name="address" class="form-control"><?= htmlspecialchars($patient['address']) ?></textarea>
    </div>
    <button class="btn btn-primary">Update</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
