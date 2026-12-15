@props(['title' => 'Microjob'])

<!DOCTYPE html>
<html lang="id" class="scroll-smooth motion-reduce:scroll-auto">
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
                }
            }
        }

        if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js');
        }
    </script>
    <style>
        .js .reveal {
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .6s cubic-bezier(.22, 1, .36, 1), transform .6s cubic-bezier(.22, 1, .36, 1);
            transition-delay: var(--d, 0ms);
        }
        .js .reveal.is-visible {
            opacity: 1;
            transform: none;
        }
    </style>
</head>
<body class="bg-[#F5F7FA] text-[#172B4D] font-sans antialiased min-h-screen flex flex-col">
    <x-navigation.navbar />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-navigation.footer />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var header = document.querySelector('header');
            var onScroll = function () {
                if (header) header.classList.toggle('shadow-sm', window.scrollY > 8);
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            if (!document.documentElement.classList.contains('js')) return;

            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
        });
    </script>
</body>
</html>
