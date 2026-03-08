<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Edgar Piscinas - Construção e Manutenção')</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-900">
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-pool-blue rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <span class="text-xl font-bold tracking-tight text-pool-blue font-heading uppercase">Edgar Piscinas</span>
            </a>
            
            <nav class="hidden md:flex space-x-8 items-center">
                <a href="/" class="text-sm font-semibold hover:text-pool-blue transition-colors">Início</a>
                <a href="/servicos" class="text-sm font-semibold hover:text-pool-blue transition-colors">Serviços</a>
                <a href="/loja" class="text-sm font-semibold hover:text-pool-blue transition-colors">Loja</a>
                <a href="/sobre" class="text-sm font-semibold hover:text-pool-blue transition-colors">Sobre Nós</a>
                <a href="/galeria" class="text-sm font-semibold hover:text-pool-blue transition-colors">Galeria</a>
                <a href="https://wa.me/2449XXXXXXXX?text=Olá,%20gostaria%20de%20pedir%20um%20orçamento." target="_blank" class="bg-pool-blue text-white px-5 py-2 rounded-full text-sm font-bold hover:bg-blue-700 transition-all shadow-lg hover:shadow-pool-blue/30">Pedir Orçamento</a>
            </nav>
            
            <button class="md:hidden text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-gray-800 pb-12">
            <div class="space-y-4">
                <span class="text-2xl font-bold tracking-tight text-white font-heading uppercase">Edgar Piscinas</span>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Especialistas em construção, manutenção e equipamentos de piscinas em Angola. Transformamos o seu espaço de lazer.
                </p>
            </div>
            <div>
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-pool-blue">Links Úteis</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-white transition-colors">Início</a></li>
                    <li><a href="/servicos" class="hover:text-white transition-colors">Serviços</a></li>
                    <li><a href="/loja" class="hover:text-white transition-colors">Loja</a></li>
                    <li><a href="/galeria" class="hover:text-white transition-colors">Galeria</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-pool-blue">Serviços</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>Construção de Piscinas</li>
                    <li>Manutenção Preventiva</li>
                    <li>Tratamento de Água</li>
                    <li>Equipamentos e Materiais</li>
                </ul>
            </div>
            <div>
                <h4 class="font-bold mb-6 uppercase text-sm tracking-widest text-pool-blue">Contactos</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-pool-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Luanda, Angola</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-pool-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>+244 9XX XXX XXX</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container mx-auto px-4 mt-8 flex flex-col md:flex-row justify-between items-center text-gray-500 text-xs">
            <p>&copy; {{ date('Y') }} Edgar Piscinas. Todos os direitos reservados.</p>
            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white transition-colors">Termos</a>
                <a href="#" class="hover:text-white transition-colors">Privacidade</a>
            </div>
        </div>
    </footer>
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/2449XXXXXXXX" target="_blank" class="fixed bottom-8 right-8 z-[100] group flex items-center">
        <!-- Tooltip/Label -->
        <span class="max-w-0 overflow-hidden whitespace-nowrap bg-white text-pool-blue font-bold text-sm px-0 py-2 rounded-l-full shadow-xl transition-all duration-500 group-hover:max-w-xs group-hover:px-6 mr-[-20px] pr-8 border border-pool-blue/10">
            Fale Connosco
        </span>
        <!-- Button Icon -->
        <div class="relative w-16 h-16 bg-[#25D366] text-white rounded-full flex items-center justify-center shadow-2xl transition-transform duration-300 group-hover:scale-110 group-active:scale-95">
            <!-- Pulsing Ring -->
            <div class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-20"></div>
            <svg class="w-8 h-8 relative z-10" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
        </div>
    </a>
</body>
</html>
