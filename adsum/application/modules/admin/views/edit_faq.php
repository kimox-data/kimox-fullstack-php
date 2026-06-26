<?php echo validation_errors(); ?>
<form action="<?php echo base_url();?>admin/faqs/update_faq" method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-lg-9">
        <div class="form-group">
            <label for=""> Question <span class="text text-warning">*</span></label>
            <input type="text" name="faq_question" class="form-control" value="<?php echo $faq['faq_question']; ?>" placeholder="Question" style="border-radius: 0px;">
            <input type="hidden" name="faq_id" class="form-control" value="<?php echo $faq['faq_id']; ?>">
        </div>
    </div>
    <div class="col-lg-3">
        <div class="form-group">
            <label for=""> Choose Status <span class="text text-warning">*</span></label>
            <select name="faq_status" class="form-control" id="" style="border-radius: 0px;">
                <option selected value="">hide</option>
                <option value="show">show</option>
            </select>
        </div>
    </div>
    <div class="col-lg-12">
        <div class="form-group">
            <label for=""> Answer <span class="text text-warning">*</span></label>
            <textarea type="text" name="faq_answer" class="form-control" placeholder="Answer" style="border-radius: 0px;"><?php echo $faq['faq_answer']; ?></textarea>
        </div>
    </div>

    <div class="col-lg-12">
        <button type="submit" class="btn btn-outline-warning btn-sm float-right">Update Faq</button>
    </div>
</div>
</form>
