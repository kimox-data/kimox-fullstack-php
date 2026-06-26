
<?php if($this->session->userdata('master_logged_in')): ?>
    <?php if($this->session->userdata('user_access') == 1): ?>
<div class="row m-t-sm">

<div class="col-md-12">
    <div class="panel panel-filled">

    <form method="post" action="<?php echo base_url();?>master/settings/update_logins" enctype="multipart/form-data">
        <div class="panel-body">
            <div class="row">
                <div class="col-md-6">
                    <div>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <div class="row">
                                    <div class="col-lg-6">
                                    <input type="file" name="userfile" id="adminPhoto" style="display: none;">
                                        <div class="col-lg-12 rounded">
                                            <center>
                                            <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                            <img id="adminBlah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $this->session->userdata('user_image'); ?>" width="300px" onclick="$('#adminPhoto').click()">
                                            </center>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <h2 class="m-t-xs m-b-none"> <?php echo $this->session->userdata('full_name'); ?> </h2>
                                        <h5 class="m-t-xs m-b-none text-muted"><strong>Security Key: </strong><?php echo $this->session->userdata('security_key'); ?></h5>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <table class="table small m-t-sm">
                        <tbody>
                        <tr>
                            <td> <strong class="c-white">Full_name: &nbsp <span class="text system_color_text"> <?php echo $this->session->userdata('full_name'); ?></span></strong> </td>
                            <td> <input type="text" class="form-control form-control-sm" name="full_name" value="<?php echo $this->session->userdata('full_name'); ?>" placeholder="Change Full Name"> </td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Username: &nbsp  <span class="text system_color_text"><?php echo $this->session->userdata('username'); ?></span></strong> </td>
                            <td> <input type="text" class="form-control form-control-sm" name="username" value="<?php echo $this->session->userdata('username'); ?>" placeholder="Change Username"></td>
                        </tr>
                        <tr>
                            <td> <strong class="c-white">Current Password: &nbsp <span class="text system_color_text"> ********</strong></span> </td>
                            <td> <input type="password" class="form-control form-control-sm" name="old_password" placeholder="Current Password" required> </td>
                        </tr>
                        <tr>
                            <td colspan="2"> <input type="password" class="form-control form-control-sm" name="new_password" placeholder="New Password"> <!--<span> <strong class="text system_color_text">Note: </strong> This field will be taken as your Password as long as the current Password is correct... </span> --> </td>
                        </tr>
                        <tr>
                            <td colspan="2"> <button class="btn btn-block system_color_button_outline">Change login details</button></td>
                        </tr>
                        </tbody>
                    </table>
                </div>


            </div>

        </div>
        </form>
    </div>
</div>
</div>
<?php endif; ?>
<?php endif; ?>

<?php if($this->session->userdata('master_logged_in')): ?>
    <?php if($this->session->userdata('user_access') == 1): ?>
<div class="row m-t-sm">

<div class="col-md-12">
    <div class="panel panel-filled">

        <div class="panel-body">
            <div class="row">
                <div class="col-md-12">
                    <div>
                        <?php if($this->session->userdata('master_logged_in')): ?>
                            <?php if($this->session->userdata('user_access') == 1): ?>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <h3 class="m-t-xs m-b-none"> <?php echo "Change System Appearance"; ?> </h3>
                                    </div>
                                    <div class="col-lg-6">
                                        <button class="btn btn-block system_color_button_outline" data-toggle="modal" data-target="#systemSettings" style="border-radius: 0px;"> Change Appearance </button>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
<!-- 0751244399 -->
        </div>
    </div>
</div>
</div>
<?php endif; ?>
<?php endif; ?>




            <?php if($this->session->userdata('master_logged_in')): ?>
            <?php if($this->session->userdata('user_access') == 1): ?>
            <div class="col-md-12">
                <div class="view-header">
                    <div class="header-icon">
                        <!-- <i class="pe page-header-icon pe-7s-add-user"></i> -->
                        <i class="pe-7s-pen system_color_text"></i>
                    </div>
                    <div class="header-title">
                        <h3>
                            User Accounts
                        </h3>
                        <small>
                            NOTE: Changing Access will change user parminssions as well...
                        </small>
                    </div>
                </div>
                <div class="panel">
                        <div class="panel-body">
                            <table class="table table-vertical-align-middle table-responsive-sm">
                                <thead>
                                <tr>
                                    <th> Image </th>
                                    <th> Name </th>
                                    <th> Username </th>
                                    <th> Access </th>
                                    <th> Security Key </th>
                                    <th class="text-right"> Actions </th>
                                </tr>
                                </thead>
                                    <tbody>
                                        <?php foreach($logins->result() as $login): ?>
                                            <?php if($login->user_id != $this->session->userdata('user_id')): ?>

                                                <?php
                                                    $date_today = date('Y-m-d');
                                                    $last_seen = explode(' ', $login->last_seen);
                                                    $ldate = $last_seen[0];
                                                    $ltime = $last_seen[1];

                                                    if($ldate === $date_today){
                                                        $seen = "Today ".$ltime;
                                                    }elseif(strtotime($ldate) < strtotime($date_today)){
                                                        $seen = $ldate." ".$ltime;
                                                    }elseif($login->last_seen === null){
                                                        $seen = "";
                                                    }else{
                                                        $seen = $ldate." ".$ltime;
                                                    }
                                                ?>
                                                <form method="post" action="<?php echo base_url();?>master/settings/update_user/<?php echo $login->user_id; ?>/<?php echo $login->user_image; ?>" enctype="multipart/form-data">
                                                <tr>
                                                    <input type="file" name="userfile" id="updateStaffInfo<?php echo $login->user_id; ?>" style="display: none;">
                                                    <?php if($login->login == 1){ ?>
                                                    <tr><td colspan="6"><span><i class="fa fa-circle text-success"></i> <?php echo $seen; ?> </span><span> - <?php echo strtoupper($login->full_name); ?> </span></td></tr>
                                                    <td> <img id="staffBlahUpdate<?php echo $login->user_id; ?>" style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $login->user_image; ?>" width="60px" onclick="$('#updateStaffInfo<?php echo $login->user_id; ?>').click()"> </td>
                                                    <?php }else{?>
                                                    <tr><td colspan="6"><span><i class="fa fa-circle text-danger"></i> <?php echo "Last seen: ".$seen; ?></span> <span> - <?php echo strtoupper($login->full_name); ?> </span></td></tr>
                                                    <td> <img id="staffBlahUpdate<?php echo $login->user_id; ?>" style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $login->user_image; ?>" width="60px" onclick="$('#updateStaffInfo<?php echo $login->user_id; ?>').click()"> </td>
                                                    <?php }?>
                                                    <td> <div class="small"> <input type="text" name="full_name" class="form-control form-control-sm" value="<?php echo $login->full_name; ?>" required> </div> </td>
                                                    <td> <div class="small"> <input type="text" name="username" class="form-control form-control-sm" value="<?php echo $login->username; ?>"> </div> </td>
                                                    <td> 
                                                        <div class="small">  
                                                            <select class="select2_demo_1 form-control" style="width: 100%" name="user_access" class="form-control form-control-sm">
                                                                <?php if($login->user_access == 1){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Administrator</option>
                                                                <?php }elseif($login->user_access == 2){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Staff member Second Admin</option>
                                                                <?php }elseif($login->user_access == 3){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Staff member</option>
                                                                <?php }else{ ?>
                                                                    <option disabled >Undefined Access</option>
                                                                <?php } ?>
                                                                <option value="1">Administrator</option>
                                                                <option value="2">Staff member Second Admin</option>
                                                                <option value="3">Staff member</option>
                                                            </select>
                                                        </div> 
                                                    </td>
                                                    <?php if($this->session->userdata('user_access') == 1){ ?>
                                                    <td> <div class="small"> <input type="text" name="security_key" readonly class="form-control form-control-sm" value="<?php echo $login->security_key; ?>" required> </div> </td>
                                                    <?php } ?>
                                                    <td>
                                                        <div class="btn-group pull-right">
                                                            <button type="submit" class="btn btn-default btn-xs"> Update </button>
                                                            <a href="<?php echo base_url(); ?>settings/delete_user/<?php echo $login->user_id; ?>" class="btn btn-danger btn-xs"> Delete </a>
                                                            <a href="<?php echo base_url(); ?>settings/reset_user/<?php echo $login->user_id; ?>" class="btn btn-primary btn-xs"> Reset </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                </form>
                                                <script>
                                                    updateStaffInfo<?php echo $login->user_id; ?>.onchange = evt => {
                                                        const [file] = updateStaffInfo<?php echo $login->user_id; ?>.files;
                                                            if(file){
                                                                staffBlahUpdate<?php echo $login->user_id; ?>.src = URL.createObjectURL(file);
                                                            }
                                                    }
                                                </script>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                        </div>
                    </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>



        <div class="row">
        <?php if($this->session->userdata('master_logged_in')): ?>
            <?php if($this->session->userdata('user_access') == 1): ?>
            <div class="col-lg-7">
            <div class="view-header">
                <div class="header-icon">
                    <!-- <i class="pe page-header-icon pe-7s-add-user"></i> -->
                    <i class="pe page-header-icon pe-7s-close fa-spin system_color_text"></i>
                </div>
                <div class="header-title">
                    <h3>
                        Add User Access 
                    </h3>
                    <small>
                        Once user has been registered here, they will be able to perform tasks according to parminssions you've given them...
                    </small>
                </div>
            </div>

            <div class="panel panel-filled">
                <div class="panel-body">
                    <form method="post" action="<?php echo base_url();?>master/users/register" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-12">
                                    <input type="file" name="userfile" id="registerStaff" style="display: none;">
                                        <div class="col-lg-12 rounded">
                                            <center>
                                            <a class="zwicon-camera new-contact__upload"  onclick="$('#imgInp').click()"></a>
                                            <img id="staffBlah"  style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/avt.png" width="200px" onclick="$('#registerStaff').click()">
                                            </center>
                                        </div>
                                    </div>
                                </div>


                        <div class="row">
                            <div class="form-group col-lg-12">
                                <label>Full Name</label>
                                <input type="hidden" name="staff" value="not_selected">
                                <input type="text" value="" id="full_name" class="form-control" name="full_name" required>
                                <span class="form-text small">Enter Your Full Name</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Username</label>
                                <input type="" value="" id="username" class="form-control" name="username" required>
                                <span class="form-text small">Your unique username</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Password</label>
                                <input type="password" value="" id="password" class="form-control" name="password" required>
                                <span class="form-text small">Your Strong password</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Repeat Password</label>
                                <input type="password" value="" id="confirm_password" class="form-control" name="confirm_password" required>
                                <span class="form-text small">Repeat your Strong pasword</span>
                            </div>
                            <div class="form-group col-lg-6">
                                <label>Assign Access</label>
                                <select class="select2_demo_1 form-control" style="width: 100%" name="user_access" required>
                                    <option selected disabled >Access / Position</option>
                                    <option value="1">Administrator</option>
                                    <option value="2">Staff member Second Admin</option>
                                    <option value="3">Staff member</option>
                                </select>
                            </div>
                            <!-- <div class="form-group col-lg-12">
                                <label>Security Key</label>
                                <input type="text" value="" id="security_key" class="form-control" name="security_key" required>
                                <span class="form-text small"> <strong class="text text-accent">Note:</strong> Security Key will help you reseting your Password once forgoten</span>
                            </div> -->
                        </div>
                        <div>
                            <button class="btn btn-accent system_color_button_outline">Register</button>
                        </div>
                    </form>
                </div>
            </div>
            </div>






            <div class="col-lg-5">
            <div class="view-header">
                <div class="header-icon">
                    <!-- <i class="pe page-header-icon pe-7s-add-user"></i> -->
                    <i class="pe page-header-icon pe-7s-close fa-spin system_color_text"></i>
                </div>
                <div class="header-title">
                    <h3>
                        Update base country 
                    </h3>
                </div>
            </div>

            <div class="panel panel-filled">
                <center>
                    <div class="panel-body">
                        <div>
                            <div class="form-group">
                                <label for="">Current Country</label>
                                <input type="text" readonly class="form-control text text-center" value="<?php if(!empty($base_country['base_country_name'])){echo $base_country['base_country_name']; }else{echo "No base Country selected"; } ?>" style="border-radius: 0px; width: 300px;"><br>
                                <button class="btn btn-accent btn-sm system_color_button_outline" data-toggle="modal" data-target="#updateBaseCoutry" style="border-radius: 0px;"> Update base country </button>
                            </div>
                        </div>
                    </div>
                </center>
            </div>


            <div class="view-header">
                <div class="header-icon">
                    <!-- <i class="pe page-header-icon pe-7s-add-user"></i> -->
                    <i class="pe page-header-icon pe-7s-close fa-spin system_color_text"></i>
                </div>
                <div class="header-title">
                    <h3>
                        Add from staff members
                    </h3>
                </div>
            </div>

            <div class="panel panel-filled">
                <center>
                    <div class="panel-body">
                        <div>
                        <form method="post" action="<?php echo base_url();?>master/settings/add_user_from_staff" enctype="multipart/form-data">
                            <div class="form-group">
                                <input type="hidden" name="staff" value="selected">
                                <label for="" class="system_color_text">Select User From The List</label>
                                <select name="staff_id" class="form-control">
                                    <?php foreach($staff->result() as $user): ?>
                                        <option value="<?php echo $user->stf_id; ?>"><?php echo $user->first_name; ?> <?php echo $user->last_name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label for="" class="system_color_text">Select user access</label>
                                <select name="user_access" class="form-control">
                                    <option value="1">Administrator</option>
                                    <option value="2">Staff member Second Admin</option>
                                    <option value="3">Staff member</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-accent btn-sm system_color_button_outline" style="border-radius: 0px;"> Confirm User </button>
                        </div>
                        </form>
                    </div>
                </center>
            </div>
            </div>


            <?php endif; ?>
            <?php endif; ?>
            

            <?php if($this->session->userdata('master_logged_in')): ?>
            <?php if($this->session->userdata('user_access') != 1): ?>
            <div class="col-md-12">
                <div class="view-header">
                    <div class="header-icon">
                        <!-- <i class="pe page-header-icon pe-7s-add-user"></i> -->
                        <i class="pe-7s-pen"></i>
                    </div>
                    <div class="header-title">
                        <h3>
                            Staff Account
                        </h3>
                        <small>
                            Update Account information, changes it's all about your profile...
                        </small>
                    </div>
                </div>
                <div class="panel">
                        <div class="panel-body">
                            <table class="table table-vertical-align-middle table-responsive-sm">
                                <thead>
                                <tr>
                                    <th> image </th>
                                    <th> Name </th>
                                    <th> Username </th>
                                    <th> Current Password </th>
                                    <th> New Password </th>
                                    <th> Access </th>
                                    <th class="text-right"> Actions </th>
                                </tr>
                                </thead>
                                    <tbody>
                                        <?php foreach($logins->result() as $login): ?>
                                            <?php if($login->user_id == $this->session->userdata('user_id')): ?>
                                                <form method="post" action="<?php echo base_url();?>master/settings/update_user_by_self/<?php echo $login->user_id; ?>/<?php echo $login->user_image; ?>" enctype="multipart/form-data">
                                                <tr>
                                                    <input type="file" name="userfile" id="updateStaffInfo<?php echo $login->user_id; ?>" style="display: none;">
                                                    <td> <img id="staffBlahUpdate<?php echo $login->user_id; ?>" style="border-radius: 50%;" class="img img-thumbnail" src="<?php echo base_url();?>master_assets/assets/files/img/staff_img/<?php echo $login->user_image; ?>" width="60px" onclick="$('#updateStaffInfo<?php echo $login->user_id; ?>').click()"> </td>
                                                    <td> <div class="small"> <input type="text" name="full_name" class="form-control form-control-sm" value="<?php echo $login->full_name; ?>"> </div> </td>
                                                    <td> <div class="small"> <input type="text" name="username" class="form-control form-control-sm" value="<?php echo $login->username; ?>"> </div> </td>
                                                    <td> <div class="small"> <input type="password" name="current_password" class="form-control form-control-sm" placeholder="Current Password"> </div> </td>
                                                    <td> <div class="small"> <input type="password" name="new_password" class="form-control form-control-sm" placeholder="New Password"> </div> </td>
                                                    <td> 
                                                        <input type="hidden" name="hidden_password" value="<?php echo $login->password; ?>">
                                                        <div class="small">  
                                                            <select class="select2_demo_1 form-control" style="width: 100%" name="user_access" class="form-control form-control-sm">
                                                                <?php if($login->user_access == 1){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Administrator</option>
                                                                <?php }elseif($login->user_access == 2){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Staff member Second Admin</option>
                                                                <?php }elseif($login->user_access == 3){ ?>
                                                                    <option class="text system_color_text" slected value="<?php echo $login->user_access; ?>">Staff member</option>
                                                                <?php }else{ ?>
                                                                    <option disabled >Undefined Access</option>
                                                                <?php } ?>
                                                            </select>
                                                        </div> 
                                                    </td>
                                                    <td>
                                                        <div class="btn-group pull-right">
                                                            <button type="submit" class="btn btn-default btn-xs system_color_button_outline"> Update </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="7"><input type="text" readonly class="form-control system_color_text" value="Here is your Security Key, please keep it coz you may need it in future: <?php echo '\' '.$login->security_key.' \''; ?>"></td>
                                                </tr>
                                                </form>
                                                <script>
                                                    updateStaffInfo<?php echo $login->user_id; ?>.onchange = evt => {
                                                        const [file] = updateStaffInfo<?php echo $login->user_id; ?>.files;
                                                            if(file){
                                                                staffBlahUpdate<?php echo $login->user_id; ?>.src = URL.createObjectURL(file);
                                                            }
                                                    }
                                                </script>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>

                        </div>
                    </div>
            </div>
            <?php endif; ?>
            <?php endif; ?>
        </div>


          
    <script>
        adminPhoto.onchange = evt => {
            const [file] = adminPhoto.files;
                if(file){
                    adminBlah.src = URL.createObjectURL(file);
                }
        }
    </script>
    <script>
        registerStaff.onchange = evt => {
            const [file] = registerStaff.files;
                if(file){
                    staffBlah.src = URL.createObjectURL(file);
                }
        }
    </script>


<?php if($this->session->userdata('master_logged_in')): ?>
    <?php if($this->session->userdata('user_access') == 1): ?>
<div class="modal fade" id="systemSettings" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" action="<?php echo base_url();?>master/settings/change_system/<?php echo $system['setting_id']; ?>" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="form-group"><label>System Name <span class="text system_color_text">*</span></label> <input type="text" name="system_name" value="<?php echo $system['system_name']; ?>" class="form-control form-control-sm" placeholder="System Name" required /></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label>Set Quick helpline (Phone Number)  <span class="text system_color_text">*</span></label> <input type="text" name="quick_contact_phone" value="<?php echo $system['quick_contact_phone']; ?>" class="form-control form-control-sm" placeholder="Quick Helpline" onclick="return confirm('This Phone number will appear to all public users as a quick help contact, press ok to continue !');" required /></div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group"><label> Quick Contact Email <span class="text system_color_text">*</span></label> <input type="email" name="quick_email" value="<?php echo $system['quick_email']; ?>" class="form-control form-control-sm" placeholder="Quick Contact Email" required /></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group"><label> Other Company Email (Optional) <span class="text system_color_text">*</span></label> <input type="email" name="other_email" value="<?php echo $system['other_email']; ?>" class="form-control form-control-sm" placeholder="Other Company Email"/></div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group"><label>Quick Email Reply <small class="text text-warning">'Auto reply to recently enrolled Recruite'</small> (Optional)  <span class="text system_color_text">*</span></label> <textarea name="quick_email_reply" class="form-control form-control-sm" placeholder="Quick Email Reply" id="reply"> <?php echo $system['quick_email_reply']; ?></textarea></div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group"><label>System Color <span class="text system_color_text">*</span></label> <input type="color" name="system_color" value="<?php echo $system['system_color']; ?>" class="form-control form-control-sm" placeholder="System Color" required /></div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group"><label>Top Bar Color <span class="text system_color_text">*</span></label> <input type="color" name="system_top_bar_color" value="<?php echo $system['system_top_bar_color']; ?>" class="form-control form-control-sm" placeholder="System Color" required /></div>
                        </div>

                    </div>
                </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-accent btn-sm system_color_button_outline">Apply Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>