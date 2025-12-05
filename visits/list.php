<?php
require '../config/db.php';
include '../includes/header.php';

$search = $_GET['search'] ?? '';
$where = "";
$params = [];

if ($search !== "") {
    $where = "WHERE p.name LIKE ?";
    $params = ["%$search%"];
}

$limit = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

$total = $pdo->prepare("SELECT COUNT(*) FROM visits v JOIN patients p ON p.patient_id=v.patient_id $where");
$total->execute($params);
$totalPages = ceil($total->fetchColumn() / $limit);

$sql = "
SELECT p.name, v.visit_date,
DATEDIFF(CURDATE(), v.visit_date) AS days,
v.follow_up_due,
CASE WHEN v.follow_up_due<CURDATE() THEN 'OVERDUE' ELSE 'OK' END st,
CASE WHEN v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)
     THEN 'UPCOMING' END up
FROM visits v
JOIN patients p ON p.patient_id=v.patient_id
$where
ORDER BY v.visit_date DESC
LIMIT $limit OFFSET $offset
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="card shadow p-3 fixed-height">

    <div class="d-flex justify-content-between mb-3">
        <h4>Visits</h4>
        <a href="add.php" class="btn btn-success">Add Visit</a>
    </div>

    <form method="get" class="d-flex mb-3">
        <input name="search" class="form-control me-2"
               value="<?= htmlspecialchars($search) ?>"
               placeholder="Search patient name">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="table-area">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Visit</th>
                    <th>Days</th>
                    <th>Follow-up</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= $r['visit_date'] ?></td>
                    <td><?= $r['days'] ?></td>
                    <td><?= $r['follow_up_due'] ?></td>
                    <td><?= $r['st'] ?> <?= $r['up']?"/ UPCOMING":"" ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

    <div class="inner-pagination">
        <ul class="pagination justify-content-center m-0">
            <?php for($i=1; $i<= $totalPages; $i++): ?>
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
