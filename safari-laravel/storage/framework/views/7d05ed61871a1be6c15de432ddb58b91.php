<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="اكتشف محافظات كوردستان وأجمل وجهاتها السياحية والطبيعية والتراثية.">

    <title>محافظات كوردستان | Safari Kurdistan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/governorates.css')); ?>">
</head>

<body class="governorates-page">

    <!-- Header -->
    <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- Hero Section -->
    <section class="gov-hero">

        <div class="gov-hero-decoration gov-decoration-one"></div>
        <div class="gov-hero-decoration gov-decoration-two"></div>

        <div class="gov-hero-content">

            <span class="gov-eyebrow">
                DISCOVER KURDISTAN
            </span>

            <h1>
                اكتشف محافظات كوردستان
            </h1>

            <p>
                أربع محافظات، وتجارب سياحية وطبيعية وثقافية لا تُنسى.
            </p>

            <a href="#governorates" class="gov-hero-button">
                استكشف المحافظات
                <span>←</span>
            </a>

        </div>

    </section>


    <!-- Governorates Introduction -->
    <section class="gov-intro" id="governorates">

        <div class="gov-container">

            <span class="gov-section-label">
                DISCOVER THE REGION
            </span>

            <h2>
                اكتشف كوردستان حسب المحافظة
            </h2>

            <p>
                تعرّف على محافظات كوردستان واكتشف أبرز معالمها
                ووجهاتها السياحية والطبيعية.
            </p>

        </div>

    </section>


    <!-- Governorates Cards -->
    <section class="gov-cards-section">

        <div class="gov-container">

            <div class="governorates-grid">

                <?php $__currentLoopData = $governorates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $governorate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <?php
                        $firstDestination = $governorate->destinations->first();
                    ?>

                    <article class="governorate-card">

                        <div class="governorate-image-wrapper">

                            <?php if($firstDestination && $firstDestination->image): ?>

                                <img
                                    src="<?php echo e(asset($firstDestination->image)); ?>"
                                    alt="<?php echo e($governorate->name); ?>"
                                    class="governorate-image"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="governorate-image-placeholder">
                                    <?php echo e($governorate->name); ?>

                                </div>

                            <?php endif; ?>

                        </div>

                        <div class="governorate-content">

                            <span class="governorate-label">
                                محافظة
                            </span>

                            <h3>
                                <?php echo e($governorate->name); ?>

                            </h3>

                            <div class="governorate-divider"></div>

                            <p>
                                اكتشف الوجهات السياحية في
                                <?php echo e($governorate->name); ?>.
                            </p>

                            <a
                                href="#governorate-<?php echo e($governorate->id); ?>"
                                class="governorate-link"
                            >
                                استكشف الوجهات
                                <span>←</span>
                            </a>

                        </div>

                    </article>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>

        </div>

    </section>


    <!-- Destinations Section -->
    <section class="gov-destinations-section" id="all-destinations">

        <div class="gov-container">

            <div class="gov-destinations-heading">

                <span class="gov-section-label">
                    EXPLORE THE PLACES
                </span>

                <h2>
                    الوجهات السياحية
                </h2>

                <p>
                    اكتشف أجمل الأماكن السياحية والطبيعية
                    والتراثية في محافظات كوردستان.
                </p>

            </div>


            <?php $__currentLoopData = $governorates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $governorate): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div
                    class="gov-destination-group"
                    id="governorate-<?php echo e($governorate->id); ?>"
                >

                    <div class="gov-destination-group-heading">

                        <h3>
                            <?php echo e($governorate->name); ?>

                        </h3>

                        <span>
                            <?php echo e($governorate->destinations->count()); ?>

                            وجهة
                        </span>

                    </div>


                    <?php if($governorate->destinations->isNotEmpty()): ?>

                        <div class="gov-destinations-grid">

                            <?php $__currentLoopData = $governorate->destinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $destination): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                <article class="gov-destination-card">

                                    <a
                                        href="<?php echo e(route('destinations.show', $destination->id)); ?>"
                                        class="gov-destination-link"
                                    >

                                        <div class="gov-destination-image-wrapper">

                                            <?php if($destination->image): ?>

                                                <img
                                                    src="<?php echo e(asset($destination->image)); ?>"
                                                    alt="<?php echo e($destination->name); ?>"
                                                    class="gov-destination-image"
                                                    loading="lazy"
                                                >

                                            <?php else: ?>

                                                <div class="gov-destination-placeholder">
                                                    <?php echo e($destination->name); ?>

                                                </div>

                                            <?php endif; ?>

                                        </div>

                                        <div class="gov-destination-content">

                                            <h4>
                                                <?php echo e($destination->name); ?>

                                            </h4>

                                            <p>
                                                <?php echo e($destination->description); ?>

                                            </p>

                                            <span class="gov-details-button">
                                                عرض التفاصيل
                                                <span>←</span>
                                            </span>

                                        </div>

                                    </a>

                                </article>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </div>

                    <?php else: ?>

                        <p class="gov-no-destinations">
                            لا توجد وجهات مسجلة لهذه المحافظة حالياً.
                        </p>

                    <?php endif; ?>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </section>


    <!-- Footer -->
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
</body>
</html><?php /**PATH C:\Users\ra201\OneDrive\Desktop\safari\safari-laravel\resources\views/governorates/index.blade.php ENDPATH**/ ?>