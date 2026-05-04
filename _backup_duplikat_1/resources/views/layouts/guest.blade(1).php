<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-blue-900 m-0 p-0">
    <div class="flex items-center justify-center min-h-screen">
        {{ $slot }}
    </div>
</body>
</html>

