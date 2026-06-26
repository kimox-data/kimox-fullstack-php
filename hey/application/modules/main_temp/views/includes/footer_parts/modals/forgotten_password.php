<!-- FORGOTTEN PASSWORD -->
<section class="form-bg">
    <div class="modal fade" id="forgottenPassword" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">RECOVER PASSWORD</h5>
                    <button type="button" class="close close-btn" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <!-- Toggle Buttons -->
                    <div class="text-center mb-3">
                        <div class="btn-group btn-group-toggle">
                            <label class="btn btn-primary active" id="recover-candidate-btn">
                                <input type="radio" checked> Freelancer
                            </label>

                            <label class="btn btn-primary" id="recover-employer-btn">
                                <input type="radio"> Employer
                            </label>
                        </div>
                    </div>

                    <!-- Candidate Recovery -->
                    <div id="recover-candidate-form">
                        <form method="POST" action="<?php echo base_url();?>users/request_new_password">
                            <input type="hidden" name="user_type" value="candidate">

                            <div class="form-group">
                                <input type="text" name="hey_key" class="form-control mb-2" placeholder="Your Recovery Key" required>
                            </div>

                            <button type="submit" class="btn btn-success btn-block">
                                Recover Freelancer Password
                            </button>
                        </form>
                    </div>

                    <!-- Employer Recovery -->
                    <div id="recover-employer-form" style="display:none;">
                        <form method="POST" action="<?php echo base_url();?>users/request_new_password">
                            <input type="hidden" name="user_type" value="employer">

                            <div class="form-group">
                                <input type="text" name="hey_key" class="form-control mb-2" placeholder="Your Recovery Key" required>
                            </div>

                            <button type="submit" class="btn btn-danger btn-block">
                                Recover Employer Password
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- FORGOTTEN PASSWORD END -->


<!-- TOGGLE SCRIPT -->
<script>
document.getElementById("recover-candidate-btn").addEventListener("click", function () {
    document.getElementById("recover-candidate-form").style.display = "block";
    document.getElementById("recover-employer-form").style.display = "none";

    this.classList.add("active");
    document.getElementById("recover-employer-btn").classList.remove("active");
});

document.getElementById("recover-employer-btn").addEventListener("click", function () {
    document.getElementById("recover-candidate-form").style.display = "none";
    document.getElementById("recover-employer-form").style.display = "block";

    this.classList.add("active");
    document.getElementById("recover-candidate-btn").classList.remove("active");
});
</script>