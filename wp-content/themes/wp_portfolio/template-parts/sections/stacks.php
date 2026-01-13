<section id="stacks" class="stacks">
    <div class="container-fluid py-5">
        <h2 class="text-center mb-5">Minhas Principais Stacks</h2>
        <?php
        $dir = get_template_directory() . '/assets/images/logos/';
        $url = get_template_directory_uri() . '/assets/images/logos/';
        $images = glob($dir . '*.{jpg,jpeg,png,webp,svg}', GLOB_BRACE);
        $per_slide = 3;
        ?>
        <?php if ($images) : ?>
            <div id="carouselStacks" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="false" data-bs-touch="true" data-bs-wrap="true">
                <div class="carousel-inner">
                    <?php
                    $chunks = array_chunk($images, $per_slide);
                    foreach ($chunks as $slide_index => $group) :
                    ?>
                        <div class="carousel-item <?php echo $slide_index === 0 ? 'active' : ''; ?>">
                            <div class="row justify-content-center align-items-center">
                                <?php foreach ($group as $image) :
                                    $filename = basename($image);
                                ?>
                                    <div class="col-4 text-center">
                                        <img title="Stack" alt="Stack" src="<?php echo esc_url($url . $filename); ?>" class="img-fluid logo-carousel" alt="<?php echo esc_attr(pathinfo($filename, PATHINFO_FILENAME)); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselStacks" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselStacks" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>