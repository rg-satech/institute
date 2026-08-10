<?php
session_start();
if ($_SESSION['login'] == true && $_SESSION['fname'] != "" && $_SESSION['userid'] != "" && $_SESSION['email'] != "") {
    require_once("config/db.php");


    // ===============================
    // Search
    // ===============================
    $search = $_GET['search'] ?? '';


    // ===============================
    // Fetch Students
    // ===============================
    $sql = "SELECT 
            students.id,
            students.did,
            students.sname,
            students.dob,
            students.blood,
            students.gender,
            students.phone,
            students.email,
            students.address,
            students.admission_date,
            students.image,
            students.is_active,
            department.d_name
        FROM students
        LEFT JOIN department 
            ON students.did = department.id
        WHERE students.delete_at IS NULL
        AND (
            students.sname LIKE :search
            OR students.phone LIKE :search
            OR students.email LIKE :search
            OR department.d_name LIKE :search
        )
        ORDER BY students.id DESC";

    $stmt = $dbh->conn->prepare($sql);

    $stmt->execute([
        ':search' => '%' . $search . '%'
    ]);

    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <meta name="description" content="">

        <meta name="author" content="">

        <title>Students List | INNOVA</title>


        <!-- Font Awesome -->
        <link
            href="assets/vendor/fontawesome-free/css/all.min.css"
            rel="stylesheet"
            type="text/css">


        <!-- Google Fonts -->
        <link
            href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
            rel="stylesheet">


        <!-- SB Admin 2 -->
        <link
            href="assets/css/sb-admin-2.min.css"
            rel="stylesheet">

    </head>


    <body id="page-top">


        <!-- Page Wrapper -->
        <div id="wrapper">


            <!-- Sidebar -->
            <?php
            require_once("./partials/sidebar.php");
            ?>
            <!-- End Sidebar -->


            <!-- Content Wrapper -->
            <div id="content-wrapper"
                class="d-flex flex-column">


                <!-- Main Content -->
                <div id="content">


                    <!-- Header -->
                    <?php
                    require_once("./partials/header.php");
                    ?>
                    <!-- End Header -->


                    <!-- Begin Page Content -->
                    <div class="container-fluid">


                        <!-- Page Heading -->
                        <div class="d-sm-flex align-items-center justify-content-between mb-4">

                            <h1 class="h3 mb-0 text-gray-800">
                                Students List
                            </h1>


                            <a href="create-student.php"
                                class="btn btn-primary btn-sm">

                                <i class="fas fa-user-plus"></i>

                                Add New Student

                            </a>

                        </div>


                        <!-- Search Card -->
                        <div class="card shadow mb-4">

                            <div class="card-body">

                                <form
                                    action=""
                                    method="get">

                                    <div class="row">

                                        <div class="col-md-10">

                                            <input
                                                type="text"
                                                name="search"
                                                class="form-control"
                                                placeholder="Search by student name, phone, email or department..."
                                                value="<?= htmlspecialchars($search) ?>">

                                        </div>


                                        <div class="col-md-2">

                                            <button
                                                type="submit"
                                                class="btn btn-primary btn-block">

                                                <i class="fas fa-search"></i>

                                                Search

                                            </button>

                                        </div>

                                    </div>

                                </form>

                            </div>

                        </div>


                        <!-- Students Table -->
                        <div class="card shadow mb-4">


                            <div class="card-header py-3">

                                <h6 class="m-0 font-weight-bold text-primary">

                                    All Students

                                    <span class="badge badge-secondary">
                                        <?= count($students) ?>
                                    </span>

                                </h6>

                            </div>


                            <div class="card-body">


                                <div class="table-responsive">

                                    <table
                                        class="table table-bordered table-hover"
                                        width="100%"
                                        cellspacing="0">


                                        <thead class="thead-dark">

                                            <tr>

                                                <th width="50">
                                                    #
                                                </th>

                                                <th width="80">
                                                    Image
                                                </th>

                                                <th>
                                                    Student Name
                                                </th>

                                                <th>
                                                    Department
                                                </th>

                                                <th>
                                                    Gender
                                                </th>

                                                <th>
                                                    Blood
                                                </th>

                                                <th>
                                                    Phone
                                                </th>

                                                <th>
                                                    Admission Date
                                                </th>

                                                <th>
                                                    Status
                                                </th>

                                                <th width="150">
                                                    Action
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody>


                                            <?php if (count($students) > 0): ?>


                                                <?php foreach ($students as $key => $student): ?>


                                                    <tr>


                                                        <!-- Serial -->
                                                        <td>
                                                            <?= $key + 1 ?>
                                                        </td>


                                                        <!-- Image -->
                                                        <td class="text-center">

                                                            <?php if (!empty($student['image'])): ?>

                                                                <img
                                                                    src="uploads/students/<?= htmlspecialchars($student['image']) ?>"
                                                                    alt="Student Image"
                                                                    width="55"
                                                                    height="55"
                                                                    style="object-fit: cover; border-radius: 50%;">

                                                            <?php else: ?>

                                                                <img
                                                                    src="assets/img/default-student.png"
                                                                    alt="No Image"
                                                                    width="55"
                                                                    height="55"
                                                                    style="object-fit: cover; border-radius: 50%;">

                                                            <?php endif; ?>

                                                        </td>


                                                        <!-- Student Name -->
                                                        <td>

                                                            <strong>
                                                                <?= htmlspecialchars($student['sname']) ?>
                                                            </strong>

                                                            <br>

                                                            <small class="text-muted">

                                                                <?= htmlspecialchars($student['email']) ?>

                                                            </small>

                                                        </td>


                                                        <!-- Department -->
                                                        <td>

                                                            <?= htmlspecialchars(
                                                                $student['d_name'] ?? 'N/A'
                                                            ) ?>

                                                        </td>


                                                        <!-- Gender -->
                                                        <td>

                                                            <?php

                                                            if ($student['gender'] == 'Male') {

                                                                echo '<span class="badge badge-primary">
                                                            Male
                                                          </span>';
                                                            } elseif ($student['gender'] == 'Female') {

                                                                echo '<span class="badge badge-danger">
                                                            Female
                                                          </span>';
                                                            } else {

                                                                echo '<span class="badge badge-secondary">
                                                            Other
                                                          </span>';
                                                            }

                                                            ?>

                                                        </td>


                                                        <!-- Blood -->
                                                        <td>

                                                            <span class="badge badge-danger">

                                                                <?= htmlspecialchars($student['blood']) ?>

                                                            </span>

                                                        </td>


                                                        <!-- Phone -->
                                                        <td>

                                                            <?= htmlspecialchars($student['phone']) ?>

                                                        </td>


                                                        <!-- Admission Date -->
                                                        <td>

                                                            <?= !empty($student['admission_date'])
                                                                ? date(
                                                                    'd M Y',
                                                                    strtotime($student['admission_date'])
                                                                )
                                                                : 'N/A'
                                                            ?>

                                                        </td>


                                                        <!-- Status -->
                                                        <td>

                                                            <?php if ($student['is_active'] == 1): ?>

                                                                <span class="badge badge-success">
                                                                    Active
                                                                </span>

                                                            <?php else: ?>

                                                                <span class="badge badge-danger">
                                                                    Inactive
                                                                </span>

                                                            <?php endif; ?>

                                                        </td>


                                                        <!-- Action -->
                                                        <td>


                                                            <!-- View -->
                                                            <a
                                                                href="view-student.php?id=<?= $student['id'] ?>"
                                                                class="btn btn-info btn-sm"
                                                                title="View">

                                                                <i class="fas fa-eye"></i>

                                                            </a>


                                                            <!-- Edit -->
                                                            <a
                                                                href="edit-student.php?id=<?= $student['id'] ?>"
                                                                class="btn btn-warning btn-sm"
                                                                title="Edit">

                                                                <i class="fas fa-edit"></i>

                                                            </a>


                                                            <!-- Delete -->
                                                            <a
                                                                href="delete-student.php?id=<?= $student['id'] ?>"
                                                                class="btn btn-danger btn-sm"
                                                                title="Delete"
                                                                onclick="return confirm('Are you sure you want to delete this student?');">

                                                                <i class="fas fa-trash"></i>

                                                            </a>


                                                        </td>


                                                    </tr>


                                                <?php endforeach; ?>


                                            <?php else: ?>


                                                <tr>

                                                    <td
                                                        colspan="10"
                                                        class="text-center py-4">

                                                        <i class="fas fa-user-graduate fa-3x text-gray-300 mb-3"></i>

                                                        <h5 class="text-gray-600">
                                                            No students found
                                                        </h5>

                                                        <?php if ($search != ''): ?>

                                                            <p class="text-muted">

                                                                No result found for:
                                                                <strong>
                                                                    <?= htmlspecialchars($search) ?>
                                                                </strong>

                                                            </p>

                                                            <a
                                                                href="list-student.php"
                                                                class="btn btn-secondary btn-sm">

                                                                Clear Search

                                                            </a>

                                                        <?php endif; ?>

                                                    </td>

                                                </tr>


                                            <?php endif; ?>


                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>


                    </div>
                    <!-- /.container-fluid -->


                </div>
                <!-- End Main Content -->


                <!-- Footer -->
                <?php
                require_once("partials/footer.php");
                ?>
                <!-- End Footer -->


            </div>
            <!-- End Content Wrapper -->


        </div>
        <!-- End Page Wrapper -->


        <!-- Logout Modal -->
        <?php
        require_once("partials/modal.php");
        ?>


        <!-- Scripts -->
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