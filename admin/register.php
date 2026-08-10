<?php
header("location: login.php");
require_once("./config/db.php");
if (isset($_REQUEST['register'])) {

    $fname = $_REQUEST['fname'];
    $lname = $_REQUEST['lname'];
    $username = $_REQUEST['username'];
    $email = $_REQUEST['email'];
    $phone = $_REQUEST['phone'];
    $password = $_REQUEST['password'];
    // has password md5(), sh1(), password_hash();
    $password = md5($password);
    // Check Username, email and Phone Numner is Unique
    $check = $dbh->conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ? OR phone = ?");
    $check->execute([$username, $email, $phone]);
    if ($check->rowCount() > 0) {

        echo "<div class='alert alert-danger text-center'>
                Username or Email or Phone Number already exists.
              </div>";
    } else {
        $sql = "INSERT INTO admins
                (fname, lname, username, email, phone, password)
                VALUES
                (:fname, :lname, :username, :email, :phone, :password)";
        $stmt = $dbh->conn->prepare($sql);
        $data =  $stmt->execute([
            ':fname'     => $fname,
            ':lname'     => $lname,
            ':username'  => $username,
            ':email'     => $email,
            ':phone'     => $phone,
            ':password'  => $password
        ]);
        if ($data) {
            echo "<div class='alert alert-success text-center'>
                    Registration Successful.
                  </div>";
            header('location: login.php');
        } else {
            echo "<div class='alert alert-danger text-center'>
                    Something went wrong.
                  </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Register</title>

    <!-- Custom fonts for this template-->
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>
                           <form action="" method="POST" enctype="multipart/form-data">

                            <!-- First Name -->
                            <div class="mb-3">
                                <label for="fname" class="form-label">First Name</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="fname"
                                    name="fname"
                                    placeholder="John">
                            </div>

                            <!-- Last Name -->
                            <div class="mb-3">
                                <label for="lname" class="form-label">Last Name</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="lname"
                                    name="lname"
                                    placeholder="Doe">
                            </div>

                            <!-- Username -->
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    Username
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="username"
                                    name="username"
                                    placeholder="johndoe123"
                                    required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="john@example.com"
                                    required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">
                                    Phone Number
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="phone"
                                    name="phone"
                                    placeholder="017XXXXXXXX"
                                    maxlength="14"
                                    required>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    Password
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="********"
                                    required>
                                <small class="text-muted">
                                    Use at least 8 characters with letters, numbers & symbols.
                                </small>
                            </div>

                            <!-- Profile Image -->
                            <!-- <div class="mb-3">
                                <label for="image" class="form-label">
                                    Profile Image
                                </label>
                                <input
                                    type="file"
                                    class="form-control"
                                    id="image"
                                    name="image"
                                    accept="image/*">
                            </div> -->

                            <!-- Terms -->
                            <div class="mb-3">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        id="terms"
                                        required>

                                    <label class="form-check-label" for="terms">
                                        I agree to the Terms & Conditions
                                    </label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" name="register" class="btn btn-primary">
                                    Create Account
                                </button>
                            </div>

                        </form>

                            <hr>
                            <!-- <div class="text-center">
                                <a class="small" href="forgot-password.html">Forgot Password?</a>
                            </div> -->
                            <div class="text-center">
                                <a class="small" href="login.php">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="assets/js/sb-admin-2.min.js"></script>

</body>

</html>