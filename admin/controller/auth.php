<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once('../database/connectdb.php');

// 1. Admin Login
if (isset($_POST['btn_login'])) {
    $username = mysqli_real_escape_string($con, trim($_POST['user_name'] ?? ''));
    $rawPass  = trim($_POST['password'] ?? '');
    $password = md5($rawPass);

    if ($username !== '' && $rawPass !== '') {
        $query = mysqli_query($con, "SELECT * FROM tbl_admin WHERE user_name='" . $username . "' AND password='" . $password . "'") or die(mysqli_error($con));
        $res   = mysqli_fetch_array($query);

        if ($res) {
            $_SESSION['isloginur'] = $username;
            header('Location: ../index.php');
            exit();
        } else {
            $_SESSION['Not_match'] = 'Password Not Match';
            header('Location: ../login.php');
            exit();
        }
    } else {
        $_SESSION['Not_match'] = 'Password Not Match';
        header('Location: ../login.php');
        exit();
    }
}

$userSession = $_SESSION['isloginur'] ?? '';

// 2. Add Blog
if (isset($_POST['btn_add_blog']) && !empty($userSession)) {
    $blog_heading       = $con->real_escape_string($_POST['blog_heading'] ?? '');
    $blog_auther        = $con->real_escape_string($_POST['blog_auther'] ?? '');
    $blog_description   = $con->real_escape_string($_POST['blog_description'] ?? '');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $altTag             = $con->real_escape_string($_POST['altTag'] ?? '');
    $published          = $con->real_escape_string($_POST['is_published'] ?? '1');
    $popular            = $con->real_escape_string($_POST['is_popular'] ?? '0');

    $slug  = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug  = trim(preg_replace('/-+/', '-', $slug), '-');
    $today = date('Y-m-d');

    $errors     = [];
    $maxsize    = 90000;
    $acceptable = ['image/webp'];

    if (($_FILES['uploaded_file']['size'] >= $maxsize) || ($_FILES['uploaded_file']['size'] == 0)) {
        $errors[] = 'File too large. File must be less than 90 kb.';
    }
    if ((!in_array($_FILES['uploaded_file']['type'], $acceptable)) && (!empty($_FILES['uploaded_file']['type']))) {
        $errors[] = 'Invalid file type. Only webp types are accepted.';
    }
    if (($_FILES['uploaded_thumb_file']['size'] >= $maxsize) || ($_FILES['uploaded_thumb_file']['size'] == 0)) {
        $errors[] = 'Thumb file too large. File must be less than 90 kb.';
    }
    if ((!in_array($_FILES['uploaded_thumb_file']['type'], $acceptable)) && (!empty($_FILES['uploaded_thumb_file']['type']))) {
        $errors[] = 'Invalid thumb file type. Only webp types are accepted.';
    }

    $result = $con->query("SELECT * FROM tbl_blog WHERE slug = '$slug'");
    if ($result && $result->num_rows != 0) {
        $errors[] = 'This blog already exists.';
    }

    if (!empty($errors)) {
        $_SESSION['errors_blog'] = $errors[0];
        header('Location: ../add-blog.php');
        exit();
    }

    $img = $slug . '_' . rand(100, 10000) . '_' . $_FILES['uploaded_file']['name'];
    move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/blog/$img");

    $thumbimg = $slug . '_' . rand(100, 10000) . '_' . $_FILES['uploaded_thumb_file']['name'];
    move_uploaded_file($_FILES['uploaded_thumb_file']['tmp_name'], "../images/blog/thumb/$thumbimg");

    $query = mysqli_query($con, "INSERT INTO tbl_blog (blog_heading,blog_auther,blog_image,thumb_image,blog_description,date,slug,seo_title,seo_des,meta_keyword,ogtitle,ogdescription,ogimage,twittertitle,twitterdescription,twitterimage,canonical,ogimage_alt_tag,is_published,is_popular) VALUES ('$blog_heading','$blog_auther','$img','$thumbimg','$blog_description','$today','$slug','$seo_title','$seo_des','$meta_keyword','$ogtitle','$ogdescription','$ogimage','$twittertitle','$twitterdescription','$twitterimage','$canonical','$altTag','$published','$popular')");
    if ($query) {
        $_SESSION['add_blog'] = 'Blog Added Successfully..';
        header('Location: ../add-blog.php');
        exit();
    }
}

// 3. Delete Blog
if (isset($_GET['blog_id']) && !empty($userSession)) {
    $blog_id = intval($_GET['blog_id']);
    $query   = mysqli_query($con, "DELETE FROM tbl_blog WHERE blog_id='$blog_id'");
    if ($query) {
        $_SESSION['del_blog'] = 'Deleted Successfully..';
        header('Location: ../manage-blog.php');
        exit();
    }
}

// 4. Update Blog
if (isset($_POST['btn_update_blog']) && !empty($userSession)) {
    $update_id          = $con->real_escape_string($_POST['update_id'] ?? '');
    $blog_heading       = $con->real_escape_string($_POST['blog_heading'] ?? '');
    $blog_auther        = $con->real_escape_string($_POST['blog_auther'] ?? '');
    $blog_description   = $con->real_escape_string($_POST['blog_description'] ?? '');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $altTag             = $con->real_escape_string($_POST['altTag'] ?? '');
    $published          = $con->real_escape_string($_POST['is_published'] ?? '1');
    $popular            = $con->real_escape_string($_POST['is_popular'] ?? '0');

    $slug = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug = trim(preg_replace('/-+/', '-', $slug), '-');

    if (!empty($_FILES['uploaded_file']['name'])) {
        $img = $slug . '_' . rand(100, 10000) . '_' . $_FILES['uploaded_file']['name'];
        move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/blog/$img");
    } else {
        $img = $_POST['old_image'] ?? '';
    }

    if (!empty($_FILES['uploaded_thumb_file']['name'])) {
        $thumbimg = $slug . '_' . rand(100, 10000) . '_' . $_FILES['uploaded_thumb_file']['name'];
        move_uploaded_file($_FILES['uploaded_thumb_file']['tmp_name'], "../images/blog/thumb/$thumbimg");
    } else {
        $thumbimg = $_POST['old_thumb_image'] ?? '';
    }

    $query = mysqli_query($con, "UPDATE tbl_blog SET blog_heading='$blog_heading',blog_auther='$blog_auther',blog_image='$img',thumb_image='$thumbimg',blog_description='$blog_description',slug='$slug',seo_title='$seo_title',seo_des='$seo_des',meta_keyword='$meta_keyword',ogtitle='$ogtitle',ogdescription='$ogdescription',ogimage='$ogimage',twittertitle='$twittertitle',twitterdescription='$twitterdescription',twitterimage='$twitterimage',canonical='$canonical',ogimage_alt_tag='$altTag',is_published='$published',is_popular='$popular' WHERE blog_id='$update_id'");
    if ($query) {
        $_SESSION['update_blog'] = 'Blog Updated Successfully..';
        header('Location: ../manage-blog.php');
        exit();
    }
}

// 5. Add Location (tbl_location)
if (isset($_POST['btn_add_location']) && !empty($userSession)) {
    $name               = $con->real_escape_string($_POST['name'] ?? '');
    $description        = $con->real_escape_string($_POST['description'] ?? '');
    $status             = $con->real_escape_string($_POST['status'] ?? 'Active');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $city               = $con->real_escape_string($_POST['city'] ?? '');

    $slug = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug = trim(preg_replace('/-+/', '-', $slug), '-');

    $img = 'location_' . rand(100, 10000) . '_' . ($_FILES['uploaded_file']['name'] ?? '');
    if (!empty($_FILES['uploaded_file']['tmp_name'])) {
        move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/locations/$img");
    }

    $img1 = 'location_' . rand(100, 10000) . '_' . ($_FILES['uploaded_t_file']['name'] ?? '');
    if (!empty($_FILES['uploaded_t_file']['tmp_name'])) {
        move_uploaded_file($_FILES['uploaded_t_file']['tmp_name'], "../images/locations/$img1");
    }

    $query = mysqli_query($con, "INSERT INTO tbl_location (name,image,thumb_img,description,status,created_by,slug,seo_title,seo_des,meta_keyword,ogtitle,ogdescription,ogimage,twittertitle,twitterdescription,twitterimage,canonical,city_id) VALUES ('$name','$img','$img1','$description','$status','$userSession','$slug','$seo_title','$seo_des','$meta_keyword','$ogtitle','$ogdescription','$ogimage','$twittertitle','$twitterdescription','$twitterimage','$canonical','$city')");
    if ($query) {
        $_SESSION['add_location'] = 'Location Added Successfully..';
        header('Location: ../add-location.php');
        exit();
    }
}

// 6. Update Location (tbl_location)
if (isset($_POST['btn_update_loaction']) && !empty($userSession)) {
    $update_id          = $con->real_escape_string($_POST['update_id'] ?? '');
    $name               = $con->real_escape_string($_POST['name'] ?? '');
    $description        = $con->real_escape_string($_POST['description'] ?? '');
    $status             = $con->real_escape_string($_POST['status'] ?? 'Active');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $city               = $con->real_escape_string($_POST['city'] ?? '');

    $slug  = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug  = trim(preg_replace('/-+/', '-', $slug), '-');
    $today = date('Y-m-d H:i:s');

    if (!empty($_FILES['uploaded_file']['name'])) {
        $img = 'location_' . rand(100, 10000) . '_' . $_FILES['uploaded_file']['name'];
        move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/locations/$img");
    } else {
        $img = $_POST['old_image'] ?? '';
    }

    if (!empty($_FILES['uploaded_t_file']['name'])) {
        $img1 = 'location_' . rand(100, 10000) . '_' . $_FILES['uploaded_t_file']['name'];
        move_uploaded_file($_FILES['uploaded_t_file']['tmp_name'], "../images/locations/$img1");
    } else {
        $img1 = $_POST['old_thumb_image'] ?? '';
    }

    $query = mysqli_query($con, "UPDATE tbl_location SET name='$name',description='$description',status='$status',image='$img',thumb_img='$img1',updated_date='$today',updated_by='$userSession',slug='$slug',seo_title='$seo_title',seo_des='$seo_des',meta_keyword='$meta_keyword',ogtitle='$ogtitle',ogdescription='$ogdescription',ogimage='$ogimage',twittertitle='$twittertitle',twitterdescription='$twitterdescription',twitterimage='$twitterimage',canonical='$canonical',city_id='$city' WHERE id='$update_id'");
    if ($query) {
        $_SESSION['del_location'] = 'Location Updated Successfully..';
        header('Location: ../manage-locations.php');
        exit();
    }
}

// 7. Delete Location
if (isset($_GET['location_id']) && !empty($userSession)) {
    $location_id = intval($_GET['location_id']);
    $query       = mysqli_query($con, "DELETE FROM tbl_location WHERE id='$location_id'");
    if ($query) {
        $_SESSION['del_location'] = 'Deleted Successfully..';
        header('Location: ../manage-locations.php');
        exit();
    }
}

// 8. Add City (tbl_cities)
if (isset($_POST['btn_add_city']) && !empty($userSession)) {
    $name               = $con->real_escape_string($_POST['name'] ?? '');
    $status             = $con->real_escape_string($_POST['status'] ?? 'Active');
    $description        = $con->real_escape_string($_POST['description'] ?? '');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $position           = $con->real_escape_string($_POST['position'] ?? '0');

    $slug = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug = trim(preg_replace('/-+/', '-', $slug), '-');

    $img = 'city_' . rand(100, 10000) . '_' . ($_FILES['uploaded_file']['name'] ?? '');
    if (!empty($_FILES['uploaded_file']['tmp_name'])) {
        move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/cities/$img");
    }

    $img1 = 'city_' . rand(100, 10000) . '_' . ($_FILES['uploaded_t_file']['name'] ?? '');
    if (!empty($_FILES['uploaded_t_file']['tmp_name'])) {
        move_uploaded_file($_FILES['uploaded_t_file']['tmp_name'], "../images/cities/thumb/$img1");
    }

    $query = mysqli_query($con, "INSERT INTO tbl_cities (name,image,thumb_img,description,status,created_by,slug,seo_title,seo_des,meta_keyword,ogtitle,ogdescription,ogimage,twittertitle,twitterdescription,twitterimage,canonical,position) VALUES ('$name','$img','$img1','$description','$status','$userSession','$slug','$seo_title','$seo_des','$meta_keyword','$ogtitle','$ogdescription','$ogimage','$twittertitle','$twitterdescription','$twitterimage','$canonical','$position')");
    if ($query) {
        $_SESSION['add_city'] = 'City Added Successfully..';
        header('Location: ../add-city.php');
        exit();
    }
}

// 9. Update City (tbl_cities)
if (isset($_POST['btn_update_city']) && !empty($userSession)) {
    $update_id          = $con->real_escape_string($_POST['update_id'] ?? '');
    $name               = $con->real_escape_string($_POST['name'] ?? '');
    $status             = $con->real_escape_string($_POST['status'] ?? 'Active');
    $description        = $con->real_escape_string($_POST['description'] ?? '');
    $seo_title          = $con->real_escape_string($_POST['seo_title'] ?? '');
    $seo_des            = $con->real_escape_string($_POST['seo_des'] ?? '');
    $meta_keyword       = $con->real_escape_string($_POST['meta_keyword'] ?? '');
    $ogtitle            = $con->real_escape_string($_POST['ogtitle'] ?? '');
    $ogdescription      = $con->real_escape_string($_POST['ogdescription'] ?? '');
    $ogimage            = $con->real_escape_string($_POST['ogimage'] ?? '');
    $twittertitle       = $con->real_escape_string($_POST['twittertitle'] ?? '');
    $twitterdescription = $con->real_escape_string($_POST['twitterdescription'] ?? '');
    $twitterimage       = $con->real_escape_string($_POST['twitterimage'] ?? '');
    $canonical          = $con->real_escape_string($_POST['canonical'] ?? '');
    $blogUrl            = $con->real_escape_string($_POST['blogUrl'] ?? '');
    $position           = $con->real_escape_string($_POST['position'] ?? '0');

    $slug  = strtolower(str_replace(" ", "-", str_replace(str_split('\/:.()*?"<>!=_|$%^&*#{}[],+`~@'), '', $blogUrl)));
    $slug  = trim(preg_replace('/-+/', '-', $slug), '-');
    $today = date('Y-m-d H:i:s');

    if (!empty($_FILES['uploaded_file']['name'])) {
        $img = 'city_' . rand(100, 10000) . '_' . $_FILES['uploaded_file']['name'];
        move_uploaded_file($_FILES['uploaded_file']['tmp_name'], "../images/cities/$img");
    } else {
        $img = $_POST['old_image'] ?? '';
    }

    if (!empty($_FILES['uploaded_t_file']['name'])) {
        $img1 = 'city_' . rand(100, 10000) . '_' . $_FILES['uploaded_t_file']['name'];
        move_uploaded_file($_FILES['uploaded_t_file']['tmp_name'], "../images/cities/thumb/$img1");
    } else {
        $img1 = $_POST['old_thumb_image'] ?? '';
    }

    $query = mysqli_query($con, "UPDATE tbl_cities SET name='$name',description='$description',status='$status',image='$img',thumb_img='$img1',updated_date='$today',updated_by='$userSession',slug='$slug',seo_title='$seo_title',seo_des='$seo_des',meta_keyword='$meta_keyword',ogtitle='$ogtitle',ogdescription='$ogdescription',ogimage='$ogimage',twittertitle='$twittertitle',twitterdescription='$twitterdescription',twitterimage='$twitterimage',canonical='$canonical',position='$position' WHERE id='$update_id'");
    if ($query) {
        $_SESSION['del_location'] = 'Location Updated Successfully..';
        header('Location: ../manage-cities.php');
        exit();
    }
}

// 10. Delete City
if (isset($_GET['city_id']) && !empty($userSession)) {
    $city_id = intval($_GET['city_id']);
    $query   = mysqli_query($con, "DELETE FROM tbl_cities WHERE id='$city_id'");
    if ($query) {
        $_SESSION['del_location'] = 'Deleted Successfully..';
        header('Location: ../manage-cities.php');
        exit();
    }
}
?>