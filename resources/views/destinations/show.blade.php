
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $destination->name }} | Safari Kurdistan</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <h1>{{ $destination->name }}</h1>

    @if ($destination->image)
        <img
            src="{{ asset($destination->image) }}"
            alt="{{ $destination->name }}"
            class="destination-detail-image"
        >
    @endif

    <h2>معلومات الوجهة السياحية</h2>

    <p>
        {{ $destination->description }}
    </p>

    <p>
        المحافظة:
        {{ $destination->governorate->name }}
    </p>

    <a href="{{ url('/governorates') }}">العودة إلى المحافظات</a>

</body>
</html>
