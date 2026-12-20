<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo e($destination->name); ?> | Safari Kurdistan</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/governorates.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/destination-details.css')); ?>">
</head>

<body class="destination-details-page">

    <!-- Header -->
    <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>


    <!-- Destination Details -->
    <main class="destination-details">

        <div class="details-container">

            <a href="<?php echo e(url('/governorates')); ?>" class="back-link">
                ← العودة إلى المحافظات
            </a>

            <div class="destination-details-card">

                <?php if($destination->image): ?>
                    <div class="details-image-wrapper">
                        <img
                            src="<?php echo e(asset($destination->image)); ?>"
                            alt="<?php echo e($destination->name); ?>"
                            class="details-image"
                        >
                    </div>
                <?php endif; ?>

                <div class="details-content">

                    <span class="details-label">
                        اكتشف كوردستان
                    </span>

                    <h1><?php echo e($destination->name); ?></h1>

                    <div class="details-divider"></div>

                    <h2>معلومات الوجهة السياحية</h2>

                    <p class="details-description">
                        <?php echo e($destination->description); ?>

                    </p>

                    <div class="details-governorate">
                        <span>المحافظة:</span>
                        <strong>
                            <?php echo e($destination->governorate->name ?? 'غير محددة'); ?>

                        </strong>
                    </div>

                    <a href="<?php echo e(url('/governorates')); ?>" class="details-back-button">
                        العودة إلى المحافظات
                    </a>

                </div>

            </div>

        </div>

    </main>


    <!-- Footer -->
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>
</html><?php /**PATH C:\Users\ra201\OneDrive\Desktop\safari\safari-laravel\resources\views/destinations/show.blade.php ENDPATH**/ ?>