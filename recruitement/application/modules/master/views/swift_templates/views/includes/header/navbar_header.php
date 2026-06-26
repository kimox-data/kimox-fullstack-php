        
        <div class="navbar-header">
            <div id="mobile-menu">
                <div class="left-nav-toggle">
                    <a href="#">
                        <i class="stroke-hamburgermenu"></i>
                    </a>
                </div>
            </div>
            <?php if(strlen($system['system_name']) > 5){ ?>
                <?php if(strlen($system['system_name']) > 7){ $name = explode(' ', $system['system_name']." "); ?>
                    <a class="navbar-brand system_color_bg" href="<?php echo base_url();?>master/dashboard"> <strong style="font-size: 8px;"><?php echo $name[0]; ?></strong> <span><i class="pe-7s-plane text-white main-navbar-icon"> </i></span> </a>
                <?php }else{ ?>
                    <a class="navbar-brand system_color_bg" href="<?php echo base_url();?>master/dashboard"> <small style="font-size: 10px;"><?php echo $system['system_name']; ?></small> <span><i class="pe-7s-plane text-white main-navbar-icon"> </i></span> </a>
                <?php } ?>
            <?php }else{ ?>
                <a class="navbar-brand system_color_bg" href="<?php echo base_url();?>master/dashboard"> <?php echo $system['system_name']; ?> <span><i class="pe-7s-plane text-white main-navbar-icon"> </i></span> </a>
            <?php } ?>
        </div>