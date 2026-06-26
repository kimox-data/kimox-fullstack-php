    <!-- REGISTER FORM START -->
    <section class="form-bg">
    <div class="modal fade" id="ModalCenter1" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">REGISTER</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Toggle Buttons -->
                    <div class="text-center mb-3">
                        <div class="btn-group btn-group-toggle">
                            <label class="btn btn-primary active" id="btn-candidate">
                                <input type="radio" checked> Freelancer
                            </label>

                            <label class="btn btn-primary" id="btn-employer">
                                <input type="radio"> Employer
                            </label>
                        </div>
                    </div>

                    <!-- Candidate Form -->
                    <div id="candidate-form">
                        <form method="POST" action="<?php echo base_url();?>users/register">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="first_name" class="form-control mb-2" placeholder="F Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="text" name="last_name" class="form-control mb-2" placeholder="L Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-button">
                                        <select name="gender" class="nice-select" required>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <input type="date" name="birth_date" class="form-control mb-2" placeholder="DoB" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="confirm_password" class="form-control mb-2" placeholder="Confirm Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="mb-1"><small>What do you see in the Image : </small><img class="ml-5" src="<?php echo base_url();?>assets/img/page/catch/<?php echo $get_catch['path']; ?>" width="110px" alt=""> </label>
                                        <input type="hidden" name="catch" value="<?php echo $get_catch['name']; ?>">
                                        <input type="text" name="answer" class="form-control mb-2" placeholder="Type what you see in the Image" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">Register as Freelancer</button>
                        </form>
                    </div>

                    <!-- Employer Form -->
                    <div id="employer-form" style="display:none;">
                        <form method="POST" action="<?php echo base_url();?>users/company_register">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" name="company_name" class="form-control mb-2" placeholder="Company Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="email" name="company_email" class="form-control mb-2" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="text" name="company_role" class="form-control mb-2" placeholder="What is your company role ?" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <input type="password" name="confirm_password" class="form-control mb-2" placeholder="Confirm Password" required>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label class="mb-1"><small>What do you see in the Image : </small><img class="ml-5" src="<?php echo base_url();?>assets/img/page/catch/<?php echo $get_catch['path']; ?>" width="110px" alt=""> </label>
                                        <input type="hidden" name="catch" value="<?php echo $get_catch['name']; ?>">
                                        <input type="text" name="answer" class="form-control mb-2" placeholder="Type what you see in the Image" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">Register as Employer</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- REGISTER FORM END -->


<!-- TOGGLE SCRIPT -->
<script>
document.getElementById("btn-candidate").addEventListener("click", function () {
    document.getElementById("candidate-form").style.display = "block";
    document.getElementById("employer-form").style.display = "none";

    this.classList.add("active");
    document.getElementById("btn-employer").classList.remove("active");
});

document.getElementById("btn-employer").addEventListener("click", function () {
    document.getElementById("candidate-form").style.display = "none";
    document.getElementById("employer-form").style.display = "block";

    this.classList.add("active");
    document.getElementById("btn-candidate").classList.remove("active");
});
</script>