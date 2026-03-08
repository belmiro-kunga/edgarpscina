@extends('layouts.app')

@section('title', 'Galeria de Projetos - Edgar Piscinas')

@section('content')
<!-- Gallery Header -->
<section class="bg-white py-20 border-b border-gray-100">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-6xl font-bold font-heading text-pool-blue mb-6">Nossa <span class="text-pool-orange">Galeria</span></h1>
        <p class="text-gray-600 max-w-2xl mx-auto">Inspire-se nos projetos que já realizámos em todo o país. Desde piscinas residenciais a complexos de lazer comerciais.</p>
    </div>
</section>

<!-- Gallery Grid - More Compact Masonry -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <!-- Filters - More Compact -->
        <div class="mb-12 flex justify-center space-x-2 md:space-x-3 flex-wrap gap-y-2">
            <button class="px-6 py-2 bg-pool-blue text-white rounded-xl text-xs font-bold shadow-md shadow-pool-blue/20 transition-all hover:-translate-y-0.5">Todas</button>
            <button class="px-6 py-2 bg-white text-gray-500 hover:bg-pool-blue hover:text-white rounded-xl text-xs font-bold transition-all border border-gray-100 shadow-sm hover:-translate-y-0.5">Modernas</button>
            <button class="px-6 py-2 bg-white text-gray-500 hover:bg-pool-blue hover:text-white rounded-xl text-xs font-bold transition-all border border-gray-100 shadow-sm hover:-translate-y-0.5">Infinitas</button>
            <button class="px-6 py-2 bg-white text-gray-500 hover:bg-pool-blue hover:text-white rounded-xl text-xs font-bold transition-all border border-gray-100 shadow-sm hover:-translate-y-0.5">Comerciais</button>
        </div>

        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-6 space-y-6">
            <!-- Project 1 - Vertical -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-[3/4] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1572331165267-85462a4038d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Project 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 uppercase">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="text-pool-orange text-[10px] font-black uppercase tracking-[0.1em] mb-2 block">Luanda • 2024</span>
                        <h3 class="text-white text-lg font-bold font-heading mb-2 leading-tight">Infinity Garden</h3>
                        <a href="#" class="inline-flex items-center text-white text-[10px] font-bold bg-white/20 backdrop-blur-md px-4 py-2 rounded-lg hover:bg-white hover:text-pool-blue transition-all">Ver</a>
                    </div>
                </div>
            </div>

            <!-- Project 2 - Landscape -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1470256699805-a29e1b58598a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="text-pool-orange text-[10px] font-black uppercase tracking-[0.1em] mb-2 block">Kilamba</span>
                        <h3 class="text-white text-lg font-bold font-heading">Modern Pool</h3>
                    </div>
                </div>
            </div>

            <!-- Project 3 - Square -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-square overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1540339832862-4745591b4131?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="text-pool-orange text-[10px] font-black uppercase tracking-[0.1em] mb-2 block">Mussulo</span>
                        <h3 class="text-white text-lg font-bold font-heading">Island Retreat</h3>
                    </div>
                </div>
            </div>

            <!-- Vertical Item -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-[2/3] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <span class="text-pool-orange text-[10px] font-black uppercase tracking-[0.1em] mb-2 block">Benfica</span>
                        <h3 class="text-white text-lg font-bold font-heading">Oásis Tropical</h3>
                    </div>
                </div>
            </div>

             <!-- Another Item -->
             <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1560185127-6ed189bf02f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 5" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="text-white text-lg font-bold font-heading">Social Area</h3>
                    </div>
                </div>
            </div>

            <!-- Another Item -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-square overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1621644055593-9c869eaad300?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 6" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="text-white text-lg font-bold font-heading">Crystal Clear</h3>
                    </div>
                </div>
            </div>
            
            <!-- Additional Item for variety -->
            <div class="break-inside-avoid group relative overflow-hidden rounded-[2rem] bg-white shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-50">
                <div class="aspect-[4/5] overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1562673005-7693bd6d3276?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=70" alt="Project 7" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-pool-blue/90 via-pool-blue/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-6">
                    <div class="translate-y-2 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="text-white text-lg font-bold font-heading">Luxury Filter</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-24 bg-pool-blue text-white overflow-hidden relative">
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-5xl font-bold font-heading mb-8">Quer uma Piscina assim no seu Lar?</h2>
        <a href="https://wa.me/2449XXXXXXXX?text=Olá,%20vi%20a%20vossa%20galeria%20e%20gostaria%20de%20um%20orçamento." target="_blank" class="bg-pool-orange hover:bg-orange-600 text-white px-12 py-5 rounded-full font-bold text-lg transition-all shadow-2xl hover:scale-105 inline-block">Fazer Orçamento Grátis</a>
    </div>
</section>
@endsection
