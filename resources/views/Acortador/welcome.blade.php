@extends('layouts.ensayo1')

@section('title', 'Acortador Institucional de URLs - SIRIS Cali')

@section('content')
<meta name="robots" content="noindex, nofollow">

<div class="container mx-auto px-4 py-6 max-w-4xl">
    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" data-aos="fade-up">
        
        <!-- Header -->
        <div class="bg-[#002147] text-white p-6 md:p-8 border-b-4 border-[#005A9C]">
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/10 text-white text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                    Servicio Digital
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-white flex items-center gap-3 m-0">
                <i class="fa fa-link text-amber-400"></i> Acortador de Enlaces Institucionales
            </h1>
            <p class="text-slate-300 text-xs md:text-sm mt-2 max-w-2xl">
                Genere enlaces cortos, confiables y de fácil digitación bajo el dominio oficial del Consejo Superior de la Judicatura - Seccional Cali.
            </p>
        </div>

        <!-- Body -->
        <div class="p-6 md:p-8">
            
            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-600 p-4 rounded-r-lg mb-6 text-red-800 text-xs md:text-sm">
                    <strong><i class="fa fa-exclamation-triangle"></i> Verifique la URL ingresada:</strong>
                    <ul class="mt-1 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('shorten') }}" method="POST">
                @csrf
                <div class="mb-5">
                    <label for="url" class="block text-xs md:text-sm font-bold text-slate-700 uppercase tracking-wide mb-2">
                        Ingrese la URL larga que desea acortar:
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fa fa-globe text-base"></i>
                        </span>
                        <input type="url" 
                               class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm md:text-base text-slate-800 focus:outline-none focus:border-[#003f75] focus:ring-2 focus:ring-[#003f75]/20 transition-all font-mono" 
                               id="url" 
                               name="url" 
                               placeholder="https://ejemplo.ramajudicial.gov.co/documento-extenso-..." 
                               value="{{ old('url') }}"
                               required>
                    </div>
                    <span class="text-[11px] text-slate-500 mt-1.5 block">
                        <i class="fa fa-info-circle text-[#003f75]"></i> Asegúrese de incluir el protocolo <code>https://</code> o <code>http://</code>.
                    </span>
                </div>

                <div class="flex items-center justify-between flex-wrap gap-3">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-[#002147] hover:bg-[#003f75] text-white font-bold text-sm rounded-xl shadow-sm transition-all duration-200">
                        <i class="fa fa-scissors"></i> Generar Enlace Acortado
                    </button>
                    <a href="{!! route('sirisqrcode.form') !!}" class="text-xs font-semibold text-[#003f75] hover:text-[#002147] flex items-center gap-1">
                        <i class="fa fa-qrcode"></i> ¿Desea generar también un código QR?
                    </a>
                </div>
            </form>

            <!-- Resultado -->
            @if(session('shortened_url'))
                <div class="mt-8 pt-6 border-t border-slate-200" data-aos="fade-in">
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5 md:p-6">
                        <div class="flex items-center gap-2 text-emerald-800 font-bold text-sm md:text-base mb-3">
                            <i class="fa fa-check-circle text-lg text-emerald-600"></i> ¡URL acortada generada con éxito!
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 mb-4">
                            <input type="text" 
                                   class="flex-1 px-4 py-2.5 rounded-lg border border-emerald-300 bg-white font-mono text-sm md:text-base text-slate-800 font-semibold select-all" 
                                   id="shortened-url" 
                                   value="{{ session('shortened_url') }}" 
                                   readonly>
                            <button type="button" 
                                    class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors" 
                                    onclick="copyShortenedUrl()">
                                <i class="fa fa-copy"></i> <span id="copyBtnText">Copiar</span>
                            </button>
                            <a href="{{ session('shortened_url') }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-sm rounded-lg border border-slate-300 transition-colors">
                                <i class="fa fa-external-link"></i> Probar Enlace
                            </a>
                        </div>

                        <p class="text-xs text-emerald-700 m-0">
                            Este enlace ya se encuentra activo y redirigirá de manera inmediata a la dirección original.
                        </p>
                    </div>
                </div>
            @endif

        </div>

        <!-- Footer institucional del card -->
        <div class="bg-slate-50 px-6 py-3 border-t border-slate-200 text-xs text-slate-500 flex items-center justify-between flex-wrap gap-2">
            <span>Dirección Seccional de Administración Judicial de Cali</span>
            <span>Seguridad y trazabilidad conforme a estándares ISO 27001</span>
        </div>

    </div>
</div>

<script>
    function copyShortenedUrl() {
        const input = document.getElementById('shortened-url');
        if (!input) return;
        
        input.select();
        input.setSelectionRange(0, 99999);
        
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(input.value).then(() => updateBtnState());
        } else {
            document.execCommand('copy');
            updateBtnState();
        }
    }

    function updateBtnState() {
        const btnText = document.getElementById('copyBtnText');
        if (btnText) {
            btnText.textContent = '¡Copiado!';
            setTimeout(() => {
                btnText.textContent = 'Copiar';
            }, 2500);
        }
    }
</script>

@endsection
