<?php
include_once('header.php');

// Delete Contact Inquiry Handler
if (isset($_GET['del_contact_id']) && !empty($_SESSION['isloginur'])) {
    $del_id = intval($_GET['del_contact_id']);
    $del_q  = mysqli_query($con, "DELETE FROM contact_table WHERE id = '$del_id'");
    if ($del_q) {
        $_SESSION['del_location'] = 'Contact Inquiry Deleted Successfully.';
        echo "<script>window.location.href='contact-queries.php';</script>";
        exit();
    }
}
?>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">List Contact</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">List Contact</li>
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

                        <h4 class="card-title">Manage Contact</h4>
                        <div class="table-responsive m-t-40">
                            <table id="queryTable" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Customer Name</th>
                                        <th>Country Code</th>
                                        <th>Phone Number</th>
                                        <th>Email Id</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Page Name</th>
                                        <th>Page URL</th>
                                        <th>Submission Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $fetch_contact = mysqli_query($con, "SELECT * FROM contact_table ORDER BY id DESC");
                                    $i = 1;
                                    while ($res = mysqli_fetch_array($fetch_contact)) {
                                        $cc = ltrim($res['countryCode'] ?? '91', '+');
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= htmlspecialchars($res['full_name'] ?? ''); ?></td>
                                            <td>+<?= htmlspecialchars($cc); ?></td>
                                            <td><?= htmlspecialchars($res['phone_number'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($res['email'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($res['subject'] ?? ''); ?></td>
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
                                                   onclick="warning('contact-queries.php?del_contact_id=<?= intval($res['id']); ?>', 'Are you sure you want to delete this inquiry?')"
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