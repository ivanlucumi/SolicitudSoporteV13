@extends('layouts.ensayo1')

@section('title', 'Comité de Género - Galería Fotográfica')

@section('content') 
<div class="container mx-auto px-4 py-6">
    <div class="row mb-8" data-aos="fade-down" data-aos-duration="800">
        <div class="col-xs-12 col-md-10 col-md-offset-1 text-center">
            <span class="inline-block bg-[#002147] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                Memoria Fotográfica
            </span>
            <h1 class="text-3xl md:text-4xl font-extrabold text-[#002147] tracking-tight">
                Galería de Actividades Comité de Género
            </h1>
            <div class="w-20 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
            <p class="text-sm text-slate-600 mt-3 max-w-xl mx-auto">
                Registro visual de talleres, encuentros institucionales y eventos conmemorativos de equidad de género de la Seccional Cali.
            </p>
        </div>
    </div>

    @if(isset($comitegaleria) && count($comitegaleria) > 0)
        <!-- Grid de Imágenes -->
        <div class="row" data-aos="fade-up" data-aos-duration="800">
            <div class="col-xs-12">                        
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">                                
                    @foreach($comitegaleria as $imagen)                        
                        <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col">
                            <a href="/img/{{ $imagen->cggImagen }}" target="_blank" rel="noopener noreferrer" class="block overflow-hidden h-60 bg-slate-100 relative cursor-pointer" onclick="openPhotoModal('/img/{{ $imagen->cggImagen }}', '{{ addslashes($imagen->cggTitulo ?? 'Galería') }}'); return false;">
                                <img class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105" src="/img/{{ $imagen->cggImagen }}" alt="{{ $imagen->cggTitulo ?? 'Comité de Género' }}" loading="lazy">
                                <div class="absolute inset-0 bg-[#002147]/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                    <span class="bg-white/90 text-[#002147] px-3 py-1.5 rounded-full text-xs font-bold shadow">
                                        <i class="fa fa-search-plus"></i> Ampliar
                                    </span>
                                </div>
                            </a>
                            @if(!empty($imagen->cggTitulo))
                                <div class="p-3 bg-white border-t border-slate-100 text-xs font-semibold text-slate-700 text-center truncate">
                                    {{ $imagen->cggTitulo }}
                                </div>
                            @endif
                        </div>                        
                    @endforeach                                
                </div>
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="{!! url('/comite_genero') !!}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-sm font-semibold rounded-lg transition-colors">
                <i class="fa fa-arrow-left"></i> Regresar al Comité de Género
            </a>
        </div>
    @else
        <div class="row" data-aos="fade-up">
            <div class="col-xs-12 col-md-8 col-md-offset-2">
                <div class="bg-white p-10 rounded-2xl border border-slate-200 text-center shadow-sm">
                    <i class="fa fa-picture-o text-slate-300 text-6xl mb-4"></i>
                    <h3 class="text-xl text-slate-700 font-bold mb-2">No hay imágenes disponibles</h3>
                    <p class="text-slate-500 text-sm">Actualmente esta galería no cuenta con contenido fotográfico disponible.</p>
                    <a href="{!! url('/comite_genero') !!}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 bg-[#002147] text-white text-xs font-semibold rounded-lg">
                        <i class="fa fa-arrow-left"></i> Volver al Comité
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal para ver imagen ampliada -->
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
            <div class="modal-header" style="background: #002147; color: white; padding: 12px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar" style="color: white; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title font-bold text-sm" id="photoModalTitle" style="color: white;">Vista de Imagen</h5>
            </div>
            <div class="modal-body text-center p-3" style="background: #0f172a;">
                <img src="" id="photoModalImg" class="img-responsive center-block" style="max-height: 75vh; border-radius: 6px;" alt="Vista previa">
            </div>
            <div class="modal-footer" style="padding: 10px 20px; background: #f8fafc;">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cerrar</button>
                <a href="" id="photoModalDownload" target="_blank" class="btn btn-primary btn-sm" style="background: #002147; border-color: #002147;">
                    <i class="fa fa-external-link"></i> Abrir Original
                </a>
            </div>
        </div>
    </div>
</div>

<script src="/js/jquery.js"></script>
<script>
    function openPhotoModal(src, title) {
        document.getElementById('photoModalImg').src = src;
        document.getElementById('photoModalTitle').textContent = title || 'Fotografía Institucional';
        document.getElementById('photoModalDownload').href = src;
        $('#photoModal').modal('show');
    }
</script>

@endsection
