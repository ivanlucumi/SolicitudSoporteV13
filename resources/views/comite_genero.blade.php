@extends('layouts.ensayo1')

@section('title', 'Comité de Género - Rama Judicial')

@section('content') 
<div class="container mx-auto px-4 py-4">
    
    <!-- Hero / Presentación Institucional -->
    <div class="row mb-8" data-aos="fade-down" data-aos-duration="800">
        <div class="col-xs-12 col-md-10 col-md-offset-1">
            <div class="text-center mb-6">
                <span class="inline-block bg-[#002147] text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                    Comisión Seccional de Género
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold text-[#002147] tracking-tight">
                    Comité de Género de la Rama Judicial
                </h1>
                <div class="w-20 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
            </div>

            <div class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm transition-all duration-300">
                <p class="text-justify text-slate-700 leading-relaxed text-base md:text-lg mb-4 font-normal">	
                    Colombia ha experimentado significativas transformaciones a nivel normativo en materia de protección especial a la mujer, especialmente luego de la expedición de la Constitución de 1991. Sin embargo, para garantizar la igualdad y la no discriminación en la práctica, se precisa la adopción de medidas de orden pedagógico y administrativo que hagan realidad la equidad de género.
                </p>
                <p class="text-justify text-slate-700 leading-relaxed text-base md:text-lg font-normal">
                    La administración de justicia no puede ser ajena a este propósito y por ello la Sala Administrativa del Consejo Superior de la Judicatura de Colombia creó la Comisión Nacional de Género en la Rama Judicial, mediante Acuerdo 4552 de 2008, la cual fue instalada el 9 de junio de 2008, con el propósito de promover la incorporación e institucionalización de la perspectiva de género en el quehacer de la labor judicial.
                </p>
            </div>
        </div>
    </div>

    <!-- Sección Galería Fotográfica -->
    @if(isset($comitegaleria) && count($comitegaleria) > 0)
        <div class="row my-10" data-aos="fade-up" data-aos-duration="800">
            <div class="col-xs-12 col-md-10 col-md-offset-1">
                <div class="flex items-center justify-between mb-6 pb-2 border-b border-slate-200">
                    <h2 class="text-xl md:text-2xl font-bold text-[#002147] flex items-center gap-2 m-0">
                        <i class="fa fa-picture-o text-amber-500"></i> Galería de Actividades
                    </h2>
                    <a href="{!! url('/comite_genero_galeria') !!}" class="text-xs md:text-sm font-semibold text-[#003f75] hover:text-[#002147] flex items-center gap-1">
                        Ver todas <i class="fa fa-arrow-right"></i>
                    </a>
                </div>

                <div class="row flex flex-wrap justify-center gap-4 md:gap-6">
                    @foreach(array_slice($comitegaleria->all(), 0, 3) as $cmtg)
                        <div class="col-xs-12 col-sm-6 col-md-4 mb-4">
                            <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 group">
                                <div class="overflow-hidden h-52 bg-slate-100 flex items-center justify-center">
                                    <img src="/img/{{ $cmtg->cggImagen }}" alt="{{ $cmtg->cggTitulo ?? 'Galería Comité de Género' }}" class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-105" loading="lazy">
                                </div>
                                @if(!empty($cmtg->cggTitulo))
                                    <div class="p-3 text-xs font-semibold text-slate-700 truncate text-center">
                                        {{ $cmtg->cggTitulo }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a href="{!! url('/comite_genero_galeria') !!}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#002147] hover:bg-[#003f75] text-white text-sm font-semibold rounded-lg shadow-sm transition-all duration-200">
                        <i class="fa fa-camera-retro"></i> Ver Galería Completa
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Sección Documentos y Enlaces -->
    <div class="row mt-8">
        
        <!-- Bloque 1: Documentos Oficiales -->
        <div class="col-xs-12 col-md-10 col-md-offset-1 mb-10" data-aos="fade-up" data-aos-duration="800">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="bg-[#002147] text-white px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg md:text-xl font-bold m-0 flex items-center gap-2">
                        <i class="fa fa-file-pdf-o text-red-400"></i> Documentos e Informes
                    </h3>
                    <span class="text-xs bg-white/20 px-2.5 py-1 rounded-full font-semibold">
                        {{ isset($informe) ? count($informe) : 0 }} archivos
                    </span>
                </div>
                
                <div class="table-responsive p-4">
                    <table id="table9" class="table table-hover table-striped mb-0">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700">
                                <th class="py-3 px-4 font-bold text-xs uppercase">Título</th>
                                <th class="py-3 px-4 font-bold text-xs uppercase w-48">Fecha Publicación</th>
                                <th class="py-3 px-4 font-bold text-xs uppercase text-center w-28">Acción</th>						
                            </tr>
                        </thead>
                        @if(isset($informe) && count($informe) > 0)
                            <tbody class="buscar">
                                @foreach($informe as $ifn)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                        <td class="py-3 px-4 align-middle text-slate-800 text-sm font-medium">
                                            {{ $ifn->cgtitulo }}
                                        </td>									
                                        <td class="py-3 px-4 align-middle text-slate-500 text-xs font-semibold">
                                            <i class="fa fa-calendar-o text-slate-400"></i> {{ $ifn->created_at }}
                                        </td>
                                        <td class="py-3 px-4 align-middle text-center">
                                            <a href="#" onClick="window.open('/img/{{ $ifn->cgdocumento }}','popup', 'width=850,height=700,scrollbars=yes'); return false;" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-700 hover:bg-red-700 hover:text-white rounded-md text-xs font-semibold transition-colors" title="Ver documento PDF">
                                                <i class="fa fa-file-pdf-o"></i> Abrir
                                            </a>
                                        </td>												     
                                    </tr>	                
                                @endforeach
                            </tbody>
                        @else
                            <tbody>
                                <tr>
                                    <td colspan="3" class="py-8 px-4 text-center text-slate-500 text-sm italic">
                                        Actualmente esta sección no cuenta con información disponible.
                                    </td>
                                </tr>
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <!-- Bloque 2: Enlaces de Interés -->
        <div class="col-xs-12 col-md-10 col-md-offset-1 mb-12" data-aos="fade-up" data-aos-duration="800">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="bg-[#003f75] text-white px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg md:text-xl font-bold m-0 flex items-center gap-2">
                        <i class="fa fa-link text-amber-300"></i> Enlaces de Interés y Recursos
                    </h3>
                    <span class="text-xs bg-white/20 px-2.5 py-1 rounded-full font-semibold">
                        {{ isset($comieenlaces) ? count($comieenlaces) : 0 }} enlaces
                    </span>
                </div>

                <div class="table-responsive p-4">
                    <table id="table10" class="table table-hover table-striped mb-0">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700">
                                <th class="py-3 px-4 font-bold text-xs uppercase">Título</th>
                                <th class="py-3 px-4 font-bold text-xs uppercase">Descripción</th>
                                <th class="py-3 px-4 font-bold text-xs uppercase w-40">Publicación</th>						
                                <th class="py-3 px-4 font-bold text-xs uppercase text-center w-28">Enlace</th>						
                            </tr>
                        </thead>
                        @if(isset($comieenlaces) && count($comieenlaces) > 0)
                            <tbody class="buscar">
                                @foreach($comieenlaces as $enl)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                        <td class="py-3 px-4 align-middle text-slate-800 text-sm font-bold">
                                            {{ $enl->cgetitulo }}
                                        </td>									
                                        <td class="py-3 px-4 align-middle text-slate-600 text-xs leading-relaxed">
                                            {{ $enl->cgedescripcion }}
                                        </td>
                                        <td class="py-3 px-4 align-middle text-slate-500 text-xs font-semibold">
                                            {{ $enl->created_at }}
                                        </td>
                                        <td class="py-3 px-4 align-middle text-center">
                                            <a href="{{ $enl->cgelink }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-sky-50 text-[#003f75] hover:bg-[#003f75] hover:text-white rounded-md text-xs font-semibold transition-colors" title="Visitar enlace externo">
                                                <i class="fa fa-external-link"></i> Visitar
                                            </a>
                                        </td>												     
                                    </tr>	                
                                @endforeach
                            </tbody>
                        @else
                            <tbody>
                                <tr>
                                    <td colspan="4" class="py-8 px-4 text-center text-slate-500 text-sm italic">
                                        Actualmente esta sección no cuenta con información disponible.
                                    </td>
                                </tr>
                            </tbody>
                        @endif
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="/js/jquery.js"></script>
<script src="/tablefilter/tablefilter.js"></script>
<script src="/js/filterCGdocumentos.js"></script>  
<script src="/js/filterCGgaleria.js"></script>  

@endsection
