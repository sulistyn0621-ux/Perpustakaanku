<?php
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Login Perpustakaan Digital" />
    <meta name="author" content="" />
    <title>Login Ke Perpustakaan Digital</title>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        /* Background menggunakan gambar perpustakaan dengan efek gelap agar teks terbaca jelas */
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)), url('images/images.jfif');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        /* Efek kartu login semi-transparan yang elegan */
        .glass-card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body>
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center align-items-center min-vh-100">
                        <div class="col-12 col-sm-9 col-md-7 col-lg-5">
                            <div class="card glass-card shadow-lg border-0 rounded-lg my-4">
                                <div class="card-header bg-transparent border-0 pt-4">
                                    <h3 class="text-center font-weight-bold text-dark my-2">📚 Login Perpustakaan</h3>
                                </div>
                                <div class="card-body px-4 py-3">
                                    <?php
                                    if (isset($_POST['login'])) {
                                        $username = $_POST['username'];
                                        $password = md5($_POST['password']);

                                        $data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' and password='$password'");
                                        $cek = mysqli_num_rows($data);

                                        if ($cek > 0) {
                                            $_SESSION['user'] = mysqli_fetch_array($data);
                                            echo '<script>alert("Selamat Datang, Login Berhasil");
                                                      location.href="index.php";</script>';
                                        } else {
                                            echo '<script>alert("Maaf, username/Password salah"); location.href="login.php";</script>';
                                        }
                                    }
                                    ?>
                                    <form method="post">
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 fw-bold text-secondary" for="inputusername">Username</label>
                                            <input class="form-control py-3" id="inputusername" type="text" name="username" placeholder="Masukkan username" required />
                                        </div>
                                        <div class="form-group mb-3">
                                            <label class="small mb-1 fw-bold text-secondary" for="inputpassword">Password</label>
                                            <input class="form-control py-3" id="inputpassword" type="password" name="password" placeholder="Masukkan password" required />
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mt-4 mb-2">
                                            <button class="btn btn-primary px-4 py-2 fw-bold" type="submit" name="login" value="login">Login</button>
                                            <a class="btn btn-danger px-4 py-2 fw-bold" href="register.php">Register</a>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer bg-transparent border-0 text-center pb-4">
                                    <div class="small text-muted">
                                        &copy; 2026 Perpustakaan Digital. All Rights Reserved.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>

</html>