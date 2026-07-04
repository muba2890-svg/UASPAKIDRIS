<?php
session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Login Form</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        
        <style type="text/css">
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background-color: #f8f9fa;
            }
        </style>
    </head>
    <body>
        <div class="w-25 bg-secondary-subtle p-5 border border-2 border-danger rounded rounded-3">
            <form action="login.php" method="post">
                <h1 class="mb-4 text-center">Login Form</h1>
                <?php
                if (isset($_SESSION['pesan_kesalahan'])) {
                    echo '<div class="alert alert-warning" role="alert">' . $_SESSION['pesan_kesalahan'] . '</div>';
                    unset($_SESSION['pesan_kesalahan']);     
                }
                ?>
                <div class="mb-3">
                    <label class="form-label">Username</label> 
                    <input class="form-control" type="text" name="input_username" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="input_password" required />
                </div>
                <div class="mt-4 text-center">
                    <button class="btn btn-success me-2" type="submit">Submit</button>
                    <button class="btn btn-danger" type="reset">Reset</button>
                </div>
                <div class="mt-3 text-center">
                    <a href="Sign_Up.html">Pendaftaran</a>
                </div>
            </form>
        </div>
    </body>
</html>
