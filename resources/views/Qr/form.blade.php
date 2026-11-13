@extends('layouts.ensayo1')

@section('title', 'Generador de Códigos QR Institucional - SIRIS Cali')

@section('content')
<meta name="robots" content="noindex, nofollow">

<!-- Librería para generar QR -->
<script src="https://cdn.rawgit.com/davidshimjs/qrcodejs/gh-pages/qrcode.min.js"></script>

<div class="container mx-auto px-4 py-6 max-w-4xl">
    
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden" data-aos="fade-up">
        
        <!-- Header Institucional -->
        <div class="bg-[#002147] text-white p-6 md:p-8 border-b-4 border-[#005A9C]">
            <div class="flex items-center gap-3 mb-2">
                <span class="bg-white/10 text-white text-xs font-bold px-2.5 py-1 rounded-md uppercase tracking-wider">
                    Servicio Tecnológico
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-white flex items-center gap-3 m-0">
                <i class="fa fa-qrcode text-amber-400"></i> Generador de Códigos QR Institucional
            </h1>
            <p class="text-slate-300 text-xs md:text-sm mt-2 max-w-2xl">
                Cree códigos QR de alta resolución con nivel de corrección de errores grado H para vincular expedientes, oficios, enlaces web o información pública.
            </p>
        </div>

        <!-- Body -->
        <div class="p-6 md:p-8">
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <!-- Columna Formulario (7 cols) -->
                <div class="md:col-span-7">
                    
                    <div class="mb-5">
                        <label for="qrContent" class="block text-xs md:text-sm font-bold text-slate-700 uppercase tracking-wide mb-2">
                            Contenido o URL a codificar:
                        </label>
                        <textarea id="qrContent" 
                                  rows="3" 
                                  class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm md:text-base text-slate-800 focus:outline-none focus:border-[#003f75] focus:ring-2 focus:ring-[#003f75]/20 font-mono transition-all resize-y" 
                                  placeholder="https://ejemplo.ramajudicial.gov.co o texto para el código QR"></textarea>
                        <span class="text-[11px] text-slate-500 mt-1.5 block">
                            <i class="fa fa-info-circle text-[#003f75]"></i> Puede ingresar direcciones web, códigos de expediente o instrucciones de acceso.
                        </span>
                    </div>

                    <!-- Configuración rápida -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="qrSize" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                Tamaño de Salida:
                            </label>
                            <select id="qrSize" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 bg-white focus:outline-none focus:border-[#003f75]">
                                <option value="256" selected>Estándar (256 x 256 px)</option>
                                <option value="384">Mediano (384 x 384 px)</option>
                                <option value="512">Alta Resolución (512 x 512 px)</option>
                            </select>
                        </div>
                        <div>
                            <label for="qrCorrection" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                                Corrección de Error:
                            </label>
                            <select id="qrCorrection" class="w-full px-3 py-2.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 bg-white focus:outline-none focus:border-[#003f75]">
                                <option value="H" selected>Grado H (Máxima resistencia 30%)</option>
                                <option value="Q">Grado Q (Alta 25%)</option>
                                <option value="M">Grado M (Medio 15%)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button type="button" id="generateBtn" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#002147] hover:bg-[#003f75] text-white font-bold text-sm rounded-xl shadow-sm transition-colors">
                            <i class="fa fa-refresh"></i> Generar QR
                        </button>
                        <button type="button" id="clearBtn" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl border border-slate-300 transition-colors">
                            <i class="fa fa-eraser"></i> Limpiar
                        </button>
                    </div>

                </div>

                <!-- Columna Previsualización y Descarga (5 cols) -->
                <div class="md:col-span-5 bg-slate-50 p-6 rounded-2xl border border-slate-200 text-center flex flex-col items-center justify-center">
                    
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-4 block">
                        Vista Previa del Código QR
                    </span>

                    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm inline-block mb-5 min-h-[220px] flex items-center justify-center" id="qrWrapper">
                        <div id="qrcode"></div>
                        <p id="emptyMessage" class="text-slate-400 text-xs m-0 py-10 px-4">
                            <i class="fa fa-qrcode text-4xl mb-2 block text-slate-300"></i>
                            El código QR se generará aquí
                        </p>
                    </div>

                    <div class="w-full space-y-2">
                        <button type="button" id="downloadBtn" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs uppercase tracking-wide rounded-lg shadow-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fa fa-download"></i> Descargar Imagen PNG
                        </button>
                        <button type="button" id="printBtn" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-lg border border-slate-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                            <i class="fa fa-print"></i> Imprimir Código
                        </button>
                    </div>

                </div>

            </div>

        </div>

        <!-- Footer informativo -->
        <div class="bg-slate-50 px-6 py-3 border-t border-slate-200 text-xs text-slate-500 flex items-center justify-between flex-wrap gap-2">
            <span>Dirección Seccional de Administración Judicial de Cali</span>
            <span>Consejo Superior de la Judicatura</span>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let qrCodeInstance = null;
        const qrContainer = document.getElementById('qrcode');
        const emptyMessage = document.getElementById('emptyMessage');
        const downloadBtn = document.getElementById('downloadBtn');
        const printBtn = document.getElementById('printBtn');
        const qrContent = document.getElementById('qrContent');
        const qrSizeSelect = document.getElementById('qrSize');
        const qrCorrectionSelect = document.getElementById('qrCorrection');

        function generateQR() {
            const content = (qrContent.value || '').trim();
            if (!content) {
                qrContainer.innerHTML = '';
                emptyMessage.style.display = 'block';
                downloadBtn.disabled = true;
                printBtn.disabled = true;
                return;
            }

            const size = parseInt(qrSizeSelect.value, 10) || 256;
            const corr = qrCorrectionSelect.value || 'H';
            let correctLevel = QRCode.CorrectLevel.H;
            if (corr === 'M') correctLevel = QRCode.CorrectLevel.M;
            else if (corr === 'Q') correctLevel = QRCode.CorrectLevel.Q;

            qrContainer.innerHTML = '';
            emptyMessage.style.display = 'none';

            qrCodeInstance = new QRCode(qrContainer, {
                text: content,
                width: size,
                height: size,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: correctLevel
            });

            downloadBtn.disabled = false;
            printBtn.disabled = false;
        }

        function downloadQR() {
            const canvas = document.querySelector('#qrcode canvas');
            if (!canvas) return;

            const borderSize = 24;
            const borderedCanvas = document.createElement('canvas');
            borderedCanvas.width = canvas.width + (borderSize * 2);
            borderedCanvas.height = canvas.height + (borderSize * 2);

            const ctx = borderedCanvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, borderedCanvas.width, borderedCanvas.height);
            ctx.drawImage(canvas, borderSize, borderSize);

            const link = document.createElement('a');
            link.href = borderedCanvas.toDataURL('image/png');
            link.download = 'codigo-qr-siris-' + new Date().toISOString().slice(0, 10) + '.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function printQR() {
            const canvas = document.querySelector('#qrcode canvas');
            if (!canvas) return;

            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Impresión Código QR - SIRIS Cali</title>
                    <style>
                        body { font-family: sans-serif; text-align: center; padding: 40px; }
                        h2 { color: #002147; font-size: 18px; margin-bottom: 8px; }
                        p { color: #475569; font-size: 12px; margin-bottom: 24px; }
                        img { max-width: 320px; border: 1px solid #e2e8f0; padding: 12px; border-radius: 8px; }
                    </style>
                </head>
                <body>
                    <h2>Rama Judicial - Seccional Cali</h2>
                    <p>Código QR Oficial</p>
                    <img src="${canvas.toDataURL('image/png')}" alt="Código QR">
                    <script>window.onload = function() { window.print(); window.close(); }<\/script>
                </body>
                </html>
            `);
            printWindow.document.close();
        }

        document.getElementById('generateBtn').addEventListener('click', generateQR);
        document.getElementById('clearBtn').addEventListener('click', function() {
            qrContent.value = '';
            qrContainer.innerHTML = '';
            emptyMessage.style.display = 'block';
            downloadBtn.disabled = true;
            printBtn.disabled = true;
        });

        downloadBtn.addEventListener('click', downloadQR);
        printBtn.addEventListener('click', printQR);

        // Generar un QR inicial sugerido
        qrContent.value = window.location.origin;
        generateQR();
    });
</script>

@endsection
