<?php
require '../config/db.php';
include '../includes/header.php';

$patients = $pdo->query("SELECT patient_id, name FROM patients ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = (int)$_POST['patient_id'];
    $visit_date = $_POST['visit_date'];
    $consultation_fee = $_POST['consultation_fee'] ?: 0;
    $lab_fee = $_POST['lab_fee'] ?: 0;

    $check = $pdo->prepare("SELECT ? <= CURDATE()");
    $check->execute([$visit_date]);
    if (!$check->fetchColumn()) {
        echo "<div class='alert alert-danger'>Visit date cannot be in the future.</div>";
    } else {
        $stmt = $pdo->prepare("INSERT INTO visits (patient_id, visit_date, consultation_fee, lab_fee, follow_up_due) VALUES (?, ?, ?, ?, DATE_ADD(?, INTERVAL 7 DAY))");
        $stmt->execute([$patient_id, $visit_date, $consultation_fee, $lab_fee, $visit_date]);
        echo "<div class='alert alert-success'>Visit added.</div>";
    }
}
?>

<div class="card p-4 shadow">
  <h4>Add Visit</h4>
  <form method="post">
    <div class="mb-2">
      <select name="patient_id" class="form-select" required>
        <?php foreach ($patients as $p): ?>
          <option value="<?= $p['patient_id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2">
      <label class="form-label small">Visit Date</label>
      <input name="visit_date" type="date" class="form-control" required>
    </div>
    <div class="mb-2">
      <input name="consultation_fee" class="form-control" placeholder="Consultation Fee">
    </div>
    <div class="mb-2">
      <input name="lab_fee" class="form-control" placeholder="Lab Fee">
    </div>
    <button class="btn btn-primary">Add Visit</button>
  </form>
</div>

<?php include '../includes/footer.php'; ?>
