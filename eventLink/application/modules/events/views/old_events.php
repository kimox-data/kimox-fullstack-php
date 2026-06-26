









<section class="mt-6">
        <div class="container">
            <h2 class="color-success right-line"><?= $title; ?></h2>
            <div class="row masonry-container">




                <?php foreach($old_events as $event): ?>
                    <div class="col-lg-4 col-md-6 mb-4 masonry-item">
                        <div class="card wow fadeInUp">
                            <figure class="ms-thumbnail ms-thumbnail-diagonal ms-thumbnail-dark">
                                <img src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" alt="" class="img-fluid">
                                <figcaption class="ms-thumbnail-caption text-center">
                                    <div class="ms-thumbnail-caption-content">
                                        <h3 class="ms-thumbnail-caption-title <?php echo 'color-'.$event->event_color; ?>"><?php echo $event->event_title; ?></h3>
                                        <?php echo word_limiter($event->event_description, 10); ?>
                                        <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#viewEvent<?php echo $event->event_id; ?>" class="btn btn-<?php echo $event->event_color; ?> btn-raised"><i class="zmdi zmdi-eye"></i> Learn more</a>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
                    </div>





                    <!-- Modal -->
                    <div class="modal" id="viewEvent<?php echo $event->event_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabelxl">
                        <div class="modal-dialog modal-xl animated zoomIn animated-3x" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h3 class="modal-title <?php echo 'color-'.$event->event_color; ?>" id="myModalLabelxl">Historical Event</h3>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"><i class="zmdi zmdi-close"></i></span></button>
                                </div>
                                <div class="modal-body">




                                <div class="row">
                                    <div class="col-md-6">
                                        <div id="carousel-product" class="ms-carousel ms-carousel-thumb carousel slide animated zoomInUp animation-delay-5" data-bs-ride="carousel" data-bs-interval="0">
                                            <div class="card card-body">
                                                <div class="carousel-inner" role="listbox">
                                                    <div class="carousel-item active">
                                                        <img 
                                                            src="<?php echo base_url();?>assets/img/events/<?php echo $event->event_image; ?>" 
                                                            class="img-fluid w-100" 
                                                            alt="Event Image"
                                                            style="object-fit: cover; max-height: 400px;"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-sm-12 mb-4">
                                        <div class="card animated zoomInDown animation-delay-5 h-100">
                                            <div class="card-body">
                                                <h2 class="h4 text-wrap"><?php echo $event->event_title; ?> <span><strong><a href="https://api.whatsapp.com/send?text=<?php echo base_url().'events/filter_e/'.$event->event_id; ?>" target="_blank" class="pull-right <?php echo 'color-'.$event->event_color; ?>">Share <i class="zmdi zmdi-share"></i></a></strong></span></h2>

                                                <div class="mb-3 mt-4">
                                                    <div class="row align-items-center">
                                                        <div class="col-sm-6">
                                                            <span class="d-flex gap-1">
                                                                <?php for ($i = 0; $i < 5; $i++): ?>
                                                                    <i class="zmdi zmdi-hc-lg zmdi-star <?php echo 'color-'.$event->event_color; ?>"></i>
                                                                <?php endfor; ?>
                                                            </span>
                                                        </div>
                                                        <div class="col-sm-6 text-sm-end text-start mt-2 mt-sm-0">
                                                            <h2 class="<?php echo 'color-'.$event->event_color; ?> no-m text-normal">
                                                                <span class="badge badge-<?php echo $event->event_color; ?>">
                                                                    <?php // echo $event->event_status; ?>
                                                                    Ended
                                                                </span>
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- <p class="lead text-wrap"><?php // echo $event->event_description; ?></p> -->
                                                <?php echo $event->event_description; ?>
                                                <hr class="<?php echo 'color-'.$event->event_color; ?>">

                                                <ul class="list-unstyled small">
                                                    <li><strong>LOCATION: </strong><?php echo $event->event_location; ?></li>
                                                    <li class="mb-2">
                                                        <strong>START DATE:</strong> <?php echo $event->event_start_date; ?> |
                                                        <strong>START TIME:</strong> <?php echo $event->event_start_time; ?>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong>END DATE:</strong> <?php echo $event->event_end_date; ?> |
                                                        <strong>END TIME:</strong> <?php echo $event->event_end_time; ?>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">STANDARD</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo '00' ?></strong></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">VIP</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo '00'; ?></strong></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong><span class="badge badge-<?php echo $event->event_color; ?>">VVIP</span> TICKETS AVAILABLE:</strong>
                                                        <span class="<?php echo 'color-'.$event->event_color; ?>"><strong><?php echo '00'; ?></strong></span>
                                                    </li>
                                                </ul>

                                                <hr class="<?php echo 'color-'.$event->event_color; ?>">

                                                <ul class="list-unstyled small">
                                                    <li class="mb-2">
                                                        <strong>PUBLIC ACCOUNT NUMBER:</strong>
                                                        <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo 'Confidential'; ?></span>
                                                    </li>
                                                    <li class="mb-2">
                                                        <strong>PUBLIC ACCOUNT NAMES:</strong>
                                                        <span class="badge badge-<?php echo $event->event_color; ?>"><?php echo 'Confidential'; ?></span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                                        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                    </div>

                                        <!-- <div class="card card-<?php // echo $event->event_color; ?> animated fadeInUp animation-delay-10">
                                            <div class="card-body overflow-hidden text-center">
                                                <i class="fa fa-5x mr-2 fa-cc-paypal" aria-hidden="true"></i>
                                                <i class="fa fa-5x mr-2 fa-cc-visa" aria-hidden="true"></i>
                                                <i class="fa fa-5x mr-2 fa-cc-mastercard" aria-hidden="true"></i>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>

                                </div>
                            </div>
                        </div>




                    </div>
                    </div>


                    
                <?php endforeach; ?>




        
        </div>
    </div>
</section>


<script>
    function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('imagePreviewbook');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>