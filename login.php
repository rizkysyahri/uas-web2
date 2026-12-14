<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rekam Medis</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #0d9488;
            background-image:
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='0.12' stroke-width='3' stroke-linecap='round'%3E%3Cpath d='M30 14 V46 M14 30 H46'/%3E%3C/g%3E%3C/svg%3E"),
                linear-gradient(135deg, #0d9488, #134e4a);
            background-repeat: repeat, no-repeat;
        }
        .text-medical {
            color: #0d9488 !important;
        }
        .btn-medical {
            background-color: #0d9488;
            border-color: #0d9488;
            color: #fff;
        }
        .btn-medical:hover {
            background-color: #0b7a70;
            border-color: #0b7a70;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
            <h3 class="card-title text-center text-medical mb-3">Rekam Medis</h3>
            <form action="login/proses_login.php" method="POST">
                <div class="mb-3">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username">
                </div>
                <div class="mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password">
                </div>
                <button type="submit" class="btn btn-medical w-100 py-2">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
