<?php
include_once('header.php');

// Support both $con (used in subscriber-queries.php) and $conn (used in config.php)
$db = isset($con) && $con instanceof mysqli ? $con : (isset($conn) && $conn instanceof mysqli ? $conn : null);

// Ensure newsletter_subscribers table exists if DB is available
if ($db) {
    $db->query("CREATE TABLE IF NOT EXISTS newsletter_subscribers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        source_page VARCHAR(255) DEFAULT 'Website',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Delete Subscriber Handler (supports both newsletter_subscribers and subscribed_customer)
if (isset($_GET['del_sub_id']) && !empty($_SESSION['isloginur']) && $db) {
    $del_id = intval($_GET['del_sub_id']);
    $src    = ($_GET['src'] ?? 'old') === 'new' ? 'new' : 'old';
    $table  = ($src === 'new') ? 'newsletter_subscribers' : 'subscribed_customer';

    $stmt = $db->prepare("DELETE FROM `$table` WHERE id = ?");
    $del_ok = false;
    if ($stmt) {
        $stmt->bind_param("i", $del_id);
        $del_ok = $stmt->execute();
        $stmt->close();
    }

    if ($del_ok) {
        $_SESSION['del_location'] = 'Subscriber Deleted Successfully.';
        echo "<script>window.location.href='subscriber-queries.php';</script>";
        exit();
    }
}

$subscribers = [];

if ($db) {
    // 1. Fetch new newsletter subscribers from newsletter_subscribers
    $res_new = $db->query("SELECT id, email, source_page, created_at FROM newsletter_subscribers ORDER BY created_at DESC, id DESC");
    if ($res_new) {
        while ($row = $res_new->fetch_assoc()) {
            $subscribers[] = [
                'id'           => (int)$row['id'],
                'src'          => 'new',
                'email'        => $row['email'] ?? '',
                'subscribed_at'=> $row['created_at'] ?? '',
                'sort_ts'      => strtotime($row['created_at'] ?? '') ?: 0,
            ];
        }
    }

    // 2. Fetch existing subscribers from subscribed_customer
    $res_old = $db->query("SELECT * FROM subscribed_customer ORDER BY id DESC");
    if ($res_old) {
        while ($row = $res_old->fetch_assoc()) {
            $email_val = $row['email'] ?? '';
            $date_val  = $row['subscribed_at'] ?? ($row['created_at'] ?? '');
            if ($email_val !== '') {
                $subscribers[] = [
                    'id'           => (int)($row['id'] ?? 0),
                    'src'          => 'old',
                    'email'        => $email_val,
                    'subscribed_at'=> $date_val,
                    'sort_ts'      => strtotime($date_val) ?: 0,
                ];
            }
        }
    }

    // Show newest entries first
    usort($subscribers, function ($a, $b) {
        if ($b['sort_ts'] !== $a['sort_ts']) {
            return $b['sort_ts'] <=> $a['sort_ts'];
        }
        return $b['id'] <=> $a['id'];
    });
}
?>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">List Subscriber</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">List Subscriber</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <?php if (isset($_SESSION['del_location'])) { ?>
                            <div class="alert alert-success alert-dismissible" id="success_alert" style="color: white; background: green;">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong><?= htmlspecialchars($_SESSION['del_location']); ?></strong>
                            </div>
                            <?php unset($_SESSION['del_location']); ?>
                        <?php } ?>

                        <h4 class="card-title">Manage Subscribers</h4>
                        <div class="table-responsive m-t-40">
                            <table id="queryTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Email</th>
                                        <th>Subscribed At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    foreach ($subscribers as $res) {
                                        $del_url = "subscriber-queries.php?src=" . urlencode($res['src']) . "&del_sub_id=" . intval($res['id']);
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= htmlspecialchars($res['email']); ?></td>
                                            <td><?= htmlspecialchars($res['subscribed_at']); ?></td>
                                            <td>
                                                <a href="javascript:void(0)"
                                                   onclick="warning('<?= htmlspecialchars($del_url, ENT_QUOTES); ?>', 'Are you sure you want to delete this subscriber?')"
                                                   class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once('footer.php');
?>