@extends('layouts.ensayo1')

@section('title', 'Solicitud de Certificación Laboral - Recursos Humanos')

@section('content')
<meta name="robots" content="noindex, nofollow">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .form-card {
        background: #ffffff;
        padding: 32px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0, 33, 71, 0.05);
        transition: all 0.3s ease;
    }
</style>

<div class="container mx-auto px-4 py-4 max-w-4xl" data-aos="fade-up">
    
    @if(1 != 1)

    <div class="col-md-8 col-md-offset-2">
        <div class="form-card">

            <h3 class="text-center title">Solicitud de Certificación Laboral</h3>

          {{-- Error personalizado --}}
            @if(session('swal_error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '¡Atención!',
                    html: "{{ session('swal_error') }}",
                    confirmButtonText: 'Aceptar'
                });
            </script>
            @endif
            
           {{-- SweetAlert --}}
            @if(session('swal_error'))
                <script>
                    Swal.fire({
                        title: `<span style="font-size:28px; font-weight:700; color:#1e293b;">
                                    {{ session('swal_error') }}
                                </span>`,
                        html: `<span style="font-size:22px; color:#334155;">
                                    Por favor comuníquese al correo:<br><br>
                                    <strong style="font-size:26px;">
                                        {{ session('correo_solicitud') }}
                                    </strong>
                               </span>`,
                        icon: 'error',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb',
                        width: '520px',
                        padding: '2.8rem',
                    });
                </script>
            @endif

            
            {{-- SweetAlert --}}
            @if(session('success') && session('correo_enviado'))
                <script>
                    Swal.fire({
                        title: '<span style="font-size:28px; font-weight:700; color:#1e293b;">¡Correo enviado!</span>',
                        html: '<span style="font-size:24px; color:#334155;">La certificación fue enviada a:<br><br><strong style="font-size:26px;">{{ session('correo_enviado') }}</strong></span>',
                        icon: 'success',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb',
                        width: '520px',
                        padding: '2.8rem',
                    });
                </script>
            @endif


            <form method="POST" action="{{ route('certificacion.enviar') }}" class="form-horizontal" autocomplete="off">
                @csrf

                {{-- Cédula --}}
                <div class="form-group">
                    <label class="col-sm-4 control-label">C&Eacute;DULA:</label>
                    <div class="col-sm-7">
                        <input type="number" name="identificacion" class="form-control" required placeholder="Ingrese su cédula">
                    </div>
                </div>

                {{-- EPS --}}
                <div class="form-group">
                    <label class="col-sm-4 control-label">EPS:</label>
                    <div class="col-sm-7">
                        <select name="eps" class="form-control" required>
                            <option value="">SELECCIONE SU EPS</option>
                
                            <option>EPS SURA</option>
                            <option>SANITAS S.A.</option>
                            <option>SALUD TOTAL S.A.</option>
                            <option>SERVICIO OCCIDENTAL DE SALUD S.O.S</option>
                            <option>NUEVA EPS</option>
                            <option>COMFENALCO VALLE EPS.</option>
                            <option>EPS-S EMSANAR</option>
                            <option>COOSALUD EPS</option>
                            <option>FAMISANAR LIMITADA</option>
                            <option>ALIANSALUD EPS S.A.</option>
                            <option>CONSORCIO FISALUD-FOSYGA</option>
                            <option>COMPENSAR</option>
                            <option>AIC EPS ASOCIACION INDIGENA DEL CAUCA</option>
                            <option>ASMET SALUD</option>
                            <option>EPS INDIGENA MALLAMAS</option>
                        </select>
                    </div>
                </div>


                {{-- Fondo de pensión --}}
                <div class="form-group">
                    <label class="col-sm-4 control-label">FONDO DE PENSIONES:</label>
                    <div class="col-sm-7">
                        <select name="pension" class="form-control" required>
                            <option value="">SELECCIONE SU FONDO</option>
                
                            <option>PROTECCION</option>
                            <option>COLPENSIONES</option>
                            <option>PORVENIR</option>
                            <option>COLFONDOS</option>
                            <option>OLD MUTUAL (SKANDIA)</option>
                        </select>
                    </div>
                </div>

                {{-- Correo --}}
                <div class="form-group">
                    <label class="col-sm-4 control-label">CORREO ELECTR&Oacute;NICO:</label>
                    <div class="col-sm-7">
                        <input type="email" name="correo" class="form-control" required placeholder="ejemplo@correo.com">
                    </div>
                </div>
                <hr>
                <div class="col-xs-12" style="background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                    <div align="center">
                        <label for="captcha" style="font-weight: 600; color: #334155; margin-bottom: 8px; display: block;">
                            <i class="fa fa-shield text-primary"></i> Código de Verificación de Seguridad <span class="text-danger">*</span>
                        </label>
                        <div style="display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 10px;">
                            <span class="captcha-img-span" style="border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; display: inline-flex; background: #fff;">
                                {!! captcha_img('default') !!}
                            </span>
                            <button type="button" class="btn btn-default" id="reloadCaptcha" title="Cambiar código Captcha" style="height: 44px; width: 44px; border-radius: 6px;">
                                <i class="fa fa-refresh"></i>
                            </button>
                        </div>
                        <input type="text" 
                               name="captcha" 
                               id="captcha" 
                               class="form-control" 
                               placeholder="Código de la imagen" 
                               required 
                               maxlength="10" 
                               autocomplete="off" 
                               style="max-width: 260px; margin: 0 auto; text-align: center; font-weight: 700; letter-spacing: 2px;">
                    </div>
                    <div align="center">
                        @if ($errors->has('captcha'))
                        <span class="help-block text-danger" role="alert" style="display: block; margin-top: 6px;">
                            <strong style="color:red">{{ $errors->first('captcha') }}</strong>
                        </span>
                        @endif
                    </div>
                </div>
                       <hr>

                {{-- Botón --}}
                <div class="form-group text-center">
                    <button class="btn btn-primary btn-lg btn-animate">
                        Enviar certificación
                    </button>
                </div>

            </form>

        </div>
    </div>
    @else
    <div class="col-md-8 col-md-offset-2">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-[#002147] text-white p-6 text-center border-b-4 border-[#005A9C]">
                <h3 class="text-xl md:text-2xl font-bold m-0 text-white flex items-center justify-center gap-2">
                    <i class="fa fa-id-card-o text-amber-400"></i> Solicitud de Certificación Laboral
                </h3>
            </div>

            <div class="p-8 text-center text-slate-700">
                <p class="text-base text-slate-600 mb-3">
                    Estimado servidor judicial o ciudadano,
                </p>

                <p class="text-base md:text-lg text-slate-800 font-medium max-w-xl mx-auto mb-6">
                    Las certificaciones laborales y de servicios prestados son expedidas directamente por el 
                    <strong class="text-[#002147]">Área de Recursos Humanos</strong> de la Seccional Cali.
                </p>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 max-w-lg mx-auto">
                    <p class="text-xs uppercase font-bold text-slate-500 tracking-wider mb-2">
                        Canal Oficial de Radicación por Correo Electrónico:
                    </p>
                    <a href="mailto:cldisajcali@cendoj.ramajudicial.gov.co?subject=Solicitud%20de%20Certificaci%C3%B3n%20Laboral" class="text-lg md:text-xl font-bold text-[#003f75] hover:text-[#002147] transition-colors break-all block mb-3">
                        <i class="fa fa-envelope-o"></i> cldisajcali@cendoj.ramajudicial.gov.co
                    </a>
                    <span class="text-xs text-slate-500 block">
                        Por favor adjunte en su correo: Nombres completos, número de cédula y despacho o cargo en el que laboró o labora actualmente.
                    </span>
                </div>
            </div>
            
            <div class="bg-slate-50 px-6 py-3 border-t border-slate-200 text-xs text-slate-500 text-center">
                Dirección Seccional de Administración Judicial de Cali - Consejo Superior de la Judicatura
            </div>
        </div>
    </div>
    @endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var reloadBtn = document.getElementById('reloadCaptcha');
        if (reloadBtn) {
            reloadBtn.addEventListener('click', function (e) {
                e.preventDefault();
                var icon = this.querySelector('i');
                if (icon) icon.classList.add('fa-spin');

                fetch('{{ route("reload.captcha") }}')
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        var span = document.querySelector('.captcha-img-span');
                        if (span && data.captcha) {
                            span.innerHTML = data.captcha;
                        }
                    })
                    .catch(function () {
                        var img = document.querySelector('.captcha-img-span img');
                        if (img) {
                            img.src = img.src.split('?')[0] + '?' + Math.random();
                        }
                    })
                    .finally(function () {
                        setTimeout(function () {
                            if (icon) icon.classList.remove('fa-spin');
                        }, 400);
                    });
            });
        }
    });
</script>

@endsection
