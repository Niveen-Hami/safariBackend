
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="اكتشف محافظات كوردستان وأجمل وجهاتها السياحية والطبيعية والتراثية.">

    <title>محافظات كوردستان | Safari Kurdistan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/governorates.css') }}">

</head>

<body>

    <!-- Header -->
    <header class="gov-header">

        <div class="gov-header-inner">

            <a href="/" class="gov-brand">
                <span class="gov-logo">SK</span>
                <span class="gov-brand-name">Safari Kurdistan</span>
            </a>

            <button class="gov-menu-button" type="button">
                <span>☰</span>
                القائمة
            </button>

        </div>

    </header>


    <!-- Hero Section -->
    <section class="gov-hero">

        <div class="gov-hero-content">

            <span class="gov-eyebrow">
                DISCOVER KURDISTAN
            </span>

            <h1>اكتشف محافظات كوردستان</h1>

            <p>
                أربع محافظات، وتجارب سياحية وطبيعية وثقافية لا تُنسى.
            </p>

            <a href="#governorates" class="gov-hero-button">
                استكشف المحافظات ←
            </a>

        </div>

    </section>


    <!-- Intro Section -->
    <section class="gov-intro" id="governorates">

        <span class="gov-intro-label">
            DISCOVER THE REGION
        </span>

        <h2>اكتشف كوردستان حسب المحافظة</h2>

        <p>
            تعرّف على محافظات كوردستان واكتشف أبرز معالمها
            ووجهاتها السياحية والطبيعية.
        </p>

    </section>


    <!-- Governorates Section -->
    <section class="governorates-section">

        <div class="container">

            <div class="governorates-grid">

                @foreach ($governorates as $governorate)

                    <article class="governorate-card">

                        @if ($governorate->destinations->first() &&
                             $governorate->destinations->first()->image)

                            <img
                                src="{{ asset($governorate->destinations->first()->image) }}"
                                alt="{{ $governorate->name }}"
                                class="governorate-image"
                                loading="lazy"
                            >

                        @endif

                        <div class="governorate-content">

                            <span class="governorate-label">
                                محافظة
                            </span>

                            <h3>{{ $governorate->name }}</h3>

                            <p>
                                اكتشف الوجهات السياحية في
                                {{ $governorate->name }}.
                            </p>

                            <a
                                href="#governorate-{{ $governorate->id }}"
                                class="governorate-link"
                            >
                                استكشف الوجهات ←
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    <!-- Destinations Section -->
    <section class="governorates-section destinations-section">

        <div class="container">

            <div class="destinations-heading">

                <span class="gov-intro-label">
                    EXPLORE THE PLACES
                </span>

                <h2>الوجهات السياحية</h2>

                <p>
                    اكتشف أجمل الأماكن السياحية في محافظات كوردستان.
                </p>

            </div>


            @foreach ($governorates as $governorate)

                <div
                    class="governorate-destinations"
                    id="governorate-{{ $governorate->id }}"
                >

                    <h2 class="governorate-destinations-title">
                        {{ $governorate->name }}
                    </h2>


                    <ul class="destinations-grid">

                        @foreach ($governorate->destinations as $destination)

                            <li class="destination-card">

                                <a
                                    href="{{ route('destinations.show', $destination->id) }}"
                                    class="destination-link"
                                >

                                    @if ($destination->image)

                                        <img
                                            src="{{ asset($destination->image) }}"
                                            alt="{{ $destination->name }}"
                                            class="destination-image"
                                            loading="lazy"
                                        >

                                    @endif

                                    <strong>
                                        {{ $destination->name }}
                                    </strong>

                                    <p>
                                        {{ $destination->description }}
                                    </p>

                                    <span class="details-button">
                                        عرض التفاصيل
                                    </span>

                                </a>

                            </li>

                        @endforeach

                    </ul>

                </div>

            @endforeach

        </div>

    </section>


    <!-- Footer -->
    <footer class="destination-footer">

        <p>
            © {{ date('Y') }} Safari Kurdistan
            - جميع الحقوق محفوظة
        </p>

    </footer>

</body>
</html>
