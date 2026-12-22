<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Доступ запрещён | {{ config('app.name', 'SteelLine') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <div class="flex min-h-screen flex-col items-center justify-center px-6 text-center">
        <div class="max-w-md rounded-2xl border border-zinc-200 bg-white p-8 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <p class="text-sm font-semibold uppercase tracking-wider text-red-600 dark:text-red-400">
                Ошибка 403
            </p>
            <h1 class="mt-2 text-2xl font-bold tracking-tight">
                Доступ запрещён
            </h1>
            <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-400">
                У вашей учётной записи недостаточно прав для просмотра этой страницы.
            </p>
            <div class="mt-6">
                <flux:button href="{{ url('/') }}" variant="primary">
                    На главную страницу
                </flux:button>
            </div>
        </div>
    </div>
    @fluxScripts
</body>
</html>
