<?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekam Medis</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css" >
    <link rel="stylesheet" href="assets/toastr.min.css" >
    <link rel="stylesheet" href="assets/DataTables-1.13.3/css/jquery.dataTables.min.css" >
    <script src="assets/jquery-3.6.1.js"></script>
    <script src="assets/bootstrap.min.js"></script>
    <script src="assets/toastr.min.js"></script>
    <script src="assets/DataTables-1.13.3/js/jquery.dataTables.min.js"></script>
</head>
<style>
   body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }
.sidebar {
    position: fixed;
    top: 56px;
    left: 0;
    width: 200px;
    height: calc(100% - 56px);
    background-color: #f8f9fa;
    border-right: 1px solid #e0e0e0;
    padding-top: 20px;
}

.sidebar a {
    display: block;
    color: #333;
    padding: 10px 15px;
    text-decoration: none;
}

.sidebar a:hover {
    background-color: #eceff1;
}

.main-content {
    margin-left: 200px;
    padding: 20px;
    padding-bottom: 60px;
    margin-top: 56px;
}

.footer {
    position: fixed;
    bottom: 0;
    left: 200px;
    width: calc(100% - 200px);
    background-color: #f8f9fa;
    border-top: 1px solid #e0e0e0;
    color: #555;
    text-align: center;
}

.btn-primary {
    background-color: #0d9488;
    border-color: #0d9488;
}
.btn-primary:hover, .btn-primary:focus {
    background-color: #0b7a70;
    border-color: #0b7a70;
}
.bg-primary {
    background-color: #0d9488 !important;
}
.text-primary {
    color: #0d9488 !important;
}
.border-primary {
    border-color: #0d9488 !important;
}
.paginate_button.current, .paginate_button.current:hover {
    background: #0d9488 !important;
    border-color: #0d9488 !important;
    color: #fff !important;
}

</style>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #0d9488;">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                SI Rekam Medis
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Welcome Back, <?php echo $_SESSION['username']; ?></a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>
    <div class="sidebar py-4">
        <a href="index.php">Dashboard</a>
        <a href="rekam_medis.php">Rekam Medis</a>
        <a href="login/logout.php">Logout</a>
    </div>

    </body>
</html>
