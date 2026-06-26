<?php include('includes/header.php'); ?>


<body class="hold-transition login-page">
    <div class="wrapper">
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
      <div><span class="dot"></span></div>
    </div>
  <?php if(!empty($error)) { ?>
    <div class="alert alert-danger" role="alert">
        <p class="text text-light"><?php echo $error; ?></p>
    </div>
    <?php } ?>
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card">
    <div class="card-body login-card-body">
      <div class="login-logo">
        <a href="#!" class="text text-dark"><b>AdSUM</b>-Capital</a>
      </div>
      <p class="login-box-msg">Sign in to gain access</p>
      <form method="post" action="<?php echo base_url();?>users/login" enctype="multipart/form-data">
        <div class="input-group mb-3">
          <input type="text" class="form-control" name="username" placeholder="Username" style="border-radius: 0px;" autofocus required>
          <div class="input-group-append">
            <div class="input-group-text" style="border-radius: 0px;">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <div class="input-group">
              <input type="password" class="form-control" name="password" id="login_password" placeholder="Password" style="border-radius: 0px;" required>
              <div class="input-group-append">
                  <button class="btn btn-outline-primary" onclick="showPassword();" type="button" style="border-radius: 0px;"><i id="eyeIconLogin" class="fa fa-eye-slash"></i></button>
              </div>
          </div>
        </div>
        <!-- <div class="form-group"> -->

        <!-- <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember">
              <label for="remember">
                Remember Me
              </label>
            </div>
          </div> -->
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block" style="border-radius: 0px;">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
      </form>

      <div class="social-auth-links text-center mb-3">
        <!-- <p>- OR -</p> -->
        <!-- <a href="#" class="btn btn-block btn-primary">
          <i class="fab fa-facebook mr-2"></i> Sign in using Facebook
        </a>
        <a href="#" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Sign in using Google+
        </a> -->
      </div>
      <!-- /.social-auth-links -->

      <!-- <p class="mb-1">
        <a href="forgot-password.html">I forgot my password</a>
      </p>
      <p class="mb-0">
        <a href="register.html" class="text-center">Register a new membership</a>
      </p> -->
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->
<script>
        var login_password = document.querySelector('#login_password');
        var eyeIconLogin = document.querySelector('#eyeIconLogin');

        function showPassword() {
            if (eyeIconLogin.classList.contains('fa-eye-slash')) {
                login_password.type = 'text';
                eyeIconLogin.classList.remove('fa-eye-slash');
                eyeIconLogin.classList.add('fa-eye');
            } else {
                login_password.type = 'password';
                eyeIconLogin.classList.remove('fa-eye');
                eyeIconLogin.classList.add('fa-eye-slash');
            }
        }
    </script>
<?php include('includes/footer.php'); ?>
