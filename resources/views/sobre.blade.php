@extends('layouts.app')

@section('title', 'Sobre Nós - Edgar Piscinas')

@section('content')
<!-- About Hero -->
<section class="relative py-24 bg-pool-blue text-white overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-6xl font-bold font-heading mb-6 tracking-tight">Experiência e Paixão por <span class="text-pool-orange">Águas Cristalinas</span></h1>
            <p class="text-lg text-blue-100 leading-relaxed">
                Com mais de 15 anos no mercado angolano, a Edgar Piscinas é sinónimo de confiança e excelência técnica em todas as fases da vida da sua piscina.
            </p>
        </div>
    </div>
    <div class="absolute -right-20 -bottom-20 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
</section>

<!-- Mission & Vision -->
<section class="py-24 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1590483736622-39da8af75620?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Equipa a Trabalhar" class="rounded-3xl shadow-2xl relative z-10">
                <div class="absolute -top-6 -left-6 w-24 h-24 bg-pool-orange rounded-2xl -z-0"></div>
            </div>
            <div class="space-y-8">
                <div>
                    <h2 class="text-3xl font-bold font-heading text-pool-blue mb-4">A Nossa Missão</h2>
                    <p class="text-gray-600 leading-relaxed">Proporcionar momentos de lazer inesquecíveis através de soluções inovadoras de construção e manutenção de piscinas, garantindo sempre a máxima qualidade e segurança para as famílias angolanas.</p>
                </div>
                <div>
                    <h2 class="text-3xl font-bold font-heading text-pool-blue mb-4">A Nossa Visão</h2>
                    <p class="text-gray-600 leading-relaxed">Ser a referência número um em Angola para quem procura não apenas uma piscina, mas um refúgio de tranquilidade e sofisticação no seu próprio lar.</p>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <span class="block text-2xl font-bold text-pool-orange font-heading">Sustentabilidade</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Compromisso Ambiental</span>
                    </div>
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <span class="block text-2xl font-bold text-pool-orange font-heading">Inovação</span>
                        <span class="text-xs text-gray-500 uppercase tracking-wider">Tecnologia de Ponta</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-24 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-5xl font-bold font-heading text-pool-blue mb-16">Porque Escolher a Edgar Piscinas?</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm">
                <div class="text-pool-orange text-4xl mb-4">01</div>
                <h3 class="font-bold text-lg mb-2">Qualidade Superior</h3>
                <p class="text-gray-500 text-sm">Utilizamos apenas materiais certificados e de alta durabilidade.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm">
                <div class="text-pool-orange text-4xl mb-4">02</div>
                <h3 class="font-bold text-lg mb-2">Equipa Técnica</h3>
                <h3 class="font-bold text-lg mb-2">Especialista</h3>
                <p class="text-gray-500 text-sm">Profissionais formados com vasta experiência no terreno.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm">
                <div class="text-pool-orange text-4xl mb-4">03</div>
                <h3 class="font-bold text-lg mb-2">Suporte 24/7</h3>
                <p class="text-gray-500 text-sm">Estamos sempre disponíveis para emergências técnicas.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm">
                <div class="text-pool-orange text-4xl mb-4">04</div>
                <h3 class="font-bold text-lg mb-2">Preço Justo</h3>
                <p class="text-gray-500 text-sm">A melhor relação custo-benefício do mercado angolano.</p>
            </div>
        </div>
    </div>
</section>
@endsection
