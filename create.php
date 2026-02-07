<?php
include('conn.php');

if (isset($_POST['simpan']))
    {
        $username = $_POST['username'];
        $name = $_POST['name'];
        $email = $_POST['email'];

        $query = mysqli_query($conn, "INSERT INTO users(username, name, email) values
        ('$username', '$name', '$email') ");

        header('location: read.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create - belajar crud PHP native</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <div class="card">

        <div class="card-header bg-primary d-flex justify-content-between 
        align-items-center">
            <h1 class="text-white">
                Buat user
            </h1>
            <a href="read.php">
                <button class="btn btn-secondary">
                kembali
                </button>
            </a>

        </div>

        <div class="card-body">
            <form action="" method="post">
                <div class="mt-3">
                    <label for="form-label">Username</label>
                    <input type="text" name="username" id="username" placeholder="Masukan Username" class="form-control" required>
                </div>
                <div class="mt-3">
                    <label for="form-label">Nama</label>
                    <input type="text" name="name" id="name" placeholder="Masukan Nama" class="form-control" required>
                </div>
                <div class="mt-3">
                    <label for="form-label">Email</label>
                    <input type="email" name="email" id="email" placeholder="Masukan Email" class="form-control" required>
                </div>

                <button  type="submit" name="simpan" class="btn btn-success mt-3"> Buat User</button>
            </form>
        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>