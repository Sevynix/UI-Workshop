<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mofe Coffee</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-white text-gray-900 font-sans antialiased min-h-screen flex flex-col">
    <x-header />
    
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>