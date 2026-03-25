<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        .hero-text {
            font-size: clamp(3.5rem, 10vw, 7.5rem);
            line-height: 0.85;
            letter-spacing: -0.05em; /* Tighter for that Promax feel */
            font-weight: 900;
            text-transform: uppercase;
        }
    </style>
</head>

<body class="bg-[#f0ecec] min-h-screen flex items-center justify-center p-4 lg:p-10">

    <div class="bg-white w-full max-w-[1400px] shadow-2xl overflow-hidden relative">

        @include('partials.userHeader')

      <div>
        @yield('content')
      </div>

        @include('partials.userFooter')

    </div>

</body>

</html>
