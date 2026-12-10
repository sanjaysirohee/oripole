<?php
include_once('header.php');

// Auto-create quote_requests table if it doesn't exist yet
mysqli_query($con, "CREATE TABLE IF NOT EXISTS quote_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    countryCode VARCHAR(15) NOT NULL DEFAULT '+91',
    phone_number VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject TEXT NOT NULL,
    message TEXT NOT NULL,
    pagename VARCHAR(255) DEFAULT '',
    pageurl VARCHAR(500) DEFAULT '',
    submitTime DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Delete Quote Request Handler
if (isset($_GET['del_quote_id']) && !empty($_SESSION['isloginur'])) {
    $del_id = intval($_GET['del_quote_id']);
    $del_q  = mysqli_query($con, "DELETE FROM quote_requests WHERE id = '$del_id'");
    if ($del_q) {
        $_SESSION['del_location'] = 'Quote Request Deleted Successfully.';
        echo "<script>window.location.href='quote-queries.php';</script>";
        exit();
    }
}
?>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">List Quote</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">List Quote</li>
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

                        <h4 class="card-title">Manage Quote Requests</h4>
                        <div class="table-responsive m-t-40">
                            <table id="queryTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Customer Name</th>
                                        <th>Country Code</th>
                                        <th>Phone Number</th>
                                        <th>Email Id</th>
                                        <th>Services Required</th>
                                        <th>Project Scope &amp; Budget</th>
                                        <th>Page Name</th>
                                        <th>Page URL</th>
                                        <th>Submission Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $fetch_quote = mysqli_query($con, "SELECT * FROM quote_requests ORDER BY id DESC");
                                    $i = 1;
                                    while ($res = mysqli_fetch_array($fetch_quote)) {
                                        $cc = ltrim($res['countryCode'] ?? '91', '+');
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= htmlspecialchars($res['full_name'] ?? ''); ?></td>
                                            <td>+<?= htmlspecialchars($cc); ?></td>
                                            <td><?= htmlspecialchars($res['phone_number'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($res['email'] ?? ''); ?></td>
                                            <td style="white-space: normal; min-width: 200px;"><?= htmlspecialchars($res['subject'] ?? ''); ?></td>
                                            <td style="white-space: normal; min-width: 220px;"><?= nl2br(htmlspecialchars($res['message'] ?? '')); ?></td>
                                            <td><?= htmlspecialchars($res['pagename'] ?? ''); ?></td>
                                            <td>
                                                <?php if (!empty($res['pageurl'])) { ?>
                                                    <a href="<?= htmlspecialchars($res['pageurl']); ?>" target="_blank" rel="noopener">
                                                        <?= htmlspecialchars($res['pageurl']); ?>
                                                    </a>
                                                <?php } ?>
                                            </td>
                                            <td><?= htmlspecialchars($res['submitTime'] ?? ''); ?></td>
                                            <td>
                                                <a href="javascript:void(0)"
                                                   onclick="warning('quote-queries.php?del_quote_id=<?= intval($res['id']); ?>', 'Are you sure you want to delete this quote request?')"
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