<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
  <title>ROBINSON RECRUITMENT ADMIN</title>

  <link rel="stylesheet" href="<?php echo base_url();?>auth_data/assets/css/style.min.css">
</head>

<body>

  <div class="auth-container">
    <div class="card">
      <div class="card-body">
        <div class="row">
            <div class="col-md-12">
            <img src="<?php echo base_url();?>assets/img/logos/robin-logo-1.png" alt="Robinson logo" width="100%;" class="mb-3">
            </div>
        </div>
        <h1 class="fw-black mb-2">Welcome Back!</h1>
        <p class="fw-light text-secondary mb-4">Sign in to access your account and enjoy personalized experiences. Enter your credentials to securely log in...</p>
        <?php if(!empty($notice)): ?>
        <p class="text text-center text-danger"><strong><?php echo $notice; ?></strong></p>
        <?php endif; ?>
        <form action="<?php echo base_url();?>users/login" method="post" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label fw-bold" for="InputEmail">Username</label>
            <input type="text" class="form-control" name="username" id="InputUsername" placeholder="Enter your username" autocomplete="off" autofocus required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-bold" for="InputPassword">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Sign in</button>
          <div class="divider-text"> login to Robinson Recruitment </div>
          </div>
        </form>
      </div>
    </div>
    <script>
        const passwordField = document.getElementById('password');

        // Disable cut, copy, and paste
        passwordField.addEventListener('cut', (event) => {
            event.preventDefault();
        });

        passwordField.addEventListener('copy', (event) => {
            event.preventDefault();
        });

        passwordField.addEventListener('paste', (event) => {
            event.preventDefault();
            alert('You can peste anything here...');
        });
    </script>
  </div>
</body>

</html>