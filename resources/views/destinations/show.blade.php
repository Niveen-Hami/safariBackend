<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $destination->name }} | Safari Kurdistan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/governorates.css') }}">
    <link rel="stylesheet" href="{{ asset('css/destination-details.css') }}">
</head>

<body class="destination-details-page">

    <!-- Header -->
    @include('partials.header')


    <!-- Destination Details -->
    <main class="destination-details">

        <div class="details-container">

            <a href="{{ url('/governorates') }}" class="back-link">
                ← العودة إلى المحافظات
            </a>

            <div class="destination-details-card">

                @if ($destination->image)
                    <div class="details-image-wrapper">
                        <img
                            src="{{ asset($destination->image) }}"
                            alt="{{ $destination->name }}"
                            class="details-image"
                        >
                    </div>
                @endif

                <div class="details-content">

                    <span class="details-label">
                        اكتشف كوردستان
                    </span>

                    <h1>{{ $destination->name }}</h1>

                    <div class="details-divider"></div>

                    <h2>معلومات الوجهة السياحية</h2>

                    <p class="details-description">
                        {{ $destination->description }}
                    </p>

                    <div class="details-governorate">
                        <span>المحافظة:</span>
                        <strong>
                            {{ $destination->governorate->name ?? 'غير محددة' }}
                        </strong>
                    </div>

                    <a href="{{ url('/governorates') }}" class="details-back-button">
                        العودة إلى المحافظات
                    </a>

                </div>

            </div>

        </div>

    </main>


    <!-- Footer -->
    @include('partials.footer')

</body>
</html>