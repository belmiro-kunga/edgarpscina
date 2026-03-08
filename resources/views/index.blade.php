@extends('layouts.app')

@section('title', 'Edgar Piscinas - Início')

@section('content')
<!-- Hero Section -->
<section class="relative h-[80vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Piscina de Luxo" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-900/80 to-transparent"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-2xl text-white space-y-6">
            <span class="inline-block px-4 py-1 bg-pool-orange text-white text-xs font-bold uppercase tracking-widest rounded-full">Especialistas em Piscinas</span>
            <h1 class="text-5xl md:text-7xl font-bold leading-tight font-heading">Construímos o seu <span class="text-pool-orange">Refúgio</span> Particular</h1>
            <p class="text-lg text-blue-50 opacity-90 max-w-lg">
                Da fundação ao primeiro mergulho. Qualidade impecável, manutenção profissional e os melhores materiais para a sua piscina em Angola.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="https://wa.me/2449XXXXXXXX?text=Olá,%20gostaria%20de%20saber%20mais%20sobre%20os%20vossos%20serviços." target="_blank" class="bg-pool-blue hover:bg-blue-700 text-white px-8 py-4 rounded-full font-bold transition-all shadow-xl hover:shadow-pool-blue/40">Pedir Orçamento</a>
                <a href="/loja" class="bg-white hover:bg-gray-100 text-pool-blue px-8 py-4 rounded-full font-bold transition-all">Ver Loja</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-12 bg-white border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl font-bold text-pool-blue font-heading mb-1">+15</div>
                <div class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Anos de Experiência</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-pool-blue font-heading mb-1">+400</div>
                <div class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Piscinas Construídas</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-pool-blue font-heading mb-1">+1200</div>
                <div class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Clientes Satisfeitos</div>
            </div>
            <div class="text-center">
                <div class="text-4xl font-bold text-pool-blue font-heading mb-1">24/7</div>
                <div class="text-sm text-gray-500 uppercase tracking-wider font-semibold">Suporte Técnico</div>
            </div>
        </div>
    </div>
</section>

<!-- Mini Services Section -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl md:text-4xl font-bold font-heading mb-4 text-pool-blue">Excelência em Cada Detalhe</h2>
            <p class="text-gray-600">Oferecemos soluções completas para que a sua única preocupação seja desfrutar.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Construction -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="w-16 h-16 bg-blue-50 text-pool-blue rounded-xl flex items-center justify-center mb-6 group-hover:bg-pool-blue group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 font-heading">Construção</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Executamos projetos personalizados com as melhores técnicas de engenharia e impermeabilização.</p>
                <a href="/servicos" class="text-pool-blue font-bold text-sm flex items-center hover:translate-x-2 transition-transform">Saiba Mais <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
            </div>
            
            <!-- Maintenance -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="w-16 h-16 bg-orange-50 text-pool-orange rounded-xl flex items-center justify-center mb-6 group-hover:bg-pool-orange group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 font-heading">Manutenção</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Serviços técnicos de limpeza, balanceamento químico e reparos de equipamentos.</p>
                <a href="/servicos" class="text-pool-blue font-bold text-sm flex items-center hover:translate-x-2 transition-transform">Saiba Mais <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
            </div>
            
            <!-- Materials -->
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="w-16 h-16 bg-blue-50 text-pool-blue rounded-xl flex items-center justify-center mb-6 group-hover:bg-pool-blue group-hover:text-white transition-colors">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
                <h3 class="text-xl font-bold mb-4 font-heading">Materiais & Loja</h3>
                <p class="text-gray-500 text-sm mb-6 leading-relaxed">Catálogo completo de iluminação, revestimentos, filtros, bombas e acessórios premium.</p>
                <a href="/loja" class="text-pool-blue font-bold text-sm flex items-center hover:translate-x-2 transition-transform">Ir para Loja <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
            </div>
        </div>
    </div>
</section>
@endsection
