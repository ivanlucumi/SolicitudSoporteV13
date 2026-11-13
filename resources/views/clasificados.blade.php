@extends('layouts.ensayo1')

@section('title', 'Clasificados Seccionales - Rama Judicial')

@section('content')
<div class="container mx-auto px-4 py-4">

    <!-- Header & Filtros -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm" data-aos="fade-down">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-5">
            <div>
                <span class="inline-block bg-[#002147] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                    Módulo de Oportunidades y Servicios
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#002147] flex items-center gap-2 m-0">
                    <i class="fa fa-shopping-bag text-amber-500"></i> Clasificados Seccionales
                </h1>
                <p class="text-slate-500 text-xs md:text-sm mt-1">
                    Espacio para la publicación de clasificados de servidores judiciales de la Seccional Cali.
                </p>
            </div>
            <div class="text-right">
                <span class="bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200 inline-flex items-center gap-1.5">
                    <i class="fa fa-tag text-[#003f75]"></i> {{ isset($clasificados) ? count($clasificados) : 0 }} Publicaciones activas
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Selector de Categoría -->
            <div>
                <label for="selectCategoria" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                    <i class="fa fa-filter text-[#003f75]"></i> Filtrar por Categoría:
                </label>
                <select class="form-control" id="selectCategoria" onchange="filtrarClasificados()" style="height: 42px; border-radius: 8px; border-color: #cbd5e1; font-weight: 500;">
                    <option value="">TODAS LAS CATEGORÍAS (Mostrar todo)</option>
                    @if(isset($categorias) && is_iterable($categorias))
                        @foreach($categorias as $key => $value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Búsqueda por texto -->
            <div>
                <label for="searchClasificado" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                    <i class="fa fa-search text-[#003f75]"></i> Búsqueda Rápida:
                </label>
                <input type="text" id="searchClasificado" class="form-control" placeholder="Buscar por producto, modelo, palabra clave..." onkeyup="filtrarClasificados()" style="height: 42px; border-radius: 8px; border-color: #cbd5e1;">
            </div>
        </div>
    </div>

    <!-- Lista de Clasificados -->
    <div class="space-y-6" id="clasificadosContainer">
        @if(isset($clasificados) && count($clasificados) > 0)
            @foreach($clasificados as $clasificado)
                <div class="clasificado-card bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition-all duration-300"
                     data-categoria="{{ strtoupper($clasificado->categoria ?? '') }}"
                     data-search="{{ strtolower(($clasificado->producto ?? '').' '.($clasificado->modelo ?? '').' '.($clasificado->especificaciones ?? '').' '.($clasificado->caracteristicas ?? '')) }}">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 p-6">
                        
                        <!-- Columna Info (5 cols) -->
                        <div class="lg:col-span-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 mb-2">
                                    <span class="inline-block bg-[#002147] text-white text-[11px] font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                                        {{ $clasificado->categoria }}
                                    </span>
                                    @if(!empty($clasificado->modelo))
                                        <span class="inline-block bg-slate-100 text-slate-700 text-[11px] font-bold px-2 py-0.5 rounded border border-slate-200">
                                            Mod. {{ $clasificado->modelo }}
                                        </span>
                                    @endif
                                    @if(!empty($clasificado->kilometraje))
                                        <span class="inline-block bg-amber-50 text-amber-800 text-[11px] font-semibold px-2 py-0.5 rounded border border-amber-200">
                                            <i class="fa fa-tachometer"></i> {{ $clasificado->kilometraje }}
                                        </span>
                                    @endif
                                </div>

                                <h2 class="text-xl font-bold text-slate-800 mb-3 leading-snug">
                                    {{ $clasificado->producto }}
                                </h2>

                                <div class="space-y-2 text-xs md:text-sm text-slate-600 mb-4">
                                    @if(!empty($clasificado->especificaciones))
                                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                                            <strong class="text-slate-800 block text-xs uppercase mb-1">Especificaciones:</strong>
                                            <p class="m-0 leading-relaxed">{{ $clasificado->especificaciones }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($clasificado->caracteristicas))
                                        <div class="bg-slate-50 p-3 rounded-lg border border-slate-100">
                                            <strong class="text-slate-800 block text-xs uppercase mb-1">Características:</strong>
                                            <p class="m-0 leading-relaxed">{{ $clasificado->caracteristicas }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Botones de Contacto -->
                            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                                @if(!empty($clasificado->contacto_telefono))
                                    @php $cleanPhone = preg_replace('/[^0-9]/', '', $clasificado->contacto_telefono); @endphp
                                    <a href="tel:{{ $cleanPhone }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#002147] hover:bg-[#003f75] text-white rounded-lg text-xs font-semibold transition-colors" title="Llamar">
                                        <i class="fa fa-phone"></i> {{ $clasificado->contacto_telefono }}
                                    </a>
                                    @if(strlen($cleanPhone) >= 10)
                                        <a href="https://wa.me/57{{ substr($cleanPhone, -10) }}?text=Hola,%20vi%20tu%20publicacion%20en%20Clasificados%20SIRIS:%20{{ urlencode($clasificado->producto) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-semibold transition-colors" title="Contactar por WhatsApp">
                                            <i class="fa fa-whatsapp"></i> WhatsApp
                                        </a>
                                    @endif
                                @endif

                                @if(!empty($clasificado->contacto_correo))
                                    <a href="mailto:{{ $clasificado->contacto_correo }}?subject=Interés%20en%20clasificado:%20{{ urlencode($clasificado->producto) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-semibold border border-slate-200 transition-colors" title="Enviar correo">
                                        <i class="fa fa-envelope"></i> Contactar por Correo
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Columna Fotos (7 cols) -->
                        <div class="lg:col-span-7">
                            <span class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                                <i class="fa fa-camera"></i> Fotografías del Producto (Haga clic para ampliar):
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                @foreach(['foto_1', 'foto_2', 'foto_3'] as $fotoKey)
                                    @if(!empty($clasificado->$fotoKey))
                                        <div class="h-48 sm:h-56 bg-slate-100 rounded-xl overflow-hidden border border-slate-200 relative group cursor-pointer" onclick="openClasificadoImage('/Clasificados/{{ $clasificado->$fotoKey }}', '{{ addslashes($clasificado->producto) }}')">
                                            <img src="/Clasificados/{{ $clasificado->$fotoKey }}" alt="{{ $clasificado->producto }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                            <div class="absolute inset-0 bg-[#002147]/40 opacity-0 group-hover:opacity-100 transition-opacity duration-200 flex items-center justify-center">
                                                <span class="bg-white/90 text-[#002147] px-2.5 py-1 rounded-full text-xs font-bold shadow">
                                                    <i class="fa fa-search-plus"></i> Ampliar
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="h-48 sm:h-56 bg-slate-50 rounded-xl border border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-300">
                                            <i class="fa fa-image text-3xl mb-1"></i>
                                            <span class="text-[10px]">Sin imagen</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                <i class="fa fa-shopping-cart text-5xl text-slate-300 mb-3"></i>
                <h3 class="text-xl font-bold text-slate-700">No hay clasificados disponibles</h3>
                <p class="text-sm text-slate-500 mt-1">Actualmente no hay publicaciones registradas en la plataforma.</p>
            </div>
        @endif
    </div>

    <!-- Mensaje sin resultados por filtro -->
    <div id="noResultsMsg" class="bg-white rounded-2xl border border-slate-200 p-10 text-center shadow-sm my-6 hidden">
        <i class="fa fa-search text-4xl text-slate-300 mb-3"></i>
        <h4 class="text-lg font-bold text-slate-700">No se encontraron clasificados</h4>
        <p class="text-xs text-slate-500 mt-1">Intente cambiar la categoría o los términos de búsqueda.</p>
        <button type="button" onclick="resetFiltros()" class="mt-3 px-4 py-2 bg-[#002147] text-white text-xs font-semibold rounded-lg">
            Ver todos los clasificados
        </button>
    </div>

</div>

<!-- Modal para ver imagen ampliada -->
<div class="modal fade" id="ModalImagenClasificado" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none;">
            <div class="modal-header" style="background: #002147; color: white; padding: 12px 20px;">
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar" style="color: white; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="modal-title font-bold text-sm" id="modalClasificadoTitle" style="color: white;">Fotografía del Clasificado</h5>
            </div>
            <div class="modal-body text-center p-3" style="background: #0f172a;">
                <img src="" alt="Imagen ampliada" id="modalClasificadoImg" class="img-responsive center-block" style="max-height: 75vh; border-radius: 6px;">
            </div>
            <div class="modal-footer" style="padding: 10px 20px; background: #f8fafc;">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Cerrar</button>
                <a href="" id="modalClasificadoLink" target="_blank" class="btn btn-primary btn-sm" style="background: #002147; border-color: #002147;">
                    <i class="fa fa-external-link"></i> Ver Original
                </a>
            </div>
        </div>
    </div>
</div>

<script src="/js/jquery.js"></script>
<script>
    function openClasificadoImage(src, title) {
        document.getElementById('modalClasificadoImg').src = src;
        document.getElementById('modalClasificadoTitle').textContent = title || 'Fotografía del Clasificado';
        document.getElementById('modalClasificadoLink').href = src;
        $('#ModalImagenClasificado').modal('show');
    }

    function filtrarClasificados() {
        const select = document.getElementById("selectCategoria");
        const filtroCategoria = (select ? select.value : '').trim().toUpperCase();
        const searchInput = document.getElementById("searchClasificado");
        const filtroTexto = (searchInput ? searchInput.value : '').trim().toLowerCase();
        
        const elementos = document.querySelectorAll(".clasificado-card");
        let visibles = 0;

        elementos.forEach(function(el) {
            const categoria = (el.getAttribute("data-categoria") || '').toUpperCase();
            const searchData = (el.getAttribute("data-search") || '').toLowerCase();

            const matchCategoria = (filtroCategoria === "" || categoria === filtroCategoria);
            const matchTexto = (filtroTexto === "" || searchData.includes(filtroTexto));

            if (matchCategoria && matchTexto) {
                el.style.display = "";
                visibles++;
            } else {
                el.style.display = "none";
            }
        });

        const noResults = document.getElementById("noResultsMsg");
        if (noResults) {
            noResults.classList.toggle('hidden', visibles > 0 || elementos.length === 0);
        }
    }

    function resetFiltros() {
        const select = document.getElementById("selectCategoria");
        const search = document.getElementById("searchClasificado");
        if (select) select.value = "";
        if (search) search.value = "";
        filtrarClasificados();
    }
</script>

@endsection
