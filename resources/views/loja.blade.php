@extends('layouts.app')

@section('title', 'Loja de Materiais - Edgar Piscinas')

@section('content')
<!-- Shop Header -->
<section class="bg-pool-blue py-20 text-white">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl md:text-5xl font-bold font-heading mb-4">Loja de Materiais</h1>
        <p class="text-blue-100 max-w-xl">Equipamentos e acessórios de alta performance para manter a sua piscina sempre cristalina.</p>
    </div>
</section>

<!-- Categories & Search Bar -->
<section class="py-8 bg-white border-b border-gray-100 sticky top-20 z-40 shadow-sm">
    <div class="container mx-auto px-4 flex flex-wrap items-center justify-between gap-4">
        <div class="flex space-x-2 overflow-x-auto pb-2 md:pb-0 no-scrollbar">
            <button class="px-6 py-2 bg-pool-blue text-white rounded-full text-sm font-bold whitespace-nowrap">Todos</button>
            <button class="px-6 py-2 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-full text-sm font-bold whitespace-nowrap transition-colors">Iluminação</button>
            <button class="px-6 py-2 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-full text-sm font-bold whitespace-nowrap transition-colors">Filtragem</button>
            <button class="px-6 py-2 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-full text-sm font-bold whitespace-nowrap transition-colors">Produtos Químicos</button>
            <button class="px-6 py-2 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-full text-sm font-bold whitespace-nowrap transition-colors">Acessórios</button>
        </div>
        <div class="relative w-full md:w-64">
            <input type="text" placeholder="Procurar material..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pool-blue/20">
            <svg class="w-5 h-5 absolute left-3 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>
</section>

<!-- Product Grid -->
<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Product Card 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1549480017-d76466a4b7e8?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Filtro de Piscina" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-4 left-4 bg-pool-blue text-white text-[10px] font-bold uppercase py-1 px-3 rounded-full">Filtragem</span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-2 font-heading">Bomba de Filtro Pro-V</h3>
                    <p class="text-gray-500 text-xs mb-4 line-clamp-2">Alta eficiência energética para piscinas de até 50.000 litros. Silenciosa e durável.</p>
                    <div class="flex items-center justify-between mt-6">
                        <span class="text-pool-blue font-bold text-xl uppercase tracking-tighter">Sob Consulta</span>
                        <a href="#" class="p-3 bg-gray-50 text-pool-blue rounded-xl hover:bg-pool-blue hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product Card 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Projetor LED" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-4 left-4 bg-pool-orange text-white text-[10px] font-bold uppercase py-1 px-3 rounded-full">Iluminação</span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-2 font-heading">Projetor LED RGB Smart</h3>
                    <p class="text-gray-500 text-xs mb-4 line-clamp-2">16 cores e 5 ritmos. Controle total por smartphone ou comando remoto.</p>
                    <div class="flex items-center justify-between mt-6">
                        <span class="text-pool-blue font-bold text-xl uppercase tracking-tighter">Sob Consulta</span>
                        <a href="#" class="p-3 bg-gray-50 text-pool-blue rounded-xl hover:bg-pool-blue hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product Card 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1621644055593-9c869eaad300?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Robô de Limpeza" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-4 left-4 bg-pool-blue text-white text-[10px] font-bold uppercase py-1 px-3 rounded-full">Limpeza</span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-2 font-heading">Aspirador Automático Robótico</h3>
                    <p class="text-gray-500 text-xs mb-4 line-clamp-2">Limpeza inteligente de fundo e paredes. Ciclo rápido de 2 horas.</p>
                    <div class="flex items-center justify-between mt-6">
                        <span class="text-pool-blue font-bold text-xl uppercase tracking-tighter">Sob Consulta</span>
                        <a href="#" class="p-3 bg-gray-50 text-pool-blue rounded-xl hover:bg-pool-blue hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product Card 4 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-gray-100 group">
                <div class="h-64 overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1620067925091-64906f23558f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kit Cloro" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <span class="absolute top-4 left-4 bg-pool-orange text-white text-[10px] font-bold uppercase py-1 px-3 rounded-full">Químicos</span>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-2 font-heading">Kit Tratamento Shock 4 em 1</h3>
                    <p class="text-gray-500 text-xs mb-4 line-clamp-2">Ação desinfetante, algicida, clarificante e estabilizante de pH.</p>
                    <div class="flex items-center justify-between mt-6">
                        <span class="text-pool-blue font-bold text-xl uppercase tracking-tighter">Sob Consulta</span>
                        <a href="#" class="p-3 bg-gray-50 text-pool-blue rounded-xl hover:bg-pool-blue hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-20 bg-gray-50 rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between border border-gray-200">
            <div class="mb-8 md:mb-0 max-w-lg">
                <h2 class="text-3xl font-bold font-heading mb-4 text-pool-blue">Não encontrou o que procura?</h2>
                <p class="text-gray-600">Dispomos de um catálogo vasto com mais de 500 referências. Entre em contacto direto.</p>
            </div>
            <a href="https://wa.me/2449XXXXXXXX" class="flex items-center space-x-4 bg-[#25D366] text-white px-8 py-4 rounded-2xl font-bold hover:shadow-xl hover:scale-105 transition-all">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                <span>Falar via WhatsApp</span>
            </a>
        </div>
    </div>
</section>
@endsection
