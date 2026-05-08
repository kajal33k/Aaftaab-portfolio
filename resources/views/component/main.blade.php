<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>RAVI AAFTAAB | Music Portfolio</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">

     <!-- GOOGLE FONT -->
<link href="https://fonts.googleapis.com/css2?family=Allura&display=swap" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://site-assets.fontawesome.com/releases/v6.5.1/css/all.css">

    <style>
        *{
            font-family: 'Oswald ', 'Inter', sans-serif;
            font-weight: normal;
        }

        body{
            background:#000;
            overflow-x:hidden;
        }

        .gold-line{
            width:6px;
            border-radius:999px;
            background:#ffb000;
            animation:wave 1.8s infinite ease-in-out;
        }

        @keyframes wave{
            0%,100%{
                height:20px;
            }
            50%{
                height:60px;
            }
        }

        .noise{
            background-image:
            radial-gradient(circle at top, rgba(255,0,0,0.15), transparent 30%),
            radial-gradient(circle at bottom right, rgba(255,176,0,0.08), transparent 30%);
        }

        .glass{
            backdrop-filter: blur(20px);
        }

        .card-hover{
            transition:all .4s ease;
        }

        .card-hover:hover{
            transform:translateY(-6px);
            border-color:rgba(255,176,0,.3);
        }

        .hero-shadow{
            box-shadow:
            0 0 120px rgba(255,0,0,.18),
            0 0 40px rgba(255,176,0,.08);
        }
    </style>
</head>

<body class="text-white">


@include('component.header')


@yield('content')


@include('component.footer')



</body>
</html>