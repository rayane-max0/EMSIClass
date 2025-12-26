<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EMSIClass') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                box-sizing: border-box;
            }
            
            .gradient-bg {
                background: linear-gradient(135deg, #F9D7D9 0%, #F8B4B8 100%);
            }
            
            .card-hover {
                transition: all 0.3s ease;
            }
            
            .card-hover:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }
            
            .input-field {
                transition: border-color 0.3s ease;
            }
            
            .input-field:focus {
                border-color: #F8B4B8;
                outline: none;
                ring: 2px;
                ring-color: rgba(248, 180, 184, 0.2);
            }
            
            .btn-loading {
                opacity: 0.7;
                cursor: not-allowed;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased h-full bg-gray-50">
        {{ $slot }}
    </body>
</html>
