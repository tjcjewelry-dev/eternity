<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>The Jewelry Co</title>

    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url(); ?>assets/images/logo.png">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?= base_url(); ?>assets/master/css/custom.css">

    <style>
        .error-div {
            text-align: center;
            margin-bottom: 10px;
            color: red;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left">
                        <img class="img-fluid" src="<?= base_url(); ?>assets/master/images/logo.png" alt="Logo">
                    </div>
                    <div class="login-right">
                        <div class="login-right-wrap">
                            <h1>Login</h1>
                            <p class="account-subtitle">Access to our dashboard</p>
                            <div class="error-div"><?php if(!empty($error)) echo $error; ?></div>
                            <form action="<?= base_url('master/login'); ?>" method="post">
                                <div class="form-group">
                                    <input class="form-control" name="username" type="text" placeholder="Username" required>
                                </div>
                                <div class="form-group">
                                    <input class="form-control" name="password" type="password" placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary w-100" type="submit">Login</button>
                                </div>
                            </form>
                            <!-- <div class="text-center forgotpass"><a href="<?= base_url(); ?>master/forgot_password">Forgot Password?</a></div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script src="<?= base_url(); ?>assets/master/js/jquery-3.7.0.min.js"></script>

    <script src="<?= base_url(); ?>assets/master/js/bootstrap.bundle.min.js"></script>

    <script src="<?= base_url(); ?>assets/master/js/script.js"></script>
</body>

</html>