<?php
require 'config.php';
requireAdminLogin();

// Status Update Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status_id'], $_POST['status'])) {
    $id = (int)$_POST['update_status_id'];
    $status = $_POST['status'];
    $allowedStatuses = ['New', 'Contacted', 'Closed'];

    if ($id > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = $conn->prepare("UPDATE contact_table SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: index.php");
    exit();
}

// Delete Handler
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM contact_table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: index.php");
    exit();
}

$contacts = [];
$res = $conn->query("SELECT * FROM contact_table ORDER BY id DESC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $contacts[] = $row;
    }
}

$newCount = count(array_filter($contacts, fn($r) => ($r['status'] ?? 'New') === 'New'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OriPole — Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">OriPole Admin Panel</span>
    <div class="d-flex align-items-center gap-3">
        <span class="text-white-50 small">Admin: <?= htmlspecialchars($_SESSION['oripole_admin_user']) ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-light">Logout</a>
    </div>
</nav>

<div class="container-fluid py-4 px-4">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">Total Inquiries</div>
                <div class="fs-3 fw-bold text-primary"><?= count($contacts) ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3">
                <div class="text-muted small">New (Pending)</div>
                <div class="fs-3 fw-bold text-warning"><?= $newCount ?></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-semibold">Contact Inquiries</h5>
            <input type="text" id="searchInput" class="form-control form-control-sm w-25" placeholder="Search name, email, phone...">
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>#ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Source Page</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="10" class="text-center py-4 text-muted">No records found yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($contacts as $row): ?>
                    <tr>
                        <td><?= (int)$row['id'] ?></td>
                        <td class="fw-semibold"><?= htmlspecialchars($row['full_name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['countryCode'] . ' ' . $row['phone_number']) ?></td>
                        <td><?= htmlspecialchars($row['subject'] ?? '-') ?></td>
                        <td style="max-width: 260px;"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($row['pagename']) ?></span></td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="update_status_id" value="<?= (int)$row['id'] ?>">
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm" style="width: 125px;">
                                    <option value="New" <?= $row['status'] === 'New' ? 'selected' : '' ?>>New</option>
                                    <option value="Contacted" <?= $row['status'] === 'Contacted' ? 'selected' : '' ?>>Contacted</option>
                                    <option value="Closed" <?= $row['status'] === 'Closed' ? 'selected' : '' ?>>Closed</option>
                                </select>
                            </form>
                        </td>
                        <td class="small text-muted"><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <a href="?delete_id=<?= (int)$row['id'] ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this inquiry?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>
</body>
</html>