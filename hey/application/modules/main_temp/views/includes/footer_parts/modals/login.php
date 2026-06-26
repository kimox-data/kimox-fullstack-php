<!-- LOG IN FORM START -->
<section class="form-bg">
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">LOG IN</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Toggle Buttons -->
                    <div class="text-center mb-3">
                        <div class="btn-group btn-group-toggle">
                            <label class="btn btn-primary active" id="login-candidate-btn">
                                <input type="radio" checked> Freelancer
                            </label>

                            <label class="btn btn-primary" id="login-employer-btn">
                                <input type="radio"> Employer
                            </label>
                        </div>
                    </div>

                    <!-- Candidate Login Form -->
                    <div id="login-candidate-form">
                        <form method="POST" action="<?php echo base_url();?>users/login">
                            <input type="hidden" name="user_type" value="candidate">

                            <div class="form-group">
                                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">Login as Freelancer</button>
                        </form>
                    </div>

                    <!-- Employer Login Form -->
                    <div id="login-employer-form" style="display:none;">
                        <form method="POST" action="<?php echo base_url();?>users/company_login">
                            <input type="hidden" name="user_type" value="employer">

                            <div class="form-group">
                                <input type="email" name="company_email" class="form-control mb-2" placeholder="Company Email" required>
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block">Login as Employer</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- LOG IN FORM END -->


<!-- TOGGLE SCRIPT -->
<script>
document.getElementById("login-candidate-btn").addEventListener("click", function () {
    document.getElementById("login-candidate-form").style.display = "block";
    document.getElementById("login-employer-form").style.display = "none";

    this.classList.add("active");
    document.getElementById("login-employer-btn").classList.remove("active");
});

document.getElementById("login-employer-btn").addEventListener("click", function () {
    document.getElementById("login-candidate-form").style.display = "none";
    document.getElementById("login-employer-form").style.display = "block";

    this.classList.add("active");
    document.getElementById("login-candidate-btn").classList.remove("active");
});
</script>