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
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: '#142C4E',
                        accent: '#3478F6',
                        cloud: '#F5F7FA',
                        emerald: '#16A078',
                        ink: '#172B4D',
                        muted: '#64748B',
                        line: '#E2E8F0',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F5F7FA] text-[#172B4D] font-sans antialiased min-h-screen flex flex-col">
    <x-navigation.navbar />

    <main class="flex-1 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @includeIf('components.feedback.alerts')
            {{ $slot }}
        </div>
    </main>

    <footer class="bg-white border-t border-[#E2E8F0] py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-[#64748B]">
            <p>Microjob — Platform Pekerjaan Digital Terpercaya.</p>
            <p>Design System v1.0</p>
        </div>
    </footer>
</body>
</html>
