<?php
include_once('header.php');

// Delete Career Inquiry Handler
if (isset($_GET['del_career_id']) && !empty($_SESSION['isloginur'])) {
    $del_id = intval($_GET['del_career_id']);
    $del_q  = mysqli_query($con, "DELETE FROM career_table WHERE id = '$del_id'");
    if ($del_q) {
        $_SESSION['del_location'] = 'Career Inquiry Deleted Successfully.';
        echo "<script>window.location.href='career-queries.php';</script>";
        exit();
    }
}
?>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">Career Queries</h4>
            </div>
            <div class="col-md-7 align-self-center text-right">
                <div class="d-flex justify-content-end align-items-center">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">Career Queries</li>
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

                        <h4 class="card-title">Manage Queries</h4>
                        <div class="table-responsive m-t-40">
                            <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Candidate Name</th>
                                        <th>Country Code</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Profile</th>
                                        <th>Resume</th>
                                        <th>Download Resume</th>
                                        <th>Date Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $fetch_career = mysqli_query($con, "SELECT * FROM career_table ORDER BY id DESC");
                                    $i = 1;
                                    while ($res = mysqli_fetch_array($fetch_career)) {
                                        $cc       = ltrim($res['country_code'] ?? '91', '+');
                                        $resume   = $res['resume'] ?? '';
                                        $filePath = "../" . ltrim($resume, '/');
                                    ?>
                                        <tr>
                                            <td><?= $i++; ?></td>
                                            <td><?= htmlspecialchars($res['full_name'] ?? ''); ?></td>
                                            <td>+<?= htmlspecialchars($cc); ?></td>
                                            <td><?= htmlspecialchars($res['phone_number'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($res['email'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($res['profile'] ?? ''); ?></td>
                                            <td><?= htmlspecialchars($resume); ?></td>
                                            <td>
                                                <?php if (!empty($resume) && file_exists($filePath)) { ?>
                                                    <a href="<?= htmlspecialchars($filePath); ?>" download class="btn btn-primary btn-sm">
                                                        Download Resume
                                                    </a>
                                                <?php } else { ?>
                                                    <span class="text-danger">No File</span>
                                                <?php } ?>
                                            </td>
                                            <td><?= htmlspecialchars($res['date_time'] ?? ''); ?></td>
                                            <td>
                                                <a href="javascript:void(0)"
                                                   onclick="warning('career-queries.php?del_career_id=<?= intval($res['id']); ?>', 'Are you sure you want to delete this career application?')"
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