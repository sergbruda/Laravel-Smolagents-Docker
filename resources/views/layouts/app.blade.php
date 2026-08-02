<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    </head>
<!-- Красивые Toast уведомления -->
<div style="position: fixed; top: 20px; right: 20px; z-index: 9999;"
     x-data="{ show: false, message: '' }"
     x-init="
         @message-saved.window='message = $event.detail; show = true; setTimeout(() => show = false, 3000)';
         <?php if(session('success')): ?>
             message = '{{ session('success') }}';
             show = true;
             setTimeout(() => show = false, 3000);
         <?php endif; ?>
     "
     x-show="show"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 transform translate-x-10"
     x-transition:enter-end="opacity-100 transform translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 transform translate-x-0"
     x-transition:leave-end="opacity-0 transform translate-x-10"
     class="bg-green-600 text-white px-6 py-3 rounded-lg shadow-2xl flex items-center space-x-2">
    <span>✅</span>
    <span x-text="message"></span>
</div>
    <body>
        <div class="container">
            @include('layouts.navigation')
        </div>

        <main class="container">
            @yield('content')
        </main>
    </body>
</html>
