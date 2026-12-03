<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <title>{{ $title ?? 'E-Rapor' }}</title>
</head>
<body>
    <x-navbar></x-navbar>
    <x-header>{{$title}}</x-header>

    <main>
        <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
         {{ $slot  }}
        </div>        
    </main>

</body>
</html>