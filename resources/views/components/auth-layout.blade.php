@props(['title' => 'Microjob'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } }
        }
    </script>
</head>
<body class="min-h-screen bg-[#F5F7FA] font-sans text-[#172B4D] antialiased">
    <div class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-center px-4 py-10">
        <a href="/" class="mx-auto mb-8 flex items-center gap-2 rounded text-xl font-bold text-[#142C4E] focus:outline-none focus:ring-2 focus:ring-[#3478F6]">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#142C4E] text-white">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            </span>
            Microjob
        </a>

        <div class="rounded-xl border border-[#E2E8F0] bg-white p-6 sm:p-8">
            @if ($errors->has('google'))
                <div role="alert" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ $errors->first('google') }}
                </div>
            @endif

            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-[#64748B]">&copy; 2026 Microjob</p>
    </div>
</body>
</html>
