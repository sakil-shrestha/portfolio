<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keyword"
        content="sakil, shrestha, sakil shrestha, portfolio, web developer, web designer, frontend developer, backend developer">
    <meta name="description"
        content="This is Sakil Shrestha's portfolio website showcasing my skills and projects as a web developer.
        Crafting elegant web solutions with Laravel. Passionate about clean architecture and building scalable
        applications that make a difference.">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Portfolio</title>

    {{-- tailwind --}}
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    {{-- <scrip src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />


    <link rel="stylesheet" href="frontend/index.css">
    @vite(['resources/css/app.css','resources/js/app.js'])


</head>

<body>



    <x-navbar />
    <main>
        {{ $slot }}

        <x-about/>
        <x-skill-section/>
        <x-experience-section/>
        <x-project-section/>
        <x-contact-section/>
    </main>

<x-footer-section />
    <script src="frontend/js/mnav.js"></script>



</body>

</html>
