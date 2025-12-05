<?php
require '../config/db.php';
include '../includes/header.php';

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
        $stmt = $pdo->prepare("INSERT INTO patients (name, dob, join_date, phone, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $dob, $join_date, $phone, $address]);
        echo "<div class='alert alert-success'>Patient added successfully.</div>";
    }
}
?>

<div class="card p-4 shadow">
  <h4>Add Patient</h4>
  <form method="post">
    <div class="mb-2">
      <input name="name" class="form-control" placeholder="Name" required>
    </div>
    <div class="mb-2">
      <label class="form-label small">DOB</label>
      <input name="dob" type="date" class="form-control" required>
    </div>
    <div class="mb-2">
      <label class="form-label small">Join Date</label>
      <input name="join_date" type="date" class="form-control" required>
    </div>
    <div class="mb-2">
      <input name="phone" class="form-control" placeholder="Phone">
    </div>
    <div class="mb-2">
      <textarea name="address" class="form-control" placeholder="Address"></textarea>
    </div>
    <button class="btn btn-primary">Add Patient</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
