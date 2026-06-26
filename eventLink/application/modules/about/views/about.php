<div class="container mt-6">
    <h1 class="font-light">About - <span class="color-success"><?php echo $about_data['platform_name']; ?></span></h1>
    <p class="lead color-primary">— <?php echo $about_data['tagline']; ?></p>
    <div class="panel panel-light panel-flat">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-tabs-transparent indicator-primary nav-tabs-full nav-tabs-5" role="tablist">
            <li class="nav-item wow fadeInDown animation-delay-6" role="presentation"><a href="index.html#windows" aria-controls="windows" role="tab" data-bs-toggle="tab" class="nav-link withoutripple active"><i class="zmdi zmdi-info"></i> <span class="d-none d-md-inline">About <?php // echo $about_data['platform_name']; ?></span></a></li>
            <li class="nav-item wow fadeInDown animation-delay-4" role="presentation"><a href="index.html#macos" aria-controls="macos" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="icon ion-ios-people"></i> <span class="d-none d-md-inline">Who <?php echo $about_data['platform_name']; ?> is for</span></a></li>
            <li class="nav-item wow fadeInDown animation-delay-2" role="presentation"><a href="index.html#linux" aria-controls="linux" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="fa fa-eye"></i> <span class="d-none d-md-inline">Vision and Mission</span></a></li>
            <li class="nav-item wow fadeInDown animation-delay-4" role="presentation"><a href="index.html#android" aria-controls="android" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="zmdi zmdi-settings"></i> <span class="d-none d-md-inline">Key Features</span></a></li>
            <li class="nav-item wow fadeInDown animation-delay-6" role="presentation"><a href="index.html#ios" aria-controls="ios" role="tab" data-bs-toggle="tab" class="nav-link withoutripple"><i class="icon ion-md-person"></i> <span class="d-none d-md-inline">About Creator</span></a></li>
        </ul>
        <div class="panel-body">
            <!-- Tab panes -->
            <div class="tab-content mt-4">
                <div role="tabpanel" class="tab-pane active show fade" id="windows">
                    <div class="row">
                        <div class="col-lg-6 order-lg-2">
                            <img src="assets/img/main/about/0.png" alt="" class="img-fluid animated zoomIn animation-delay-8">
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <h3 class="text-normal animated fadeInUp animation-delay-4">About <span class="color-success"><?php echo $about_data['platform_name']; ?></span></h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6"><?php echo $about_data['short_description']; ?></p>
                            <hr class="color-success">
                            <h3 class="text-normal animated fadeInUp animation-delay-4">How <span class="color-success"><?php echo $about_data['platform_name']; ?> </span> work ?</h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6">
                                <?php echo preg_replace('/\d+/', '<br> <i class="icon ion-md-pricetag color-success"></i> ', $about_data['how_it_works']); ?>
                            </p>
                            <!-- <div class="">
                                <a href="javascript:void(0)" class="btn btn-info btn-raised animated zoomIn animation-delay-10"><i class="zmdi zmdi-info"></i> More info</a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-raised mr-1 animated zoomIn animation-delay-12"><i class="zmdi zmdi-chart-donut"></i> Action here </a>
                            </div> -->
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="macos">
                    <div class="row">
                        <div class="col-lg-6">
                            <img src="assets/img/main/about/1.png" alt="" class="img-fluid wow animated zoomIn animation-delay-8">
                        </div>
                        <div class="col-lg-6">
                            <h3 class="text-normal wow animated fadeInUp animation-delay-4">Who <span class="color-success"><?php echo $about_data['platform_name']; ?></span> is for ? </h3>
                            <p class="lead lead-md  wow animated fadeInUp animation-delay-6"><?php echo $about_data['who_for']; ?></p>
                            <!-- <div class="">
                                <a href="javascript:void(0)" class="btn btn-info btn-raised wow animated zoomIn animation-delay-10"><i class="zmdi zmdi-info"></i> More info</a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-raised mr-1 wow animated zoomIn animation-delay-12"><i class="zmdi zmdi-chart-donut"></i> Action here </a>
                            </div> -->
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="linux">
                    <div class="row">
                        <div class="col-lg-6 order-lg-2">
                            <img src="assets/img/main/about/2.png" alt="" class="img-fluid animated zoomIn animation-delay-8">
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <h3 class="text-normal animated fadeInUp animation-delay-4"><span class="color-success"><?php echo $about_data['platform_name']; ?></span> Vision </h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6"><?php echo $about_data['vision']; ?></p>
                            <hr class="color-success">
                            <h3 class="text-normal animated fadeInUp animation-delay-4"><span class="color-success"><?php echo $about_data['platform_name']; ?></span> Mission </h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6"><?php echo $about_data['mission']; ?></p>
                            <!-- <div class="">
                                <a href="javascript:void(0)" class="btn btn-info btn-raised animated zoomIn animation-delay-10"><i class="zmdi zmdi-info"></i> More info</a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-raised mr-1 animated zoomIn animation-delay-12"><i class="zmdi zmdi-chart-donut"></i> Action here </a>
                            </div> -->
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="android">
                    <div class="row">
                        <div class="col-lg-6">
                            <img src="assets/img/main/about/3.png" alt="" class="img-fluid animated zoomIn animation-delay-8">
                        </div>
                        <div class="col-lg-6">
                            <!-- <hr class="color-success"> -->
                            <h3 class="text-normal animated fadeInUp animation-delay-4"> <span class="color-success"><?php echo $about_data['platform_name']; ?></span> Key Features </h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6"><?php echo str_replace('•', '<br> <i class="icon ion-md-pricetag color-success"></i> ', $about_data['features']); ?></p>
                            <!-- <div class="">
                                <a href="javascript:void(0)" class="btn btn-info btn-raised animated zoomIn animation-delay-10"><i class="zmdi zmdi-info"></i> More info</a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-raised mr-1 animated zoomIn animation-delay-12"><i class="zmdi zmdi-chart-donut"></i> Action here </a>
                            </div> -->
                        </div>
                    </div>
                </div>
                <div role="tabpanel" class="tab-pane fade" id="ios">
                    <div class="row">
                        <div class="col-lg-6 order-lg-2">
                            <img src="assets/img/main/about/4.png" alt="" class="img-fluid animated zoomIn animation-delay-8">
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <h3 class="text-normal animated fadeInUp animation-delay-4"><span class="color-success"><?php echo $about_data['platform_name']; ?></span> Creator</h3>
                            <p class="lead lead-md animated fadeInUp animation-delay-6">
                                <i class="icon ion-md-finger-print color-success"></i> <?php echo $about_data['created_by']; ?>
                            </p>
                            <p>
                                <?php echo $about_data['creator_description']; ?>
                            </p>

                            <div class="">
                                <a href="javascript:void(0)" class="btn btn-info btn-raised animated zoomIn animation-delay-10"><i class="zmdi zmdi-info"></i> More info</a>
                                <a href="javascript:void(0)" class="btn btn-danger btn-raised mr-1 animated zoomIn animation-delay-12"><i class="zmdi zmdi-chart-donut"></i> Action here </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- panel -->
</div> <!-- container -->