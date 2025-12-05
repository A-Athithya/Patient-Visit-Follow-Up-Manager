<?php
require '../config/db.php';
include '../includes/header.php';

$search = $_GET['search'] ?? '';
$params = [];
$where = "";

if ($search !== "") {
    $where = "WHERE p.name LIKE ? OR p.phone LIKE ?";
    $params = ["%$search%", "%$search%"];
}

$limit = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$total = $pdo->prepare("SELECT COUNT(*) FROM patients p $where");
$total->execute($params);
$totalRows = $total->fetchColumn();
$totalPages = ceil($totalRows / $limit);

$sql = "
SELECT p.patient_id, p.name, p.dob, p.join_date,
TIMESTAMPDIFF(YEAR,p.dob,CURDATE()) AS age_years,
CONCAT(
  TIMESTAMPDIFF(YEAR,p.dob,CURDATE()),'y ',
  MOD(TIMESTAMPDIFF(MONTH,p.dob,CURDATE()),12),'m'
) AS age_ym,
YEAR(p.join_date) AS jy, MONTH(p.join_date) AS jm, DAY(p.join_date) AS jd,
IFNULL(v.cnt,0) AS total_visits
FROM patients p
LEFT JOIN (SELECT patient_id, COUNT(*) cnt FROM visits GROUP BY patient_id) v
ON v.patient_id = p.patient_id
$where
ORDER BY p.name
LIMIT $limit OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="card shadow p-3 fixed-height">

    <div class="d-flex justify-content-between mb-3">
        <h4>Patients</h4>
        <a href="add.php" class="btn btn-success">Add Patient</a>
    </div>

    <form method="get" class="d-flex mb-3">
        <input class="form-control me-2" name="search"
               value="<?= htmlspecialchars($search) ?>"
               placeholder="Search name/phone">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="table-area">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>DOB</th>
                    <th>Age</th>
                    <th>Age YM</th>
                    <th>Join Date</th>
                    <th>Visits</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= $r['dob'] ?></td>
                    <td><?= $r['age_years'] ?></td>
                    <td><?= $r['age_ym'] ?></td>
                    <td><?= $r['jy'].'-'.$r['jm'].'-'.$r['jd'] ?></td>
                    <td><?= $r['total_visits'] ?></td>
                    <td>
                        <a class="btn btn-sm btn-primary" href="view.php?id=<?= $r['patient_id'] ?>">View</a>
                        <a class="btn btn-sm btn-warning" href="edit.php?id=<?= $r['patient_id'] ?>">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="inner-pagination">
        <ul class="pagination justify-content-center m-0">
            <?php for($i=1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $page==$i?'active':'' ?>">
                <a class="page-link"
                   href="?page=<?= $i ?>&search=<?= htmlspecialchars($search) ?>">
                   <?= $i ?>
                </a>
            </li>
            <?php endfor; ?>
        </ul>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
