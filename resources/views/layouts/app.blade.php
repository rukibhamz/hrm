<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Tailwind CDN & Config -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            brand: {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                500: '#0ea5e9',
                                600: '#0284c7', // Sky Blue (Primary)
                                700: '#0369a1',
                                800: '#075985',
                                900: '#0c4a6e',
                            }
                        },
                        fontFamily: {
                            sans: ['Poppins', 'Montserrat', 'sans-serif'],
                        }
                    }
                }
            }
        </script>

        <!-- Fonts: Poppins & Montserrat -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Alpine.js (Required for Breeze) -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <meta name="theme-color" content="#0284c7">
        <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

        <style>
            body { font-family: 'Poppins', 'Montserrat', sans-serif; }
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 h-screen overflow-hidden flex">
        
        <!-- Sidebar Navigation -->
        @include('layouts.sidebar')

        <!-- Mobile & Tablet Menu Overlay (to be implemented if needed, using standard Breeze Nav for now on mobile) -->

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden md:ml-64">
            
            <!-- Top Navigation (User Menu Only for Desktop, Full Menu for Mobile) -->
            @include('layouts.navigation')

            <!-- Main Content Scroll Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                
                <!-- Page Heading (Optional) -->
                @isset($header)
                    <header class="bg-white shadow-sm border-b border-gray-100 py-6 px-6 lg:px-8">
                        {{ $header }}
                    </header>
                @endisset

                {{ $slot }}
            </main>
        </div>

        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js')
                        .then(registration => {
                            console.log('ServiceWorker registration successful with scope: ', registration.scope);
                        })
                        .catch(err => {
                            console.log('ServiceWorker registration failed: ', err);
                        });
                });
            }
        </script>
    </body>
</html>
