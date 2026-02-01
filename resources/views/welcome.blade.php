<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sadewa</title>

    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: white;
        }

        .logo-container img {
            width: 20cm;
            height: 20cm;
            object-fit: contain;
        }
    </style>
</head>

<body>
    <div class="logo-container">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Sadewa">
    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('login') }}";
        }, 1000);
    </script>
</body>
</html>
