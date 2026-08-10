<?php
session_start();
// var_dump($_SESSION);
if ($_SESSION['login'] == true && $_SESSION['fname'] != "" && $_SESSION['userid'] != "" && $_SESSION['email'] != "") {
require_once "config/db.php";
$sql = "SELECT * FROM `department` WHERE delete_at IS NULL";

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Create Students | INNOVA</title>
        <!-- Custom fonts for this template-->
        <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
        <link
            href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
            rel="stylesheet">
        <!-- Custom styles for this template-->
        <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
    </head>

    <body id="page-top">
        <!-- Page Wrapper -->
        <div id="wrapper">
            <!-- Sidebar -->
            <?php
            require_once("./partials/sidebar.php");
            ?>
            <!-- End of Sidebar -->
            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">
                <!-- Main Content -->
                <div id="content">
                    <!-- Topbar -->
                    <?php
                    require_once("./partials/header.php");
                    ?>
                    <!-- End of Topbar -->
                    <!-- Begin Page Content -->
                    <div class="container-fluid">
                        <!-- Page Heading -->
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">
                            <h1 class="h3 mb-0 text-gray-800">Register a New Students</h1>
                        </div>
                    </div>
                    <!-- /.container-fluid -->
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="card">
                                <div class="card-body">
                                    <form action="#" method="post" enctype="multipart/form-data">

                                        <!-- Department -->
                                        <div class="form-group">
                                            <label for="did">Department</label>
                                            <select name="did" id="did" class="form-control">
                                                <option value="">~~SELECT~~</option>

                                                <?php
                                                // Example:
                                                // foreach ($departments as $department) {
                                                //     echo "<option value='{$department['id']}'>{$department['dname']}</option>";
                                                // }
                                                ?>

                                            </select>

                                            <?php
                                            if (isset($msg['did'])) {
                                                echo "<span class='text-danger'>{$msg['did']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Student Name -->
                                        <div class="form-group">
                                            <label for="sname">Student Name</label>
                                            <input
                                                type="text"
                                                name="sname"
                                                id="sname"
                                                class="form-control"
                                                placeholder="Enter student name"
                                                value="<?= isset($_POST['sname']) ? htmlspecialchars($_POST['sname']) : '' ?>">

                                            <?php
                                            if (isset($msg['sname'])) {
                                                echo "<span class='text-danger'>{$msg['sname']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Date of Birth -->
                                        <div class="form-group">
                                            <label for="dob">Date of Birth</label>
                                            <input
                                                type="date"
                                                name="dob"
                                                id="dob"
                                                class="form-control"
                                                value="<?= isset($_POST['dob']) ? htmlspecialchars($_POST['dob']) : '' ?>">

                                            <?php
                                            if (isset($msg['dob'])) {
                                                echo "<span class='text-danger'>{$msg['dob']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Blood Group -->
                                        <div class="form-group">
                                            <label for="blood">Blood Group</label>
                                            <select name="blood" id="blood" class="form-control">
                                                <option value="">~~SELECT BLOOD GROUP~~</option>
                                                <option value="A+">A+</option>
                                                <option value="A-">A-</option>
                                                <option value="B+">B+</option>
                                                <option value="B-">B-</option>
                                                <option value="AB+">AB+</option>
                                                <option value="AB-">AB-</option>
                                                <option value="O+">O+</option>
                                                <option value="O-">O-</option>
                                            </select>

                                            <?php
                                            if (isset($msg['blood'])) {
                                                echo "<span class='text-danger'>{$msg['blood']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Gender -->
                                        <div class="form-group">
                                            <label>Gender</label>
                                            <div class="mt-2">

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input
                                                        type="radio"
                                                        id="male"
                                                        name="gender"
                                                        value="Male"
                                                        class="custom-control-input">
                                                    <label class="custom-control-label" for="male">
                                                        Male
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input
                                                        type="radio"
                                                        id="female"
                                                        name="gender"
                                                        value="Female"
                                                        class="custom-control-input">
                                                    <label class="custom-control-label" for="female">
                                                        Female
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input
                                                        type="radio"
                                                        id="other"
                                                        name="gender"
                                                        value="Other"
                                                        class="custom-control-input">
                                                    <label class="custom-control-label" for="other">
                                                        Other
                                                    </label>
                                                </div>

                                            </div>

                                            <?php
                                            if (isset($msg['gender'])) {
                                                echo "<span class='text-danger'>{$msg['gender']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Phone -->
                                        <div class="form-group">
                                            <label for="phone">Phone</label>
                                            <input
                                                type="text"
                                                name="phone"
                                                id="phone"
                                                class="form-control"
                                                placeholder="Enter phone number"
                                                value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">

                                            <?php
                                            if (isset($msg['phone'])) {
                                                echo "<span class='text-danger'>{$msg['phone']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Email -->
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input
                                                type="email"
                                                name="email"
                                                id="email"
                                                class="form-control"
                                                placeholder="Enter email address"
                                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">

                                            <?php
                                            if (isset($msg['email'])) {
                                                echo "<span class='text-danger'>{$msg['email']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Address -->
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <textarea
                                                name="address"
                                                id="address"
                                                rows="4"
                                                class="form-control"
                                                placeholder="Enter student address"><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>

                                            <?php
                                            if (isset($msg['address'])) {
                                                echo "<span class='text-danger'>{$msg['address']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Admission Date -->
                                        <div class="form-group">
                                            <label for="admission_date">Admission Date</label>
                                            <input
                                                type="date"
                                                name="admission_date"
                                                id="admission_date"
                                                class="form-control"
                                                value="<?= isset($_POST['admission_date']) ? htmlspecialchars($_POST['admission_date']) : date('Y-m-d') ?>">

                                            <?php
                                            if (isset($msg['admission_date'])) {
                                                echo "<span class='text-danger'>{$msg['admission_date']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Student Image -->
                                        <div class="form-group">
                                            <label for="image">Student Image</label>
                                            <input
                                                type="file"
                                                name="image"
                                                id="image"
                                                class="form-control-file"
                                                accept="image/*">

                                            <?php
                                            if (isset($msg['image'])) {
                                                echo "<span class='text-danger'>{$msg['image']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Active Status -->
                                        <div class="form-group">
                                            <label for="is_active">Status</label>

                                            <select name="is_active" id="is_active" class="form-control">
                                                <option value="1" selected>Active</option>
                                                <option value="0">Inactive</option>
                                            </select>

                                            <?php
                                            if (isset($msg['is_active'])) {
                                                echo "<span class='text-danger'>{$msg['is_active']}</span>";
                                            }
                                            ?>
                                        </div>


                                        <!-- Buttons -->
                                        <div class="form-group mt-4">
                                            <button type="submit" name="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Save Student
                                            </button>

                                            <button type="reset" class="btn btn-secondary">
                                                <i class="fas fa-redo"></i> Reset
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End of Main Content -->
                <!-- Footer -->
                <?php
                require_once("partials/footer.php");
                ?>
                <!-- End of Footer -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- End of Page Wrapper -->
        <!-- Logout Modal-->
        <?php
        require_once("partials/modal.php");
        ?>
        <!-- Scriptd-->
        <?php
        require_once("partials/scripts.php");
        ?>
    </body>

    </html>
<?php
} else {
    header("location:login.php");
}
?>