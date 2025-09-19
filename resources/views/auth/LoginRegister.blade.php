<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>TOKO ABC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="shortcut icon" href="https://coderthemes.com/ubold/layouts/assets/images/favicon.ico">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../assets/css/app.min.css" rel="stylesheet" />
    <link href="../assets/css/icons.min.css" rel="stylesheet" />
</head>

<body class="loading auth-fluid-pages pb-0">
    <!-- Gabungkan dalam 1 container -->
    <div class="auth-fluid" style="display: flex; height: 100vh;">

        <!-- KIRI: Form Login -->
        <div class="auth-fluid-form-box d-flex align-items-center justify-content-center" style="flex: 1;">
            <div class="card-body">
                <ul class="nav nav-tabs nav-bordered">
                    <li class="nav-item">
                        <a href="#tab-login" data-toggle="tab" class="nav-link active">Log In</a>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <div class="tab-pane show active" id="tab-login">
                        <p class="text-muted mb-3">Masukkan Email dan Password</p>
                        <form action="/login" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="emailaddress">Email address</label>
                                <input class="form-control" name="email" type="email" required
                                    placeholder="Enter your email">
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input class="form-control" name="password" type="password" required
                                    placeholder="Enter your password">
                            </div>
                            <div class="form-group mb-0 text-center">
                                <button class="btn btn-primary btn-block" type="submit">Log In</button>
                            </div>
                        </form>
                    </div>
                </div>

                <footer class="footer footer-alt mt-4 text-center">
                    <p class="text-muted mb-0">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> &copy; TOKO ABC
                    </p>
                </footer>
            </div>
        </div>

        <!-- KANAN: Background abu-abu -->
        <div class="auth-fluid-right"
            style="flex: 1; background-color: darkgrey; display: flex; align-items: center; justify-content: center;">
            <div class="auth-user-testimonial text-center">
                {{-- <h2 class="mb-3 text-white">TOKO ABC</h2> --}}
                {{-- <p class="lead text-white">
                    <i class="mdi mdi-format-quote-open"></i>
                    <span class="typed">Selamat datang di sistem login</span>
                    <i class="mdi mdi-format-quote-close"></i>
                </p> --}}
            </div>
        </div>

    </div>

    <script src="../assets/js/vendor.min.js"></script>
    <script src="../assets/js/app.min.js"></script>
</body>

</html>
