<?php if($this->session->flashdata('message_sent')):?>
<div class="alert alert-success alert-dismissible">
    <strong>Success!</strong> <?php echo $this->session->flashdata('message_sent'); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>


<?php elseif($this->session->flashdata('message_not_sent')):?>
    <div class="alert alert-danger alert-dismissible">
        <strong>Failed!</strong> <?php echo $this->session->flashdata('message_not_sent'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif ;?>