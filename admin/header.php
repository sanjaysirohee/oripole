<?php
include_once('config.php');
include_once('database/connectdb.php');

if (!isset($_SESSION['isloginur'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="OriPole Admin Panel">
    <meta name="author" content="OriPole">

    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>img/Logo Oripole.png">
    <title>OriPole — Admin Dashboard</title>

    <link href="assets/node_modules/morrisjs/morris.css" rel="stylesheet">
    <link href="assets/node_modules/toast-master/css/jquery.toast.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css">
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link href="dist/css/pages/dashboard1.css" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
    <link href="assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="assets/node_modules/summernote/dist/summernote-bs4.css">

    <style>
        .skin-megna .topbar .top-navbar .navbar-header .navbar-brand .light-logo {
            width: 86%;
        }

        .topbar .top-navbar .navbar-header .navbar-brand {
            background: #fff;
            padding-left: 10px;
            display: flex;
            align-items: center;
            height: 70px;
        }

        .topbar .top-navbar .navbar-header {
            padding-left: 0 !important;
        }
    </style>
<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48x48.png">
<link rel="shortcut icon" type="image/png" href="/favicon-48x48.png">
</head>

<body class="skin-megna fixed-layout">

    <div id="main-wrapper">

        <header class="topbar">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header">
                    <a class="navbar-brand" href="<?php echo BASE_URL; ?>" target="_blank" style="width: 100%; height: 70px; display: flex; align-items: center; justify-content: center;">
                        <img src="<?php echo BASE_URL; ?>img/Logo Oripole.png" alt="OriPole" style="max-height: 52px; width: auto; object-fit: contain;" />
                    </a>
                </div>

                <div class="navbar-collapse">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item">
                            <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)">
                                <i class="ti-menu"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link sidebartoggler d-none d-lg-block d-md-block waves-effect waves-dark" href="javascript:void(0)">
                                <i class="icon-menu"></i>
                            </a>
                        </li>
                    </ul>

                    <ul class="navbar-nav my-lg-0">
                        <li class="nav-item dropdown u-pro">
                            <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="images/users/1.png" alt="user" class="">
                                <span class="hidden-md-down">Admin &nbsp;<i class="fa fa-angle-down"></i></span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right animated flipInY">
                                <a href="logout.php" class="dropdown-item"><i class="fa fa-power-off"></i> Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="left-sidebar">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav">
                        <li>
                            <a class="waves-effect waves-dark" href="index.php">
                                <i class="fas fa-tachometer-alt"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
                                <i class="fas fa-envelope"></i>
                                <span class="hide-menu">Queries</span>
                            </a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="contact-queries.php">List Contact</a></li>
                                <li><a href="quote-queries.php">List Quote</a></li>
                                <li><a href="career-queries.php">List Career</a></li>
                                <li><a href="subscriber-queries.php">List Subscriber</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <script>
            if (typeof $ !== 'undefined' && $("#success_alert").length) {
                $("#success_alert").fadeTo(2000, 1000).slideUp(1000, function () {
                    $("#success_alert").slideUp(1000);
                });
            }

            function warning(x, y) {
                if (confirm(y)) {
                    window.location.href = x;
                }
            }
        </script>
