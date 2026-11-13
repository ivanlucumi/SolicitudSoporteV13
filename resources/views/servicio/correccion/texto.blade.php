@extends('layouts.ensayo1')

@section('title', 'Conversor & Normalizador de Texto - Rama Judicial')
@section('container_class', 'w-full px-2 sm:px-4 md:px-6 lg:px-8 max-w-none')

@push('style')
    <meta name="robots" content="noindex, nofollow">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .text-tool-wrapper {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0, 33, 71, 0.05);
            margin-top: 10px;
            margin-bottom: 30px;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 768px) {
            .text-tool-wrapper {
                padding: 16px 12px;
                border-radius: 12px;
                margin-top: 5px;
            }
        }

        .tool-header {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .tool-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #002147;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        @media (max-width: 640px) {
            .tool-title {
                font-size: 1.35rem;
            }
        }

        .instructions-box {
            background: #f8fafc;
            border-left: 4px solid #005A9C;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #1e293b;
            font-size: 1.02rem;
            border: 1px solid #e2e8f0;
            border-left-width: 4px;
            line-height: 1.65;
        }

        .options-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 640px) {
            .options-panel {
                padding: 14px;
            }
        }

        .options-group-title {
            color: #002147;
            font-size: 0.98rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        @media (max-width: 480px) {
            .options-grid {
                grid-template-columns: 1fr;
            }
        }

        .checkbox-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .checkbox-card:hover {
            border-color: #003f75;
            background: #f1f5f9;
        }

        .checkbox-card input {
            margin-right: 10px;
            cursor: pointer;
            accent-color: #003f75;
            width: 18px;
            height: 18px;
        }

        .checkbox-card label {
            margin: 0;
            cursor: pointer;
            font-size: 0.96rem;
            font-weight: 600;
            color: #1e293b;
            flex: 1;
            line-height: 1.4;
        }

        .workspace-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .workspace-card:focus-within {
            border-color: #003f75;
            box-shadow: 0 0 0 3px rgba(0, 63, 117, 0.12);
        }

        .workspace-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .workspace-title {
            font-size: 0.98rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .workspace-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-tool-btn {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .action-tool-btn:hover {
            background: #002147;
            color: #ffffff;
            border-color: #002147;
        }

        /* Letras Grandes y Legibles para Lectura Cómoda */
        .text-area-box {
            width: 100%;
            border: none;
            padding: 16px 18px;
            font-size: 1.18rem; /* Letra grande y clara */
            color: #0f172a;
            background: #ffffff;
            outline: none;
            resize: vertical;
            height: 480px;
            min-height: 280px;
            line-height: 1.85; /* Espaciado generoso para lectura de textos jurídicos */
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            box-sizing: border-box;
            transition: font-size 0.15s ease;
        }

        @media (max-width: 768px) {
            .text-area-box {
                font-size: 1.05rem;
                height: 320px;
                min-height: 240px;
            }
        }

        .output-box {
            width: 100%;
            border: none;
            padding: 16px 18px;
            height: 480px;
            min-height: 280px;
            overflow-y: auto;
            color: #0f172a;
            background: #f8fafc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 1.18rem; /* Letra grande y clara */
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.85; /* Espaciado generoso para lectura cómoda */
            resize: vertical;
            box-sizing: border-box;
            transition: font-size 0.15s ease;
        }

        @media (max-width: 768px) {
            .output-box {
                font-size: 1.05rem;
                height: 320px;
                min-height: 240px;
            }
        }

        /* Selector dinámico de tamaño de fuente A- / A / A+ */
        .font-scaler-group {
            display: inline-flex;
            align-items: center;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            overflow: hidden;
        }

        .font-scaler-btn {
            border: none;
            background: transparent;
            padding: 4px 9px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            transition: background 0.15s;
            border-right: 1px solid #e2e8f0;
        }

        .font-scaler-btn:last-child {
            border-right: none;
        }

        .font-scaler-btn:hover {
            background: #002147;
            color: #ffffff;
        }

        .font-scaler-btn.active {
            background: #002147;
            color: #ffffff;
        }

        .workspace-footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 8px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: #475569;
        }

        .stats-strip {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
            margin: 22px 0;
            font-size: 0.95rem;
            color: #334155;
            align-items: center;
        }

        .stat-badge {
            font-weight: 700;
            color: #002147;
            background: #e2e8f0;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 0.95rem;
        }

        .btn-upload-file {
            background: #ffffff;
            border: 1px dashed #003f75;
            color: #003f75;
            padding: 9px 18px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.92rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-upload-file:hover {
            background: #f1f5f9;
        }

        .btn-copy-result {
            background: #16a34a;
            color: #ffffff;
            border: none;
            padding: 14px 30px;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
        }

        .btn-copy-result:hover {
            background: #15803d;
        }

        .btn-download-result {
            background: #002147;
            color: #ffffff;
            border: none;
            padding: 14px 26px;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s;
            box-shadow: 0 2px 6px rgba(0, 33, 71, 0.25);
        }

        .btn-download-result:hover {
            background: #003f75;
        }
    </style>
@endpush

@section('content')
<div class="w-full">
    <div class="text-tool-wrapper">
        
        <!-- Header -->
        <div class="tool-header flex items-center justify-between flex-wrap gap-3">
            <div>
                <h1 class="tool-title">
                    <i class="fas fa-spellcheck text-amber-500"></i> Normalizador & Limpiador de Texto
                </h1>
                <p class="text-slate-600 text-sm md:text-base mt-1.5 m-0">
                    Estandarice textos judiciales, remueva tildes no deseadas, normalice puntuación y elimine espacios duplicados con tipografía optimizada de alta legibilidad.
                </p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <span class="bg-[#002147] text-white text-xs font-bold px-3 py-1.5 rounded-full inline-flex items-center gap-1.5 shadow-sm">
                    <i class="fas fa-shield-alt text-emerald-400"></i> Procesamiento Local Seguro
                </span>
                <span class="bg-slate-100 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-full border border-slate-300 inline-flex items-center gap-1.5">
                    <i class="fas fa-expand text-sky-700"></i> Vista 100% Adaptable
                </span>
            </div>
        </div>

        <!-- Instrucciones -->
        <div class="instructions-box">
            <i class="fas fa-info-circle text-[#005A9C] me-1"></i>
            <strong>Instrucciones:</strong> Pegue su texto o cargue un documento <code>.docx</code> o <code>.txt</code>. La conversión se ejecuta de forma segura, privada e instantánea en su navegador web sin transmitir datos a servidores externos. Puede utilizar los controles <strong>[ A- / A / A+ / A++ ]</strong> para cambiar el tamaño de letra según su preferencia.
        </div>

        <!-- Opciones -->
        <div class="options-panel">
            
            <div class="options-group-title">
                <i class="fas fa-sliders-h text-[#005A9C]"></i> Opciones de Formato
            </div>
            <div class="options-grid">
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-uppercase">
                    <label for="opt-uppercase"><i class="fas fa-font me-1"></i> TODO MAYÚSCULAS</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-live" checked>
                    <label for="opt-live"><i class="fas fa-bolt me-1 text-amber-500"></i> En tiempo real</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-keep-hyphen">
                    <label for="opt-keep-hyphen"><i class="fas fa-minus me-1"></i> Conservar Guiones (-)</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-collapse" checked>
                    <label for="opt-collapse"><i class="fas fa-compress me-1"></i> Sin espacios dobles</label>
                </div>
            </div>

            <div class="options-group-title mt-3">
                <i class="fas fa-language text-[#005A9C]"></i> Excepciones de Idioma Español
            </div>
            <div class="options-grid">
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-keep-enie">
                    <label for="opt-keep-enie"><i class="fas fa-n me-1"></i> Conservar Ñ</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-keep-tildes">
                    <label for="opt-keep-tildes"><i class="fas fa-i me-1"></i> Conservar Tildes</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-keep-questions">
                    <label for="opt-keep-questions"><i class="fas fa-question me-1"></i> Conservar ¿ ¡ ? !</label>
                </div>
                <div class="checkbox-card">
                    <input type="checkbox" id="opt-keep-acronyms" checked>
                    <label for="opt-keep-acronyms"><i class="fas fa-building me-1"></i> Conservar Siglas</label>
                </div>
            </div>

        </div>

        <!-- Barra de Herramientas y Carga de Archivos -->
        <div class="flex items-center justify-between mb-4 flex-wrap gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <label class="btn-upload-file" for="file-input" title="Cargar documento Word o TXT">
                    <i class="fas fa-cloud-upload-alt"></i> Cargar Word (.docx) o TXT
                    <input type="file" id="file-input" accept=".docx, .txt, text/plain, application/vnd.openxmlformats-officedocument.wordprocessingml.document" style="display: none;">
                </label>
                <span id="file-name" class="text-sm text-slate-500 font-medium">Ningún archivo cargado</span>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <!-- Selector de tamaño de letra global -->
                <div class="flex items-center gap-1.5 mr-2" title="Ajustar tamaño de letra para lectura cómoda">
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wide"><i class="fas fa-text-height"></i> Letra:</span>
                    <div class="font-scaler-group">
                        <button type="button" class="font-scaler-btn" onclick="setFontSizeLevel(15)" title="Letra Estándar (15px)">A-</button>
                        <button type="button" class="font-scaler-btn active" id="btnFontDef" onclick="setFontSizeLevel(19)" title="Letra Grande Predeterminada (19px)">A</button>
                        <button type="button" class="font-scaler-btn" onclick="setFontSizeLevel(23)" title="Letra Muy Grande (23px)">A+</button>
                        <button type="button" class="font-scaler-btn" onclick="setFontSizeLevel(28)" title="Letra Extra Grande / Accesible (28px)">A++</button>
                    </div>
                </div>

                <button type="button" id="btn-sample" class="action-tool-btn" title="Cargar texto de ejemplo para probar la herramienta">
                    <i class="fas fa-file-alt text-sky-600"></i> Texto de Ejemplo
                </button>
                <button type="button" id="btn-paste" class="action-tool-btn" title="Pegar texto desde el portapapeles">
                    <i class="fas fa-paste text-primary"></i> Pegar
                </button>
                <button type="button" id="btn-clear" class="action-tool-btn text-rose-600 hover:text-white hover:bg-rose-600 hover:border-rose-600" title="Borrar el texto escrito">
                    <i class="fas fa-trash-alt"></i> Limpiar
                </button>
            </div>
        </div>

        <!-- Áreas de Trabajo 100% de Ancho (Grid Responsivo 1 col móvil / 2 cols desktop) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 lg:gap-6">
            
            <!-- Panel Izquierdo: Texto Original -->
            <div class="workspace-card">
                <div class="workspace-header">
                    <span class="workspace-title text-slate-700">
                        <i class="fas fa-pen text-[#003f75]"></i> Texto Original
                    </span>
                    <div class="workspace-actions">
                        <span class="text-sm text-slate-600 font-semibold">
                            <span id="count-in">0</span> caracteres | <span id="words-in">0</span> palabras
                        </span>
                    </div>
                </div>
                <textarea id="input" class="text-area-box" placeholder="Pegue o escriba aquí el texto que desea normalizar..."></textarea>
                <div class="workspace-footer">
                    <span>Área de entrada</span>
                    <span class="text-slate-500">Edición libre</span>
                </div>
            </div>

            <!-- Panel Derecho: Texto Normalizado -->
            <div class="workspace-card">
                <div class="workspace-header">
                    <span class="workspace-title text-emerald-800">
                        <i class="fas fa-check-circle text-emerald-600"></i> Texto Normalizado
                    </span>
                    <div class="workspace-actions">
                        <span class="text-sm text-slate-600 font-semibold mr-2">
                            <span id="count-out">0</span> caracteres | <span id="words-out">0</span> palabras
                        </span>
                        <button type="button" id="btn-copy-header" class="action-tool-btn" title="Copiar resultado">
                            <i class="fas fa-copy text-emerald-600"></i> Copiar
                        </button>
                        <button type="button" id="btn-download-header" class="action-tool-btn" title="Descargar como archivo TXT">
                            <i class="fas fa-download text-[#002147]"></i> .TXT
                        </button>
                    </div>
                </div>
                <div id="output" class="output-box"></div>
                <div class="workspace-footer">
                    <span>Resultado procesado</span>
                    <span class="text-slate-500">Solo lectura / Exportable</span>
                </div>
            </div>

        </div>

        <!-- Barra de Estadísticas -->
        <div class="stats-strip">
            <div>
                <i class="fas fa-remove-format text-[#005A9C] me-1"></i> Tildes removidas: <span id="stat-tildes" class="stat-badge">0</span>
            </div>
            <div>
                <i class="fas fa-quote-right text-[#005A9C] me-1"></i> Signos removidos: <span id="stat-signos" class="stat-badge">0</span>
            </div>
            <div>
                <i class="fas fa-compress text-[#005A9C] me-1"></i> Espacios reducidos: <span id="stat-espacios" class="stat-badge">0</span>
            </div>
            <div>
                <i class="fas fa-percentage text-[#005A9C] me-1"></i> Diferencia de caracteres: <span id="stat-diferencia" class="stat-badge">0</span>
            </div>
        </div>

        <!-- Botones de Acción Finales -->
        <div class="flex items-center justify-center flex-wrap gap-4 pt-2">
            <button id="btn-copy" type="button" class="btn-copy-result">
                <i class="fas fa-copy text-lg"></i> Copiar Resultado al Portapapeles
            </button>
            <button id="btn-download" type="button" class="btn-download-result">
                <i class="fas fa-file-download text-lg"></i> Descargar Documento .TXT
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
    <!-- Mammoth JS para lectura de documentos Word .docx -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.8.0/mammoth.browser.min.js"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const CHAR_MAP = {
            'á':'a','é':'e','í':'i','ó':'o','ú':'u','Á':'A','É':'E','Í':'I','Ó':'O','Ú':'U',
            'ñ':'n','Ñ':'N','ü':'u','Ü':'U','à':'a','è':'e','ì':'i','ò':'o','ù':'u',
            'À':'A','È':'E','Ì':'I','Ò':'O','Ù':'U','ä':'a','ë':'e','ï':'i','ö':'o',
            'Ä':'A','Ë':'E','Ï':'I','Ö':'O','â':'a','ê':'e','î':'i','ô':'o','û':'u',
            'Â':'A','Ê':'E','Î':'I','Ô':'O','Û':'U'
        };
        const ACCENTS_REGEX = /[áéíóúÁÉÍÓÚñÑüÜàèìòùÀÈÌÒÙäëïöÄËÏÖâêîôûÂÊÎÔÛ]/g;
        const ACRONYMS = [
            'DIAN','SENA','SIRIS','PDF','URL','ID','QR','API','JSON','XML',
            'HTML','CSS','JS','PHP','SQL','CPU','RAM','USB','GPS','HTTP',
            'HTTPS','FTP','SMTP','POP3','IMAP','LAN','WAN','VPN','NIT','RUT',
            'EPS','IPS','DANE','SIC','RAMA JUDICIAL','CSJ','DISAJ','ONU','UNESCO','UNICEF'
        ];
        const PUNCT_REGEX = /[¡!¿?"'“”‘’«»()[\]{}\/\\|@#$%^&*_+=<>~`\-°]/g;

        const input = document.getElementById('input');
        const output = document.getElementById('output');
        
        const isChecked = (id) => document.getElementById(id)?.checked || false;

        // Gestión dinámica de tamaño de fuente
        window.setFontSizeLevel = function(px) {
            if (!input || !output) return;
            input.style.fontSize = px + 'px';
            output.style.fontSize = px + 'px';

            document.querySelectorAll('.font-scaler-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('onclick')?.includes(String(px))) {
                    btn.classList.add('active');
                }
            });

            try {
                localStorage.setItem('correccion_texto_custom_font_size', String(px));
            } catch(e) {}
        };

        // Restaurar tamaño guardado o usar 19px por defecto
        try {
            const savedSize = localStorage.getItem('correccion_texto_custom_font_size');
            if (savedSize) {
                setFontSizeLevel(parseInt(savedSize, 10));
            } else {
                setFontSizeLevel(19);
            }
        } catch(e) {
            setFontSizeLevel(19);
        }

        function countWords(str) {
            if (!str) return 0;
            const matches = str.trim().match(/\S+/g);
            return matches ? matches.length : 0;
        }

        function normalizeAccents(text, stats) {
            return text.replace(ACCENTS_REGEX, (char) => {
                if (isChecked('opt-keep-enie') && (char === 'ñ' || char === 'Ñ')) return char;
                if (isChecked('opt-keep-tildes') && 'áéíóúÁÉÍÓÚ'.includes(char)) return char;
                stats.tildesRemoved++;
                return CHAR_MAP[char] || char;
            });
        }

        function removePunctuation(text, stats) {
            return text.replace(PUNCT_REGEX, (char) => {
                if (char === '-' && isChecked('opt-keep-hyphen')) return '-';
                if (isChecked('opt-keep-questions') && (char === '¿' || char === '¡' || char === '?' || char === '!')) return char;
                stats.signsRemoved++;
                return '';
            });
        }

        function normalizeSpaces(text, stats) {
            if (isChecked('opt-collapse')) {
                const before = text.length;
                text = text.replace(/[^\S\r\n]+/g, ' ');
                text = text.replace(/\s+([.,;:!?])/g, '$1');
                stats.spacesRemoved += Math.max(0, before - text.length);
            }
            return text.trim();
        }

        function sentenceCase(text) {
            text = text.toLowerCase();
            text = text.replace(/(^\s*|[.!?\n]\s*[¿¡]*\s*)([\p{L}])/gu, function(match, p1, p2) {
                return p1 + p2.toUpperCase();
            });
            return text;
        }

        function preserveAcronyms(text) {
            if (!isChecked('opt-keep-acronyms')) return text;
            
            ACRONYMS.forEach(acronym => {
                const regex = new RegExp(`\\b${acronym}\\b`, 'gi');
                text = text.replace(regex, acronym.toUpperCase());
            });
            return text;
        }

        function render() {
            const rawText = input.value || '';
            let stats = { tildesRemoved: 0, signsRemoved: 0, spacesRemoved: 0 };
            
            let text = rawText;
            text = normalizeAccents(text, stats);
            text = removePunctuation(text, stats);
            text = normalizeSpaces(text, stats);
            
            if (isChecked('opt-uppercase')) {
                text = text.toUpperCase();
            } else {
                text = sentenceCase(text);
                text = preserveAcronyms(text);
            }

            output.textContent = text;
            
            const rawLen = rawText.length;
            const outLen = text.length;
            const diff = rawLen - outLen;

            document.getElementById('count-in').textContent = rawLen;
            document.getElementById('count-out').textContent = outLen;
            document.getElementById('words-in').textContent = countWords(rawText);
            document.getElementById('words-out').textContent = countWords(text);

            document.getElementById('stat-tildes').textContent = stats.tildesRemoved;
            document.getElementById('stat-signos').textContent = stats.signsRemoved;
            document.getElementById('stat-espacios').textContent = stats.spacesRemoved;
            
            const elDiff = document.getElementById('stat-diferencia');
            if (elDiff) {
                elDiff.textContent = (diff >= 0 ? '-' : '+') + Math.abs(diff);
            }
        }

        let debounceTimer;
        input.addEventListener('input', function() {
            if (isChecked('opt-live')) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(render, 100);
            }
        });

        document.querySelectorAll('.checkbox-card input').forEach(checkbox => {
            checkbox.addEventListener('change', render);
        });

        // Botón Cargar Texto de Ejemplo
        const btnSample = document.getElementById('btn-sample');
        if (btnSample) {
            btnSample.addEventListener('click', function() {
                input.value = "¡¡¡ATENCIÓN SEÑORES JUECES Y MAGISTRADOS DE LA RAMA JUDICIAL!!!\n\n" +
                              "El día de hoy, se hace entrega oficial del memorando N° 1245-A en las sedes de CALI y BUGA. " +
                              "Favor verificar los documentos en formato PDF y enviar el reporte a la DIAN antes de las 18:00 horas... " +
                              "¿¿¿Tiene usted alguna duda sobre el procedimiento???   Comuníquese con el administrador.";
                render();
            });
        }

        // Botón Pegar desde Portapapeles
        const btnPaste = document.getElementById('btn-paste');
        if (btnPaste) {
            btnPaste.addEventListener('click', function() {
                if (navigator.clipboard && navigator.clipboard.readText) {
                    navigator.clipboard.readText().then(text => {
                        input.value = text;
                        render();
                    }).catch(() => {
                        input.focus();
                        alert("Presione Ctrl + V para pegar su texto en el área de entrada.");
                    });
                } else {
                    input.focus();
                    alert("Presione Ctrl + V para pegar su texto en el área de entrada.");
                }
            });
        }

        // Botón Limpiar Todo
        const btnClear = document.getElementById('btn-clear');
        if (btnClear) {
            btnClear.addEventListener('click', function() {
                if (input.value && !confirm('¿Desea borrar todo el texto actual?')) {
                    return;
                }
                input.value = '';
                document.getElementById('file-input').value = '';
                document.getElementById('file-name').textContent = 'Ningún archivo cargado';
                render();
            });
        }

        // Carga de archivos .docx y .txt
        document.getElementById('file-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            
            document.getElementById('file-name').textContent = file.name;
            
            if (file.name.endsWith('.docx')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    if (typeof mammoth !== 'undefined') {
                        mammoth.extractRawText({ arrayBuffer: event.target.result })
                            .then(function(result) {
                                input.value = result.value;
                                render();
                            }).catch(function(err) {
                                alert("No se pudo leer el archivo Word. Verifique que no esté protegido con contraseña.");
                            });
                    } else {
                        alert("Librería de lectura Word cargando, por favor intente en un segundo.");
                    }
                };
                reader.readAsArrayBuffer(file);
            } else {
                const reader = new FileReader();
                reader.onload = function(event) {
                    input.value = event.target.result;
                    render();
                };
                reader.readAsText(file);
            }
        });

        // Función Copiar
        function copyResult(btnElement) {
            const text = output.textContent;
            if (!text) {
                alert("No hay texto procesado para copiar.");
                return;
            }
            
            navigator.clipboard.writeText(text).then(() => {
                const originalHTML = btnElement.innerHTML;
                btnElement.innerHTML = '<i class="fas fa-check text-base"></i> ¡Copiado con Éxito!';
                btnElement.style.background = '#002147';
                btnElement.style.color = '#ffffff';
                
                setTimeout(() => {
                    btnElement.innerHTML = originalHTML;
                    btnElement.style.removeProperty('background');
                    btnElement.style.removeProperty('color');
                }, 2000);
            }).catch(() => {
                alert("Seleccione el texto para copiar manualmente.");
            });
        }

        document.getElementById('btn-copy').addEventListener('click', function() {
            copyResult(this);
        });

        const btnCopyHeader = document.getElementById('btn-copy-header');
        if (btnCopyHeader) {
            btnCopyHeader.addEventListener('click', function() {
                copyResult(this);
            });
        }

        // Función Descargar .TXT
        function downloadTxt() {
            const text = output.textContent;
            if (!text) {
                alert("No hay texto procesado para descargar.");
                return;
            }
            const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'texto_normalizado_' + (new Date().toISOString().slice(0, 10)) + '.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        const btnDownload = document.getElementById('btn-download');
        if (btnDownload) {
            btnDownload.addEventListener('click', downloadTxt);
        }

        const btnDownloadHeader = document.getElementById('btn-download-header');
        if (btnDownloadHeader) {
            btnDownloadHeader.addEventListener('click', downloadTxt);
        }

        render();
    });
    </script>
@endpush
