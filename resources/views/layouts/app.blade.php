<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GDocsLike') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            body {
                background-color: #09090b !important; /* Hitam Pekat */
                color: #f4f4f5 !important; /* Putih Abu-abu */
                font-family: 'Figtree', sans-serif;
                margin: 0;
            }
            .min-h-screen {
                min-height: 100vh;
                background-color: #09090b;
            }
            header {
                background-color: #18181b !important; /* Abu-abu Gelap */
                border-bottom: 1px solid #27272a !important;
            }
            h2 {
                color: #ffffff !important;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen">
            
            @include('layouts.navigation')

            @isset($header)
                <header class="shadow py-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>