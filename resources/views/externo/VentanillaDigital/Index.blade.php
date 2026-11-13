@extends('layouts.ensayo1')

@section('title', 'Tutoriales Ventanilla Judicial Electrónica - SIRIS Cali')

@section('content')
<meta name="description" content="SIRIS CALI, DISAJCALI, Ventanilla Judicial Electrónica, SIUG Ventanilla Judicial Electrónica, Tutoriales en Video">

<div class="container mx-auto px-4 py-4">

    <!-- Header Institucional -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 md:p-8 mb-8 shadow-sm" data-aos="fade-down">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="inline-block bg-[#002147] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                    Capacitación & Guías Ciudadanas
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#002147] m-0 flex items-center gap-2">
                    <i class="fa fa-play-circle text-amber-500"></i> Ventanilla Judicial Electrónica (SIUG)
                </h1>
                <p class="text-slate-600 text-xs md:text-sm mt-1 max-w-2xl">
                    Consulte los videotutoriales oficiales para la radicación virtual de demandas, consulta de procesos y administración de su cuenta de usuario.
                </p>
            </div>
            <div>
                <a href="https://ventanillajudicial.ramajudicial.gov.co" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#002147] hover:bg-[#003f75] text-white text-xs md:text-sm font-bold rounded-xl shadow-sm transition-colors">
                    <i class="fa fa-external-link"></i> Ir a Ventanilla Judicial Oficial
                </a>
            </div>
        </div>
    </div>

    <!-- Grid de Videos -->
    @php
        $videos = [
            ['titulo' => 'Creación de Cuenta de Usuario', 'archivo' => '1. Creación de cuenta de Usuario.mp4', 'icono' => 'fa-user-plus'],
            ['titulo' => 'Olvido de Contraseña', 'archivo' => '2. Olvido de contraseña.mp4', 'icono' => 'fa-key'],
            ['titulo' => 'Radicación Demanda Familia', 'archivo' => '3. Demanda Familia.mp4', 'icono' => 'fa-users'],
            ['titulo' => 'Radicación Demanda Civil', 'archivo' => '4. Demanda Civil.mp4', 'icono' => 'fa-balance-scale'],
            ['titulo' => 'Administración de Cuenta', 'archivo' => '5. Administración de cuenta de usuario.mp4', 'icono' => 'fa-cog'],
            ['titulo' => 'Consulta de Demandas', 'archivo' => '6. Consulta de demandas.mp4', 'icono' => 'fa-search'],
            ['titulo' => 'Herramientas de Consulta', 'archivo' => '7. Herramientas de consulta.mp4', 'icono' => 'fa-wrench'],
            ['titulo' => 'Radicación Demanda Laboral', 'archivo' => '8. Demanda laboral.mp4', 'icono' => 'fa-briefcase'],
        ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($videos as $index => $video)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                
                <!-- Encabezado de la Tarjeta -->
                <div class="bg-[#002147] text-white px-5 py-3 flex items-center justify-between border-b-2 border-[#005A9C]">
                    <h3 class="text-sm font-bold m-0 flex items-center gap-2 text-white truncate" title="{{ $video['titulo'] }}">
                        <i class="fa {{ $video['icono'] }} text-amber-400"></i> {{ $video['titulo'] }}
                    </h3>
                    <span class="text-[10px] bg-white/20 text-white font-semibold px-2 py-0.5 rounded">
                        #{{ $index + 1 }}
                    </span>
                </div>

                <!-- Reproductor / Thumbnail -->
                <div class="p-4 bg-slate-50 flex-1 flex flex-col items-center justify-center">
                    
                    <div class="video-thumbnail-box relative w-full h-52 bg-slate-900 rounded-xl overflow-hidden cursor-pointer group flex items-center justify-center border border-slate-200" 
                         data-src="{{ asset('/video/Ventanilla Digital/' . $video['archivo']) }}">
                        <img src="{{ asset('/video/Ventanilla Digital/video-placeholder.jpg') }}" 
                             alt="{{ $video['titulo'] }}" 
                             class="w-full h-full object-cover opacity-80 group-hover:opacity-95 transition-opacity" 
                             onerror="this.style.display='none'">
                        
                        <div class="absolute inset-0 bg-[#002147]/50 flex flex-col items-center justify-center text-white transition-all group-hover:bg-[#002147]/30">
                            <div class="w-14 h-14 rounded-full bg-white/90 text-[#002147] flex items-center justify-center text-2xl shadow-lg transform group-hover:scale-110 transition-transform">
                                <i class="fa fa-play ml-1"></i>
                            </div>
                            <span class="text-xs font-bold mt-2 tracking-wide text-white drop-shadow">Clic para reproducir</span>
                        </div>
                    </div>

                    <!-- Video embebido oculto hasta clic -->
                    <video class="w-full h-52 rounded-xl border border-slate-300" controls preload="none" style="display:none;">
                        <source src="" type="video/mp4">
                        Su navegador no soporta reproducción de video HTML5.
                    </video>

                </div>

                <!-- Footer de la Tarjeta -->
                <div class="bg-white px-5 py-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                    <span><i class="fa fa-file-video-o text-[#003f75]"></i> Guía interactiva</span>
                    <span class="font-semibold text-slate-700">SIUG Cali</span>
                </div>

            </div>
        @endforeach
    </div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const thumbnails = document.querySelectorAll('.video-thumbnail-box');

    thumbnails.forEach(box => {
        box.addEventListener('click', function() {
            const container = this.parentNode;
            const video = container.querySelector('video');
            const source = video.querySelector('source');

            // Pausa otros videos activos
            document.querySelectorAll('video').forEach(v => {
                if (v !== video) v.pause();
            });

            source.src = this.getAttribute('data-src');
            video.style.display = 'block';
            this.style.display = 'none';
            video.load();
            video.play().catch(() => {});
        });
    });
});
</script>
@endsection
