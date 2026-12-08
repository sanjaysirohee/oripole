<?php
include_once('config.php');

if (isset($_SESSION['isloginur'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="OriPole Admin Login">
    <meta name="author" content="OriPole">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo BASE_URL; ?>img/Logo Oripole.png">
    <title>OriPole Admin Login</title>

    <!-- page css -->
    <link href="dist/css/pages/login-register-lock.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">
</head>

<body class="skin-default card-no-border">
    <section id="wrapper">
        <div class="login-register" style="background-image:url(assets/images/background/login-register.jpg);">
            <div class="login-box card">
                <div class="card-body">
                    <div class="text-center m-b-20">
                        <img src="<?php echo BASE_URL; ?>img/Logo Oripole.png" alt="OriPole" style="max-height: 56px; width: auto;" />
                    </div>

                    <form class="form-horizontal form-material" id="loginform" action="controller/auth.php" method="post">
                        <?php if (isset($_SESSION['Not_match'])) { ?>
                            <div class="alert alert-danger alert-dismissible" id="success_alert" style="color: white; background: #a01818;">
                                <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                <strong>Username and Password do not match. Please try again!</strong>
                            </div>
                            <?php unset($_SESSION['Not_match']); ?>
                        <?php } ?>

                        <h3 class="text-center m-b-20">Sign In</h3>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="text" required="" placeholder="Username" name="user_name">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-xs-12">
                                <input class="form-control" type="password" required="" placeholder="Password" name="password">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <div class="d-flex no-block align-items-center">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Remember me</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group text-center">
                            <div class="col-xs-12 p-b-20">
                                <button class="btn btn-block btn-lg btn-info btn-rounded" type="submit" name="btn_login">Log In</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script src="assets/node_modules/jquery/jquery-3.2.1.min.js"></script>
    <script src="assets/node_modules/popper/popper.min.js"></script>
    <script src="assets/node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
    <script type="text/javascript">
        $(function () {
            $(".preloader").fadeOut();
            $('[data-toggle="tooltip"]').tooltip();
        });
        $("#success_alert").fadeTo(2000, 1000).slideUp(1000, function () {
            $("#success_alert").slideUp(1000);
        });
    </script>
</body>

</html>