@extends('layouts.ensayo1')

@section('title', 'Sorteador Criptográfico y Generador de Números Aleatorios - SIRIS Cali')

@push('style')
<style>
    :root {
        --brand-blue: #004182;
        --brand-blue-hover: #002d5b;
        --brand-navy: #001b3a;
        --brand-blue-soft: #eff6ff;
        --brand-blue-border: #bfdbfe;
        --bg-panel: #ffffff;
        --bg-surface: #f8fafc;
        --border-color: #e2e8f0;
        --text-title: #0f172a;
        --text-body: #334155;
        --text-muted: #64748b;
        --color-success: #16a34a;
        --color-danger: #dc2626;
        --color-warning: #d97706;
    }

    /* Contenedor Principal (Sin Degradados) */
    .random-app-container {
        max-width: 1140px;
        margin: 0 auto;
        color: var(--text-body);
    }

    /* Cabecera Institucional */
    .hero-panel {
        background-color: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px 32px;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(0, 33, 71, 0.05);
    }

    .security-badge-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }

    .sec-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #f1f5f9;
        border: 1px solid var(--border-color);
        border-radius: 9999px;
        padding: 4px 12px;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--brand-blue);
    }

    .sec-badge-highlight {
        background-color: var(--brand-blue-soft);
        border-color: var(--brand-blue-border);
        color: var(--brand-blue);
    }

    /* Tarjeta de Control */
    .control-card {
        background-color: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 4px 15px rgba(0, 33, 71, 0.05);
        margin-bottom: 24px;
    }

    .card-section-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-title);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Botones de Ajustes Rápidos (Presets) */
    .preset-btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .preset-btn {
        background-color: #f8fafc;
        border: 1px solid var(--border-color);
        color: var(--text-body);
        font-size: 12.5px;
        font-weight: 600;
        padding: 8px 14px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .preset-btn:hover {
        background-color: var(--brand-blue-soft);
        border-color: var(--brand-blue-border);
        color: var(--brand-blue);
        transform: translateY(-1px);
    }

    .preset-btn.active {
        background-color: var(--brand-blue);
        border-color: var(--brand-blue);
        color: #ffffff;
    }

    /* Entradas Numéricas */
    .form-label-modern {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-title);
        margin-bottom: 6px;
        display: block;
    }

    .form-input-modern {
        width: 100%;
        height: 44px;
        background-color: #ffffff;
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-title);
        transition: all 0.2s ease;
        outline: none;
    }

    .form-input-modern:focus {
        border-color: var(--brand-blue);
        box-shadow: 0 0 0 3px rgba(0, 65, 130, 0.12);
    }

    /* Opciones y Switches */
    .options-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
        margin: 18px 0;
        padding: 16px;
        background-color: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 12px;
    }

    .option-item {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        user-select: none;
    }

    .option-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: var(--brand-blue);
        cursor: pointer;
    }

    .option-item-text {
        font-size: 13px;
        font-weight: 500;
        color: var(--text-body);
    }

    /* Botón Principal de Sorteo */
    .btn-action-primary {
        background-color: var(--brand-blue);
        color: #ffffff;
        border: 1px solid var(--brand-blue);
        border-radius: 12px;
        padding: 14px 28px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(0, 65, 130, 0.25);
    }

    .btn-action-primary:hover {
        background-color: var(--brand-blue-hover);
        border-color: var(--brand-blue-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 65, 130, 0.35);
    }

    .btn-action-primary:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }

    .btn-action-secondary {
        background-color: #ffffff;
        color: var(--text-body);
        border: 1.5px solid var(--border-color);
        border-radius: 12px;
        padding: 12px 20px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }

    .btn-action-secondary:hover {
        background-color: #f1f5f9;
        color: var(--brand-blue);
        border-color: #cbd5e1;
    }

    /* Área de Animación y Tómbola Digital */
    .drum-stage {
        display: none;
        background-color: #ffffff;
        border: 2px dashed var(--brand-blue);
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        margin: 20px 0;
    }

    .drum-stage.active {
        display: block;
        animation: pulseBorder 1s infinite alternate;
    }

    @keyframes pulseBorder {
        from { border-color: var(--brand-blue); }
        to { border-color: #0284c7; }
    }

    .drum-digit-display {
        font-size: 64px;
        font-weight: 900;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: var(--brand-blue);
        letter-spacing: 2px;
        min-height: 85px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .drum-caption {
        font-size: 13.5px;
        color: var(--text-muted);
        font-weight: 600;
        margin-top: 8px;
    }

    /* Grilla de Resultados de Balotas */
    .ball-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 20px 0;
        justify-content: center;
        max-height: 480px;
        overflow-y: auto;
        padding: 10px;
    }

    .ball-item {
        background-color: #ffffff;
        border: 2px solid var(--brand-blue);
        border-radius: 14px;
        min-width: 80px;
        height: 80px;
        padding: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0, 65, 130, 0.1);
        transition: transform 0.2s ease;
        animation: ballPop 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    .ball-item:hover {
        transform: translateY(-3px) scale(1.05);
        border-color: var(--brand-blue-hover);
    }

    @keyframes ballPop {
        0% { transform: scale(0.6); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    .ball-index {
        font-size: 10px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ball-number {
        font-size: 26px;
        font-weight: 800;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: var(--brand-blue);
        line-height: 1.1;
    }

    /* Certificado de Integridad y Sello Criptográfico */
    .cert-seal-card {
        background-color: #f8fafc;
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 22px;
        margin-top: 24px;
    }

    .cert-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 12px;
    }

    .cert-hash-box {
        background-color: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 8px 12px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11px;
        color: #475569;
        word-break: break-all;
    }

    /* Historial */
    .history-table-wrapper {
        overflow-x: auto;
        margin-top: 14px;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .history-table th {
        background-color: #f1f5f9;
        color: var(--text-title);
        padding: 10px 14px;
        font-weight: 700;
        text-align: left;
        border-bottom: 1.5px solid var(--border-color);
    }

    .history-table td {
        padding: 10px 14px;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-body);
    }

    .history-table tr:hover {
        background-color: #f8fafc;
    }

    /* Modal Institucional */
    .siris-modal-backdrop {
        position: fixed;
        inset: 0;
        background-color: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .siris-modal-backdrop.show {
        display: flex;
    }

    .siris-modal-content {
        background-color: #ffffff;
        border-radius: 18px;
        max-width: 680px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        border: 1px solid var(--border-color);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        padding: 28px;
    }

    /* Urna Status Bar */
    .urn-status-bar {
        background-color: var(--brand-blue-soft);
        border: 1px solid var(--brand-blue-border);
        border-radius: 10px;
        padding: 10px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 12.5px;
        color: var(--brand-blue);
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="random-app-container">

    <!-- 1. Cabecera Institucional y Seguridad -->
    <header class="hero-panel" data-aos="fade-down">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#004182] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    <i class="bi bi-shield-check"></i> Plataforma Oficial de Fe Pública y Transparencia
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#0f172a] mt-2 mb-1 tracking-tight">
                    Generador y Sorteador Criptográfico de Números Aleatorios
                </h1>
                <p class="text-sm text-slate-600 max-w-3xl leading-relaxed">
                    Sistema de generación aleatoria institucional protegido con generadores CSPRNG con certificación FIPS y firma digital HMAC-SHA256. Diseñado para sorteos judiciales, repartos, asignación de turnos y procesos de bienestar sin riesgo de sesgo o fraude.
                </p>
            </div>
            <button type="button" class="btn-action-secondary self-start md:self-center" id="btnOpenVerifierModal">
                <i class="bi bi-patch-check"></i>
                <span>Verificar Sorteo Previo</span>
            </button>
        </div>

        <div class="security-badge-group">
            <span class="sec-badge sec-badge-highlight"><i class="bi bi-cpu"></i> Motor CSPRNG (random_int)</span>
            <span class="sec-badge"><i class="bi bi-key"></i> Firma HMAC-SHA256</span>
            <span class="sec-badge"><i class="bi bi-check2-circle"></i> Cero Repeticiones Garantizado</span>
            <span class="sec-badge"><i class="bi bi-journal-text"></i> Acta de Auditoría ISO 27001</span>
            <span class="sec-badge"><i class="bi bi-soundwave"></i> Sonido Sintético Web Audio</span>
        </div>
    </header>

    <!-- Estado de Balotera Acumulativa (si está activo) -->
    <div id="urnStatusBar" class="urn-status-bar" style="display: none;">
        <div class="flex items-center gap-2">
            <i class="bi bi-basket2-fill text-lg"></i>
            <span>Modo Balotera Acumulativa Activo:</span>
            <span id="urnRemainingText" class="font-bold">0 números disponibles restantes</span>
        </div>
        <button type="button" class="btn-action-secondary text-xs py-1 px-3" id="btnResetUrn">
            <i class="bi bi-arrow-clockwise"></i> Reiniciar Urna
        </button>
    </div>

    <!-- 2. Panel Principal de Configuración -->
    <div class="control-card" data-aos="fade-up">
        <div class="card-section-title">
            <i class="bi bi-sliders text-[#004182]"></i>
            <span>Configuración del Sorteo o Extracción</span>
        </div>

        <!-- Preajustes Rápidos -->
        <div>
            <label class="form-label-modern text-xs text-slate-500 mb-2">Preajustes habituales:</label>
            <div class="preset-btn-group">
                <button type="button" class="preset-btn" data-min="1" data-max="2" data-count="1" data-unique="1" data-title="Lanzamiento de Moneda">
                    <i class="bi bi-coin"></i> Moneda (1 a 2)
                </button>
                <button type="button" class="preset-btn" data-min="1" data-max="6" data-count="1" data-unique="1" data-title="Tirada de Dado">
                    <i class="bi bi-dice-6"></i> Dado (1 a 6)
                </button>
                <button type="button" class="preset-btn" data-min="0" data-max="36" data-count="1" data-unique="1" data-title="Ruleta Francesa">
                    <i class="bi bi-disc"></i> Ruleta (0 a 36)
                </button>
                <button type="button" class="preset-btn" data-min="1" data-max="45" data-count="6" data-unique="1" data-title="Baloto / Lotería">
                    <i class="bi bi-ticket-perforated"></i> Baloto (6 de 45)
                </button>
                <button type="button" class="preset-btn active" data-min="1" data-max="100" data-count="5" data-unique="1" data-title="Sorteo 1 a 100">
                    <i class="bi bi-trophy"></i> Sorteo 1 a 100 (5 balotas)
                </button>
                <button type="button" class="preset-btn" data-min="1" data-max="10" data-count="1" data-unique="1" data-title="Reparto Judicial">
                    <i class="bi bi-briefcase"></i> Reparto Rango 1-10
                </button>
            </div>
        </div>

        <!-- Formulario -->
        <form id="formNumeroAleatorio" onsubmit="return false;">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <label for="inputMin" class="form-label-modern">Número Mínimo (Desde):</label>
                    <input type="number" id="inputMin" class="form-input-modern" value="1" step="1" required>
                </div>
                <div>
                    <label for="inputMax" class="form-label-modern">Número Máximo (Hasta):</label>
                    <input type="number" id="inputMax" class="form-input-modern" value="100" step="1" required>
                </div>
                <div>
                    <label for="inputCount" class="form-label-modern">Cantidad de Números:</label>
                    <input type="number" id="inputCount" class="form-input-modern" value="5" min="1" max="1000" step="1" required>
                </div>
                <div>
                    <label for="selectSort" class="form-label-modern">Orden de Presentación:</label>
                    <select id="selectSort" class="form-input-modern">
                        <option value="none">Orden de extracción (original)</option>
                        <option value="asc">Menor a Mayor (Ascendente)</option>
                        <option value="desc">Mayor a Menor (Descendente)</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label for="inputTitle" class="form-label-modern">Motivo o Título del Sorteo (Opcional para el Acta):</label>
                <input type="text" id="inputTitle" class="form-input-modern" placeholder="Ej: Sorteo Oficial de Turnos - Juzgado 3ro Penal Municipal" maxlength="120" value="Sorteo General Institucional">
            </div>

            <!-- Opciones y Modos de Seguridad -->
            <div class="options-grid">
                <label class="option-item" for="chkUnique">
                    <input type="checkbox" id="chkUnique" checked>
                    <span class="option-item-text"><strong>Sin duplicados</strong> (Garantizar números únicos en la extracción)</span>
                </label>

                <label class="option-item" for="chkUrnMode">
                    <input type="checkbox" id="chkUrnMode">
                    <span class="option-item-text"><strong>Modo Balotera Acumulativa</strong> (No repetir números extraídos en sorteos previos)</span>
                </label>

                <label class="option-item" for="chkAnimation">
                    <input type="checkbox" id="chkAnimation" checked>
                    <span class="option-item-text"><strong>Animación de Tómbola Digital</strong> (Efecto de suspenso visual 2026)</span>
                </label>

                <label class="option-item" for="chkAudio">
                    <input type="checkbox" id="chkAudio" checked>
                    <span class="option-item-text"><strong>Efecto de Sonido Sintético</strong> (Web Audio API)</span>
                </label>
            </div>

            <!-- Opciones Avanzadas Colapsables (Exclusiones Manuales) -->
            <details class="mb-5 text-sm text-slate-600 bg-white border border-slate-200 rounded-lg p-3">
                <summary class="font-semibold cursor-pointer text-[#004182] hover:underline flex items-center gap-2">
                    <i class="bi bi-gear-fill"></i> Opciones Avanzadas: Exclusiones Manuales
                </summary>
                <div class="mt-3">
                    <label for="inputExclusions" class="form-label-modern text-xs">
                        Números a excluir manualmente (separados por coma):
                    </label>
                    <input type="text" id="inputExclusions" class="form-input-modern" placeholder="Ej: 7, 13, 44">
                    <p class="text-xs text-slate-500 mt-1">Estos números no podrán ser seleccionados bajo ninguna circunstancia por el algoritmo.</p>
                </div>
            </details>

            <!-- Botones de Acción -->
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" class="btn-action-primary" id="btnExecuteDraw">
                    <i class="bi bi-dice-5-fill text-lg"></i>
                    <span id="btnExecuteText">Girar Balotera y Extraer</span>
                </button>

                <button type="button" class="btn-action-secondary" id="btnQuickDraw">
                    <i class="bi bi-lightning-charge"></i>
                    <span>Extracción Directa (Sin Animación)</span>
                </button>

                <button type="button" class="btn-action-secondary" id="btnClearResults">
                    <i class="bi bi-trash3"></i>
                    <span>Limpiar Pantalla</span>
                </button>
            </div>
        </form>
    </div>

    <!-- 3. Escenario de Animación / Tómbola Digital -->
    <div class="drum-stage" id="drumStage">
        <div class="drum-digit-display" id="drumDigits">00</div>
        <div class="drum-caption">
            <i class="bi bi-arrow-repeat animate-spin inline-block text-lg"></i>
            <span id="drumStatusText">Extrayendo balotas criptográficas seguras...</span>
        </div>
    </div>

    <!-- 4. Contenedor de Resultados Oficiales -->
    <div id="resultsCard" class="control-card" style="display: none;" data-aos="zoom-in">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 pb-3 border-b border-slate-200">
            <div>
                <span class="text-xs font-bold uppercase text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                    <i class="bi bi-check-circle-fill"></i> Extracción Exitosa
                </span>
                <h2 class="text-xl font-bold text-slate-900 mt-1" id="resultTitle">Resultado del Sorteo</h2>
                <span class="text-xs text-slate-500" id="resultTimestamp">Fecha de emisión: --</span>
            </div>

            <!-- Botones de Utilidades y Exportación -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="btn-action-secondary text-xs py-1.5 px-3" id="btnCopyInline" title="Copiar en una sola línea">
                    <i class="bi bi-clipboard"></i> Copiar Línea
                </button>
                <button type="button" class="btn-action-secondary text-xs py-1.5 px-3" id="btnCopyList" title="Copiar lista vertical">
                    <i class="bi bi-list-ol"></i> Copiar Lista
                </button>
                <button type="button" class="btn-action-secondary text-xs py-1.5 px-3" id="btnDownloadTxt" title="Descargar acta en texto">
                    <i class="bi bi-download"></i> Descargar TXT
                </button>
                <button type="button" class="btn-action-primary text-xs py-1.5 px-3" id="btnViewCertificate">
                    <i class="bi bi-award"></i> Ver Acta Oficial
                </button>
            </div>
        </div>

        <!-- Balotas Digitales -->
        <div class="ball-grid" id="ballGrid"></div>

        <!-- Certificado de Integridad y Sello Criptográfico -->
        <div class="cert-seal-card">
            <div class="cert-meta-row">
                <div>
                    <span class="text-xs font-semibold text-slate-500">Código de Validación Pública:</span>
                    <div class="text-base font-extrabold text-[#004182] font-mono" id="certVerificationCode">SIRIS-XXXX-XXXX</div>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500">Identificador Único (UUID):</span>
                    <div class="text-xs font-mono text-slate-700" id="certDrawUuid">--</div>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500">Mecanismo de Seguridad:</span>
                    <div class="text-xs font-semibold text-emerald-700 flex items-center gap-1">
                        <i class="bi bi-lock-fill"></i> CSPRNG + HMAC-SHA256
                    </div>
                </div>
            </div>

            <div>
                <span class="text-xs font-semibold text-slate-500 mb-1 block">Firma Digital del Servidor (Audit Hash):</span>
                <div class="cert-hash-box" id="certHashDisplay">--</div>
            </div>
        </div>
    </div>

    <!-- 5. Historial de Sorteos de la Sesión -->
    <div class="control-card" data-aos="fade-up">
        <div class="flex items-center justify-between mb-2">
            <div class="card-section-title mb-0">
                <i class="bi bi-clock-history text-[#004182]"></i>
                <span>Historial de Sorteos de la Sesión Activa</span>
            </div>
            <button type="button" class="text-xs text-slate-500 hover:text-red-600 font-semibold" id="btnClearHistory">
                <i class="bi bi-trash"></i> Vaciar Historial
            </button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Registro cronológico de todas las extracciones realizadas durante su navegación actual.</p>

        <div class="history-table-wrapper">
            <table class="history-table" id="historyTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha / Hora</th>
                        <th>Título / Motivo</th>
                        <th>Rango</th>
                        <th>Cantidad</th>
                        <th>Números Obtenidos</th>
                        <th>Código Oficial</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody id="historyTableBody">
                    <tr id="emptyHistoryRow">
                        <td colspan="8" class="text-center text-slate-400 py-6">
                            No se han realizado sorteos en esta sesión. Configure los parámetros y presione "Girar Balotera".
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL INSTITUCIONAL: CERTIFICADO Y ACTA DE TRANSPARENCIA -->
<div class="siris-modal-backdrop" id="certificateModal" role="dialog" aria-modal="true">
    <div class="siris-modal-content">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
            <div class="flex items-center gap-2">
                <img src="{{ asset('img/icono.png') }}" alt="Rama Judicial" class="w-8 h-8">
                <div>
                    <h3 class="text-lg font-bold text-slate-900 leading-tight">Acta Oficial de Transparencia de Sorteo</h3>
                    <p class="text-xs text-slate-500">Consejo Superior de la Judicatura • Rama Judicial de Colombia</p>
                </div>
            </div>
            <button type="button" class="text-slate-400 hover:text-slate-700 text-2xl font-bold" id="btnCloseCertModal">&times;</button>
        </div>

        <div id="certPrintArea" class="space-y-4 text-sm text-slate-700">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs leading-relaxed text-[#004182]">
                <strong>Certificación de Imparcialidad:</strong> Se deja constancia de que los números detallados a continuación fueron obtenidos de forma no manipulada ni predecible, utilizando el generador criptográfico institucional del sistema SIRIS Cali.
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div><strong>Título:</strong> <span id="modalTitle">--</span></div>
                <div><strong>Fecha y Hora:</strong> <span id="modalDate">--</span></div>
                <div><strong>Rango Evaluado:</strong> <span id="modalRange">--</span></div>
                <div><strong>Cantidad de Balotas:</strong> <span id="modalCount">--</span></div>
                <div><strong>Criterio Unicidad:</strong> <span id="modalUnique">--</span></div>
                <div><strong>Código de Validación:</strong> <span class="font-mono font-bold text-[#004182]" id="modalCode">--</span></div>
            </div>

            <div>
                <strong class="block text-xs mb-1">Orden de Extracción (Cronológico):</strong>
                <div class="p-3 bg-slate-100 rounded-lg font-mono text-sm font-bold text-[#004182] break-all" id="modalNumbersChronological">--</div>
            </div>

            <div id="modalSortedBox" style="display: none;">
                <strong class="block text-xs mb-1">Números Ordenados:</strong>
                <div class="p-3 bg-slate-50 rounded-lg font-mono text-sm text-slate-700 break-all" id="modalNumbersSorted">--</div>
            </div>

            <div>
                <strong class="block text-xs mb-1">Sello Criptográfico Digital (HMAC-SHA256):</strong>
                <div class="p-2 bg-slate-50 border border-slate-200 rounded text-[11px] font-mono break-all text-slate-600" id="modalSignature">--</div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6 pt-3 border-t border-slate-200">
            <button type="button" class="btn-action-secondary text-xs" onclick="window.print();">
                <i class="bi bi-printer"></i> Imprimir Acta
            </button>
            <button type="button" class="btn-action-primary text-xs" id="btnCloseCertModalBtn">
                Entendido y Cerrar
            </button>
        </div>
    </div>
</div>

<!-- MODAL DE CONSULTA Y VERIFICACIÓN EXTERNA -->
<div class="siris-modal-backdrop" id="verifierModal" role="dialog" aria-modal="true">
    <div class="siris-modal-content">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <i class="bi bi-patch-check text-[#004182]"></i> Verificador Público de Autenticidad
            </h3>
            <button type="button" class="text-slate-400 hover:text-slate-700 text-2xl font-bold" id="btnCloseVerifierModal">&times;</button>
        </div>

        <p class="text-xs text-slate-600 mb-4">
            Ingrese el Código Oficial de Verificación (ej. <code>SIRIS-XXXX-XXXX</code>) o el UUID para consultar la legitimidad del sorteo en la base de firmas institucionales.
        </p>

        <form id="formVerifyDraw" onsubmit="return false;" class="space-y-3">
            <div>
                <label for="inputVerifyCode" class="form-label-modern text-xs">Código Oficial o UUID:</label>
                <input type="text" id="inputVerifyCode" class="form-input-modern font-mono uppercase" placeholder="SIRIS-XXXX-XXXX" required>
            </div>
            <button type="button" class="btn-action-primary w-full text-sm" id="btnSubmitVerify">
                <i class="bi bi-search"></i> Validar Certificado en el Servidor
            </button>
        </form>

        <div id="verifyResultArea" class="mt-4" style="display: none;"></div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        'use strict';

        // Variables de estado
        var sessionHistory = [];
        var cumulativeUrn = new Set();
        var currentDrawData = null;
        var audioContext = null;

        // Elementos DOM
        var inputMin = document.getElementById('inputMin');
        var inputMax = document.getElementById('inputMax');
        var inputCount = document.getElementById('inputCount');
        var selectSort = document.getElementById('selectSort');
        var inputTitle = document.getElementById('inputTitle');
        var chkUnique = document.getElementById('chkUnique');
        var chkUrnMode = document.getElementById('chkUrnMode');
        var chkAnimation = document.getElementById('chkAnimation');
        var chkAudio = document.getElementById('chkAudio');
        var inputExclusions = document.getElementById('inputExclusions');

        var btnExecuteDraw = document.getElementById('btnExecuteDraw');
        var btnQuickDraw = document.getElementById('btnQuickDraw');
        var btnClearResults = document.getElementById('btnClearResults');
        var btnResetUrn = document.getElementById('btnResetUrn');
        var urnStatusBar = document.getElementById('urnStatusBar');
        var urnRemainingText = document.getElementById('urnRemainingText');

        var drumStage = document.getElementById('drumStage');
        var drumDigits = document.getElementById('drumDigits');
        var drumStatusText = document.getElementById('drumStatusText');

        var resultsCard = document.getElementById('resultsCard');
        var ballGrid = document.getElementById('ballGrid');
        var resultTitle = document.getElementById('resultTitle');
        var resultTimestamp = document.getElementById('resultTimestamp');
        var certVerificationCode = document.getElementById('certVerificationCode');
        var certDrawUuid = document.getElementById('certDrawUuid');
        var certHashDisplay = document.getElementById('certHashDisplay');

        var historyTableBody = document.getElementById('historyTableBody');
        var btnClearHistory = document.getElementById('btnClearHistory');

        // Modal Certificado
        var certificateModal = document.getElementById('certificateModal');
        var btnViewCertificate = document.getElementById('btnViewCertificate');
        var btnCloseCertModal = document.getElementById('btnCloseCertModal');
        var btnCloseCertModalBtn = document.getElementById('btnCloseCertModalBtn');

        // Modal Verificador
        var verifierModal = document.getElementById('verifierModal');
        var btnOpenVerifierModal = document.getElementById('btnOpenVerifierModal');
        var btnCloseVerifierModal = document.getElementById('btnCloseVerifierModal');
        var btnSubmitVerify = document.getElementById('btnSubmitVerify');
        var inputVerifyCode = document.getElementById('inputVerifyCode');
        var verifyResultArea = document.getElementById('verifyResultArea');

        // Web Audio API: Sonidos Sintéticos Livianos
        function playTone(freq, type, duration) {
            if (!chkAudio.checked) return;
            try {
                if (!audioContext) {
                    audioContext = new (window.AudioContext || window.webkitAudioContext)();
                }
                var osc = audioContext.createOscillator();
                var gain = audioContext.createGain();
                osc.type = type || 'sine';
                osc.frequency.setValueAtTime(freq, audioContext.currentTime);
                gain.gain.setValueAtTime(0.08, audioContext.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + duration);
                osc.connect(gain);
                gain.connect(audioContext.destination);
                osc.start();
                osc.stop(audioContext.currentTime + duration);
            } catch (e) {
                // Silencioso en navegadores sin soporte
            }
        }

        // Manejo de Preajustes (Presets)
        document.querySelectorAll('.preset-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.preset-btn').forEach(function (b) { b.classList.remove('active'); });
                this.classList.add('active');

                inputMin.value = this.dataset.min;
                inputMax.value = this.dataset.max;
                inputCount.value = this.dataset.count;
                chkUnique.checked = this.dataset.unique === '1';
                if (this.dataset.title) {
                    inputTitle.value = this.dataset.title;
                }
                updateUrnStatus();
            });
        });

        // Actualización de estado de la urna
        function updateUrnStatus() {
            if (!chkUrnMode.checked) {
                urnStatusBar.style.display = 'none';
                return;
            }
            urnStatusBar.style.display = 'flex';
            var min = parseInt(inputMin.value, 10) || 0;
            var max = parseInt(inputMax.value, 10) || 0;
            var total = Math.max(0, max - min + 1);
            var inUrn = 0;
            cumulativeUrn.forEach(function (val) {
                if (val >= min && val <= max) inUrn++;
            });
            var remaining = Math.max(0, total - inUrn);
            urnRemainingText.textContent = remaining + ' números disponibles en la urna (' + inUrn + ' extraídos previamente)';
        }

        chkUrnMode.addEventListener('change', updateUrnStatus);
        inputMin.addEventListener('input', updateUrnStatus);
        inputMax.addEventListener('input', updateUrnStatus);

        btnResetUrn.addEventListener('click', function () {
            cumulativeUrn.clear();
            updateUrnStatus();
            Swal.fire({
                icon: 'info',
                title: 'Urna Reiniciada',
                text: 'Se han reincorporado todos los números para futuras extracciones.',
                confirmButtonColor: '#004182'
            });
        });

        // Obtener números excluidos combinados
        function getCombinedExclusions() {
            var exclusions = [];
            // 1. Exclusiones acumulativas de la urna
            if (chkUrnMode.checked) {
                cumulativeUrn.forEach(function (num) { exclusions.push(num); });
            }
            // 2. Exclusiones manuales ingresadas en el campo
            var manual = inputExclusions.value.split(',');
            manual.forEach(function (item) {
                var clean = item.trim();
                if (clean !== '' && !isNaN(clean)) {
                    exclusions.push(parseInt(clean, 10));
                }
            });
            return Array.from(new Set(exclusions));
        }

        // Ejecutar Sorteo
        function triggerDraw(withAnimation) {
            var min = parseInt(inputMin.value, 10);
            var max = parseInt(inputMax.value, 10);
            var count = parseInt(inputCount.value, 10);
            var unique = chkUnique.checked;
            var sort = selectSort.value;
            var title = inputTitle.value.trim() || 'Sorteo Oficial';
            var exclude = getCombinedExclusions();

            if (isNaN(min) || isNaN(max) || isNaN(count)) {
                Swal.fire({ icon: 'warning', title: 'Datos incompletos', text: 'Por favor complete todos los campos numéricos.', confirmButtonColor: '#004182' });
                return;
            }

            if (max < min) {
                Swal.fire({ icon: 'warning', title: 'Rango Inválido', text: 'El valor máximo debe ser mayor o igual al mínimo.', confirmButtonColor: '#004182' });
                return;
            }

            if (count < 1 || count > 1000) {
                Swal.fire({ icon: 'warning', title: 'Cantidad Inválida', text: 'La cantidad debe estar entre 1 y 1,000.', confirmButtonColor: '#004182' });
                return;
            }

            var rangeTotal = (max - min + 1);
            var excludeInRange = exclude.filter(function (n) { return n >= min && n <= max; });
            var available = rangeTotal - excludeInRange.length;

            if (unique && available < count) {
                Swal.fire({
                    icon: 'error',
                    title: 'Límite de Disponibilidad',
                    text: 'El rango seleccionado solo cuenta con ' + available + ' números disponibles (tras descontar ' + excludeInRange.length + ' exclusiones), pero solicitó ' + count + '.',
                    confirmButtonColor: '#004182'
                });
                return;
            }

            btnExecuteDraw.disabled = true;
            btnQuickDraw.disabled = true;

            var tokenMeta = document.querySelector('meta[name="csrf-token"]');
            var csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

            // Si hay animación, activamos la tómbola visual
            var showAnim = withAnimation && chkAnimation.checked;
            var animInterval = null;

            if (showAnim) {
                drumStage.classList.add('active');
                resultsCard.style.display = 'none';
                var animTicks = 0;
                animInterval = setInterval(function () {
                    animTicks++;
                    var sampleVal = Math.floor(Math.random() * (max - min + 1)) + min;
                    drumDigits.textContent = sampleVal;
                    playTone(200 + (animTicks * 15) % 400, 'triangle', 0.05);
                }, 60);
            }

            fetch('{{ route("generar.numeros") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    min: min,
                    max: max,
                    count: count,
                    unique: unique,
                    sort: sort,
                    draw_title: title,
                    exclude: exclude
                })
            })
            .then(function (res) {
                if (!res.ok) {
                    return res.json().then(function (err) { throw err; });
                }
                return res.json();
            })
            .then(function (data) {
                var delay = showAnim ? 1600 : 0;
                setTimeout(function () {
                    if (animInterval) clearInterval(animInterval);
                    drumStage.classList.remove('active');

                    renderResults(data);

                    // Si está en modo acumulativo, agregamos los números al set
                    if (chkUrnMode.checked && Array.isArray(data.numbers)) {
                        data.numbers.forEach(function (n) { cumulativeUrn.add(n); });
                        updateUrnStatus();
                    }

                    // Tono de éxito
                    playTone(587, 'sine', 0.2);
                    setTimeout(function () { playTone(880, 'sine', 0.35); }, 150);
                }, delay);
            })
            .catch(function (err) {
                if (animInterval) clearInterval(animInterval);
                drumStage.classList.remove('active');
                var msg = (err && err.error) ? err.error : 'Ocurrió un error al procesar la solicitud.';
                Swal.fire({ icon: 'error', title: 'Error en el Sorteo', text: msg, confirmButtonColor: '#004182' });
            })
            .finally(function () {
                btnExecuteDraw.disabled = false;
                btnQuickDraw.disabled = false;
            });
        }

        btnExecuteDraw.addEventListener('click', function () { triggerDraw(true); });
        btnQuickDraw.addEventListener('click', function () { triggerDraw(false); });

        // Renderizar Resultados
        function renderResults(data) {
            currentDrawData = data;
            resultsCard.style.display = 'block';
            resultTitle.textContent = data.title || inputTitle.value || 'Resultado Oficial de Extracción';
            resultTimestamp.textContent = 'Fecha y hora del servidor: ' + data.timestamp + ' (UTC-5)';
            certVerificationCode.textContent = data.verification_code;
            certDrawUuid.textContent = data.draw_id;
            certHashDisplay.textContent = data.signature;

            ballGrid.innerHTML = '';
            var numbers = data.numbers || [];

            numbers.forEach(function (num, idx) {
                var ball = document.createElement('div');
                ball.className = 'ball-item';
                ball.style.animationDelay = (idx * 45) + 'ms';
                ball.innerHTML = '<span class="ball-index">#' + (idx + 1) + '</span><span class="ball-number">' + num + '</span>';
                ballGrid.appendChild(ball);
            });

            // Registrar en historial
            addHistoryRecord(data);
        }

        // Registrar en tabla de historial
        function addHistoryRecord(data) {
            sessionHistory.unshift(data);
            var emptyRow = document.getElementById('emptyHistoryRow');
            if (emptyRow) emptyRow.remove();

            var tr = document.createElement('tr');
            var numbersPreview = data.numbers.slice(0, 5).join(', ') + (data.numbers.length > 5 ? '... (+' + (data.numbers.length - 5) + ' más)' : '');

            tr.innerHTML = `
                <td><strong>${sessionHistory.length}</strong></td>
                <td>${data.timestamp}</td>
                <td>${data.title || inputTitle.value}</td>
                <td>${data.min} a ${data.max}</td>
                <td><span class="font-bold">${data.count}</span></td>
                <td class="font-mono text-xs">${numbersPreview}</td>
                <td class="font-mono text-xs font-bold text-[#004182]">${data.verification_code}</td>
                <td>
                    <button type="button" class="btn-action-secondary text-xs py-1 px-2 btn-view-hist" data-id="${data.draw_id}">
                        <i class="bi bi-eye"></i> Acta
                    </button>
                </td>
            `;

            historyTableBody.insertBefore(tr, historyTableBody.firstChild);

            tr.querySelector('.btn-view-hist').addEventListener('click', function () {
                openCertificateModal(data);
            });
        }

        btnClearHistory.addEventListener('click', function () {
            sessionHistory = [];
            historyTableBody.innerHTML = '<tr id="emptyHistoryRow"><td colspan="8" class="text-center text-slate-400 py-6">No se han realizado sorteos en esta sesión. Configure los parámetros y presione "Girar Balotera".</td></tr>';
        });

        btnClearResults.addEventListener('click', function () {
            resultsCard.style.display = 'none';
            currentDrawData = null;
        });

        // Copiar Resultados
        document.getElementById('btnCopyInline').addEventListener('click', function () {
            if (!currentDrawData) return;
            var text = currentDrawData.numbers.join(', ');
            navigator.clipboard.writeText(text).then(function () {
                Swal.fire({ icon: 'success', title: 'Copiado', text: 'Números copiados al portapapeles en una línea.', timer: 1500, showConfirmButton: false });
            });
        });

        document.getElementById('btnCopyList').addEventListener('click', function () {
            if (!currentDrawData) return;
            var text = currentDrawData.numbers.join('\n');
            navigator.clipboard.writeText(text).then(function () {
                Swal.fire({ icon: 'success', title: 'Copiado', text: 'Números copiados en lista vertical.', timer: 1500, showConfirmButton: false });
            });
        });

        document.getElementById('btnDownloadTxt').addEventListener('click', function () {
            if (!currentDrawData) return;
            var lines = [];
            lines.push('================================================================');
            lines.push('RAMA JUDICIAL DE COLOMBIA - SISTEMA SIRIS CALI');
            lines.push('ACTA DIGITAL DE SORTEO Y EXTRACCIÓN CRIPTOGRÁFICA');
            lines.push('================================================================');
            lines.push('Título / Motivo: ' + (currentDrawData.title || inputTitle.value));
            lines.push('Fecha y Hora del Servidor: ' + currentDrawData.timestamp);
            lines.push('Rango: Desde ' + currentDrawData.min + ' hasta ' + currentDrawData.max);
            lines.push('Cantidad de Balotas: ' + currentDrawData.count);
            lines.push('Garantía de Unicidad: ' + (currentDrawData.unique ? 'SI (Sin repetición)' : 'NO'));
            lines.push('Código de Verificación: ' + currentDrawData.verification_code);
            lines.push('Identificador UUID: ' + currentDrawData.draw_id);
            lines.push('Firma HMAC-SHA256: ' + currentDrawData.signature);
            lines.push('----------------------------------------------------------------');
            lines.push('NÚMEROS EN ORDEN DE EXTRACCIÓN:');
            lines.push(currentDrawData.draw_order ? currentDrawData.draw_order.join(', ') : currentDrawData.numbers.join(', '));
            lines.push('----------------------------------------------------------------');
            lines.push('NÚMEROS PRESENTADOS:');
            lines.push(currentDrawData.numbers.join(', '));
            lines.push('================================================================');

            var blob = new Blob([lines.join('\r\n')], { type: 'text/plain;charset=utf-8' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = 'Acta_Sorteo_' + currentDrawData.verification_code + '.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });

        // Modal de Certificado
        function openCertificateModal(data) {
            if (!data) return;
            document.getElementById('modalTitle').textContent = data.title || inputTitle.value || 'Sorteo Oficial';
            document.getElementById('modalDate').textContent = data.timestamp;
            document.getElementById('modalRange').textContent = data.min + ' hasta ' + data.max;
            document.getElementById('modalCount').textContent = data.count + ' balota(s)';
            document.getElementById('modalUnique').textContent = data.unique ? 'Garantizada (Cero Repetición)' : 'Permitida';
            document.getElementById('modalCode').textContent = data.verification_code;
            document.getElementById('modalNumbersChronological').textContent = (data.draw_order ? data.draw_order : data.numbers).join(', ');

            var sortedBox = document.getElementById('modalSortedBox');
            if (data.draw_order && data.numbers && data.draw_order.join(',') !== data.numbers.join(',')) {
                sortedBox.style.display = 'block';
                document.getElementById('modalNumbersSorted').textContent = data.numbers.join(', ');
            } else {
                sortedBox.style.display = 'none';
            }

            document.getElementById('modalSignature').textContent = data.signature;
            certificateModal.classList.add('show');
        }

        btnViewCertificate.addEventListener('click', function () {
            openCertificateModal(currentDrawData);
        });

        btnCloseCertModal.addEventListener('click', function () { certificateModal.classList.remove('show'); });
        btnCloseCertModalBtn.addEventListener('click', function () { certificateModal.classList.remove('show'); });

        // Modal Verificador
        btnOpenVerifierModal.addEventListener('click', function () {
            verifierModal.classList.add('show');
            verifyResultArea.style.display = 'none';
            inputVerifyCode.value = '';
            inputVerifyCode.focus();
        });

        btnCloseVerifierModal.addEventListener('click', function () {
            verifierModal.classList.remove('show');
        });

        btnSubmitVerify.addEventListener('click', function () {
            var code = inputVerifyCode.value.trim();
            if (!code) {
                Swal.fire({ icon: 'warning', title: 'Campo vacío', text: 'Ingrese un código o UUID para validar.', confirmButtonColor: '#004182' });
                return;
            }

            btnSubmitVerify.disabled = true;
            btnSubmitVerify.innerHTML = '<i class="bi bi-arrow-repeat animate-spin"></i> Consultando en servidor...';

            var tokenMeta = document.querySelector('meta[name="csrf-token"]');
            var csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

            fetch('{{ route("verificar.sorteo") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ code: code })
            })
            .then(function (res) {
                if (!res.ok) {
                    return res.json().then(function (err) { throw err; });
                }
                return res.json();
            })
            .then(function (data) {
                verifyResultArea.style.display = 'block';
                var cert = data.certificate;
                verifyResultArea.innerHTML = `
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 text-emerald-800 text-xs leading-relaxed mb-3">
                        <strong class="flex items-center gap-1.5 text-sm mb-1 text-emerald-900">
                            <i class="bi bi-shield-fill-check text-emerald-600 text-base"></i> Certificado de Autenticidad Válido
                        </strong>
                        Este sorteo fue emitido legítimamente por el servidor de SIRIS Cali y coincide con el registro criptográfico HMAC.
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs space-y-1.5 font-mono">
                        <div><strong>Código:</strong> ${cert.verification_code}</div>
                        <div><strong>Fecha:</strong> ${cert.timestamp}</div>
                        <div><strong>Rango:</strong> ${cert.min} a ${cert.max} (Cant: ${cert.count})</div>
                        <div><strong>Números:</strong> <span class="font-bold text-[#004182]">${cert.numbers.join(', ')}</span></div>
                        <div class="text-[10px] text-slate-500 break-all"><strong>Hash:</strong> ${cert.signature}</div>
                    </div>
                `;
            })
            .catch(function (err) {
                verifyResultArea.style.display = 'block';
                var msg = (err && err.message) ? err.message : 'No se pudo verificar el código.';
                verifyResultArea.innerHTML = `
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-red-700 text-xs leading-relaxed">
                        <strong class="flex items-center gap-1 text-sm mb-1 text-red-900">
                            <i class="bi bi-x-circle-fill"></i> Verificación Negativa
                        </strong>
                        ${msg}
                    </div>
                `;
            })
            .finally(function () {
                btnSubmitVerify.disabled = false;
                btnSubmitVerify.innerHTML = '<i class="bi bi-search"></i> Validar Certificado en el Servidor';
            });
        });

    })();
</script>
@endpush
@endsection
