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
                background-color: #09090b !important; /* Hitam pekat */
                color: #f4f4f5 !important;
                font-family: 'Figtree', sans-serif;
            }
            .guest-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                items-center: center;
                background-color: #09090b;
                align-items: center;
                padding-top: 1.5rem;
            }
            .card-dark {
                width: 100%;
                max-width: 28rem;
                margin-top: 1.5rem;
                padding: 1.5rem;
                background-color: #18181b !important; /* Kotak abu-abu gelap */
                border: 1px solid #27272a;
                border-radius: 0.75rem;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5);
            }
            .brand-logo {
                font-size: 1.875rem;
                font-weight: 800;
                color: #ffffff;
                text-decoration: none;
                letter-spacing: 0.05em;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="guest-container">
            <div>
                <a href="/" class="brand-logo">
                    メモパッド💻Memopad
 
                </a>
            </div>

            <div class="card-dark">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>