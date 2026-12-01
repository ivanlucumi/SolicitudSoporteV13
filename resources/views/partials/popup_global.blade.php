@php
    $popupInicialGlobal = \App\Models\NotificacionPopup::obtenerActivo();
    $cookieName = $popupInicialGlobal ? ('popup_visto_' . $popupInicialGlobal->id . '_v' . ($popupInicialGlobal->version_envio ?: 1)) : null;
    $yaVistoEnCookie = $cookieName && (request()->cookie($cookieName) === 'true');
    $popupInicialArray = ($popupInicialGlobal && !$yaVistoEnCookie) ? [
        'id'                        => $popupInicialGlobal->id,
        'titulo'                    => $popupInicialGlobal->titulo,
        'contenido'                 => $popupInicialGlobal->contenido,
        'imagen_url'                => $popupInicialGlobal->url_imagen,
        'documento_url'             => $popupInicialGlobal->url_documento,
        'documento_nombre_original' => $popupInicialGlobal->documento_nombre_original ?? 'Documento Institucional',
        'url_enlace'                => $popupInicialGlobal->url_enlace,
        'url_texto_boton'           => $popupInicialGlobal->url_texto_boton ?: 'Más Información',
        'version_envio'             => (int) ($popupInicialGlobal->version_envio ?: 1),
    ] : null;
@endphp

{{-- =========================================================================
     MODAL POP-UP INSTITUCIONAL GLOBAL (TODAS LAS RUTAS & TIEMPO REAL)
     Arquitectura Laravel Enterprise: Ultra Rápido (0ms Pre-render),
     Inviolable (Solo desaparece al hacer clic en Visto),
     Z-Index Máximo (Encima de TODO: preloader, navbars, modales).
     ========================================================================= --}}
<style>
  /* Encima de cualquier elemento HTML, navbar, preloader (999999) o backdrop */
  #modalNotificacionGlobal {
    z-index: 2147483647 !important;
    position: fixed !important;
  }
  #modalNotificacionGlobal.fade.in,
  #modalNotificacionGlobal.show {
    z-index: 2147483647 !important;
  }
  .modal-backdrop.global-popup-backdrop,
  body.has-global-popup .modal-backdrop {
    z-index: 2147483640 !important;
  }
</style>

<div class="modal fade" 
     id="modalNotificacionGlobal" 
     data-backdrop="static" 
     data-keyboard="false" 
     tabindex="-1" 
     role="dialog" 
     aria-labelledby="modalPopupGlobalTitle" 
     aria-modal="true"
     aria-hidden="true" 
     data-popup-id="{{ $popupInicialGlobal ? $popupInicialGlobal->id : '' }}"
     data-popup-version="{{ $popupInicialGlobal ? ($popupInicialGlobal->version_envio ?: 1) : 1 }}"
     style="z-index: 2147483647 !important;">
  <div class="modal-dialog modal-lg" role="document" style="max-width: 720px; margin: 30px auto; z-index: 2147483647 !important;">
    <div class="modal-content" style="border-radius: 12px; overflow: hidden; border: none; box-shadow: 0 25px 50px rgba(0,0,0,0.35); background: #ffffff;">
      
      {{-- Encabezado Institucional Sólido (Sin botón X, solo se cierra al marcar visto) --}}
      <div class="modal-header" style="background-color: #004182; color: #ffffff; padding: 16px 22px; border-bottom: 2px solid #002d5b; display: flex; align-items: center; justify-content: space-between;">
        <h4 class="modal-title" id="modalPopupGlobalTitle" style="margin: 0; font-size: 17px; font-weight: 700; color: #ffffff; display: flex; align-items: center; gap: 10px;">
          <i class="fa fa-bullhorn" style="color: #fbbf24; font-size: 19px;"></i>
          <span id="popupGlobalTituloTexto">{{ $popupInicialGlobal ? $popupInicialGlobal->titulo : 'Aviso Institucional' }}</span>
        </h4>
        <span class="badge" style="background-color: rgba(255,255,255,0.2); color: #ffffff; font-size: 11px; padding: 5px 10px; border-radius: 4px; letter-spacing: 0.5px; font-weight: 600;">
          COMUNICADO OFICIAL
        </span>
      </div>

      {{-- Cuerpo del Pop-up: Pre-cargado desde el servidor para carga en 0 ms --}}
      <div class="modal-body" style="padding: 24px; max-height: 75vh; overflow-y: auto; background-color: #ffffff;">
        
        {{-- Imagen del comunicado --}}
        <div id="popupGlobalImagenWrapper" style="text-align: center; margin-bottom: 18px; {{ ($popupInicialGlobal && $popupInicialGlobal->imagen && $popupInicialGlobal->url_imagen) ? 'display: block;' : 'display: none;' }}">
          <img id="popupGlobalImagenSrc" 
               src="{{ ($popupInicialGlobal && $popupInicialGlobal->url_imagen) ? $popupInicialGlobal->url_imagen : '' }}" 
               alt="Imagen del comunicado" 
               fetchpriority="high"
               style="max-width: 100%; max-height: 380px; width: auto; height: auto; object-fit: contain; border-radius: 8px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.06);">
        </div>

        {{-- Texto descriptivo / Información del comunicado --}}
        <div id="popupGlobalContenidoWrapper" style="color: #334155; font-size: 14.5px; line-height: 1.7; margin-bottom: 18px; word-break: break-word;">
          {!! ($popupInicialGlobal && $popupInicialGlobal->contenido) ? nl2br(e($popupInicialGlobal->contenido)) : '' !!}
        </div>

        {{-- Documento adjunto (PDF, Word, Excel) --}}
        <div id="popupGlobalDocumentoWrapper" style="background-color: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #dc2626; border-radius: 6px; padding: 12px 16px; margin-bottom: 16px; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; {{ ($popupInicialGlobal && $popupInicialGlobal->documento && $popupInicialGlobal->url_documento) ? 'display: flex;' : 'display: none;' }}">
          <div style="display: flex; align-items: center; gap: 12px; min-width: 200px;">
            <i class="fa fa-file-pdf-o" style="color: #dc2626; font-size: 26px;"></i>
            <div>
              <strong id="popupGlobalDocumentoNombre" style="color: #1e293b; font-size: 13px; display: block;">
                {{ $popupInicialGlobal ? ($popupInicialGlobal->documento_nombre_original ?? 'Documento Institucional') : 'Documento Institucional' }}
              </strong>
              <span style="color: #64748b; font-size: 11px;">Haga clic en el botón para descargar o visualizar</span>
            </div>
          </div>
          <a id="popupGlobalDocumentoHref" 
             href="{{ ($popupInicialGlobal && $popupInicialGlobal->url_documento) ? $popupInicialGlobal->url_documento : '#' }}" 
             target="_blank" 
             rel="noopener noreferrer" 
             class="btn btn-sm" 
             style="background-color: #dc2626; color: #ffffff; font-weight: 600; border-radius: 6px; padding: 6px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
            <i class="fa fa-download"></i> Descargar Documento
          </a>
        </div>

        {{-- Botón de Enlace Web / URL externa --}}
        <div id="popupGlobalUrlWrapper" style="text-align: center; margin-top: 15px; margin-bottom: 5px; {{ ($popupInicialGlobal && $popupInicialGlobal->url_enlace) ? 'display: block;' : 'display: none;' }}">
          <a id="popupGlobalUrlHref" 
             href="{{ ($popupInicialGlobal && $popupInicialGlobal->url_enlace) ? $popupInicialGlobal->url_enlace : '#' }}" 
             target="_blank" 
             rel="noopener noreferrer" 
             class="btn" 
             style="background-color: #004182; color: #ffffff; font-weight: 700; border-radius: 6px; padding: 10px 22px; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(0,65,130,0.25);">
            <span id="popupGlobalUrlTexto">{{ ($popupInicialGlobal && $popupInicialGlobal->url_texto_boton) ? $popupInicialGlobal->url_texto_boton : 'Más Información' }}</span>
            <i class="fa fa-external-link"></i>
          </a>
        </div>

      </div>

      {{-- Pie del Pop-up: Botón ÚNICO Y EXCLUSIVO para cerrar --}}
      <div class="modal-footer" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 14px 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
        <div style="color: #64748b; font-size: 12.5px; display: flex; align-items: center; gap: 8px;">
          <i class="fa fa-check-square-o text-success" style="font-size: 16px;"></i>
          <span>Debe hacer clic en "Marcar como Visto y Cerrar" para continuar</span>
        </div>
        <div>
          <button type="button" 
                  id="btnMarcarVistoCerrarGlobal" 
                  onclick="marcarVistoYCerrarModalGlobal()" 
                  class="btn btn-primary" 
                  style="background-color: #004182; border-color: #004182; font-weight: 700; border-radius: 6px; padding: 11px 26px; color: #ffffff; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 6px -1px rgba(0,65,130,0.25); cursor: pointer; font-size: 14px;">
            <i class="fa fa-check-circle" style="color: #4ade80; font-size: 17px;"></i>
            <span>Marcar como Visto y Cerrar</span>
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
(function() {
  let currentPopupId = null;
  let currentPopupVersion = 1;
  let isModalOpen = false;
  let cierreAutorizadoPorUsuario = false;

  function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML.replace(/\r?\n/g, '<br>');
  }

  function getStorageKey(id, version) {
    return 'popup_visto_' + id + '_v' + (version || 1);
  }

  function estaVisto(id, version) {
    if (!id) return false;
    const key = getStorageKey(id, version);
    try {
      if (localStorage.getItem(key) === 'true') return true;
      if (sessionStorage.getItem(key) === 'true') return true;
    } catch(e) {}

    // Comprobar cookies
    const cookiePrefix = key + '=';
    const parts = document.cookie.split(';');
    for (let i = 0; i < parts.length; i++) {
      let c = parts[i].trim();
      if (c.indexOf(cookiePrefix) === 0 && c.substring(cookiePrefix.length) === 'true') {
        return true;
      }
    }
    return false;
  }

  function renderizarDatosEnModal(popup) {
    currentPopupId = popup.id;
    currentPopupVersion = popup.version_envio || 1;

    const modalEl = document.getElementById('modalNotificacionGlobal');
    if (modalEl) {
      modalEl.setAttribute('data-popup-id', popup.id);
      modalEl.setAttribute('data-popup-version', popup.version_envio || 1);
    }

    // 1. Título
    const elTitulo = document.getElementById('popupGlobalTituloTexto');
    if (elTitulo) elTitulo.textContent = popup.titulo || 'Aviso Institucional';

    // 2. Imagen
    const imgWrapper = document.getElementById('popupGlobalImagenWrapper');
    const imgSrc = document.getElementById('popupGlobalImagenSrc');
    if (popup.imagen_url) {
      if (imgSrc) imgSrc.src = popup.imagen_url;
      if (imgWrapper) imgWrapper.style.display = 'block';
    } else {
      if (imgWrapper) imgWrapper.style.display = 'none';
      if (imgSrc) imgSrc.src = '';
    }

    // 3. Contenido
    const contWrapper = document.getElementById('popupGlobalContenidoWrapper');
    if (contWrapper) contWrapper.innerHTML = escapeHtml(popup.contenido || '');

    // 4. Documento
    const docWrapper = document.getElementById('popupGlobalDocumentoWrapper');
    const docNombre = document.getElementById('popupGlobalDocumentoNombre');
    const docHref = document.getElementById('popupGlobalDocumentoHref');
    if (popup.documento_url) {
      if (docNombre) docNombre.textContent = popup.documento_nombre_original || 'Documento Institucional';
      if (docHref) docHref.href = popup.documento_url;
      if (docWrapper) docWrapper.style.display = 'flex';
    } else {
      if (docWrapper) docWrapper.style.display = 'none';
      if (docHref) docHref.href = '#';
    }

    // 5. Enlace Web
    const urlWrapper = document.getElementById('popupGlobalUrlWrapper');
    const urlHref = document.getElementById('popupGlobalUrlHref');
    const urlTexto = document.getElementById('popupGlobalUrlTexto');
    if (popup.url_enlace) {
      if (urlHref) urlHref.href = popup.url_enlace;
      if (urlTexto) urlTexto.textContent = popup.url_texto_boton || 'Más Información';
      if (urlWrapper) urlWrapper.style.display = 'block';
    } else {
      if (urlWrapper) urlWrapper.style.display = 'none';
      if (urlHref) urlHref.href = '#';
    }
  }

  function abrirModal() {
    if (isModalOpen) return;
    const m = document.getElementById('modalNotificacionGlobal');
    if (!m) return;

    const pId = currentPopupId || m.getAttribute('data-popup-id');
    const pVer = currentPopupVersion || m.getAttribute('data-popup-version') || 1;
    if (pId && estaVisto(pId, pVer)) {
      return;
    }

    // 1. Ocultar inmediatamente preloader para que el pop-up quede encima de todo
    const preloader = document.getElementById('page-preloader');
    if (preloader) {
      preloader.style.display = 'none';
      preloader.setAttribute('aria-busy', 'false');
    }

    // 2. Mover modal como hijo directo de <body> para escapar de cualquier stacking context
    if (m.parentNode !== document.body) {
      document.body.appendChild(m);
    }

    isModalOpen = true;
    cierreAutorizadoPorUsuario = false;
    document.body.classList.add('has-global-popup');

    m.style.setProperty('z-index', '2147483647', 'important');
    m.style.setProperty('position', 'fixed', 'important');

    if (window.jQuery && typeof $('#modalNotificacionGlobal').modal === 'function') {
      $('#modalNotificacionGlobal').modal({
        backdrop: 'static',
        keyboard: false,
        show: true
      });
      setTimeout(function() {
        const b = document.querySelectorAll('.modal-backdrop');
        b.forEach(el => {
          el.style.setProperty('z-index', '2147483640', 'important');
        });
        m.style.setProperty('z-index', '2147483647', 'important');
      }, 20);
    } else {
      m.style.display = 'block';
      m.classList.add('in');
      m.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');

      let b = document.querySelector('.modal-backdrop');
      if (!b) {
        b = document.createElement('div');
        b.className = 'modal-backdrop fade in global-popup-backdrop';
        b.style.setProperty('z-index', '2147483640', 'important');
        document.body.appendChild(b);
      }
    }
  }

  /**
   * ÚNICA FUNCIÓN QUE PUEDE CERRAR EL MODAL:
   * Solo cuando el usuario hace clic físico en "Marcar como Visto y Cerrar".
   * Persiste en localStorage, sessionStorage y Cookie por 1 año.
   */
  window.marcarVistoYCerrarModalGlobal = function() {
    cierreAutorizadoPorUsuario = true;
    const m = document.getElementById('modalNotificacionGlobal');
    const pId = currentPopupId || (m ? m.getAttribute('data-popup-id') : null);
    const pVer = currentPopupVersion || (m ? m.getAttribute('data-popup-version') : 1);

    if (pId) {
      const key = getStorageKey(pId, pVer);
      try {
        localStorage.setItem(key, 'true');
        sessionStorage.setItem(key, 'true');
        localStorage.setItem('popup_ultimo_visto_ts', Date.now().toString());
      } catch(e) {}

      try {
        const d = new Date();
        d.setTime(d.getTime() + (365 * 24 * 60 * 60 * 1000));
        document.cookie = key + "=true; expires=" + d.toUTCString() + "; path=/; SameSite=Lax";
      } catch(e) {}
    }

    isModalOpen = false;

    if (window.jQuery && typeof $('#modalNotificacionGlobal').modal === 'function') {
      try {
        $('#modalNotificacionGlobal').modal('hide');
      } catch(e) {}
    }

    // Limpieza directa y exhaustiva de respaldo
    setTimeout(function() {
      if (m) {
        m.classList.remove('in');
        m.classList.remove('show');
        m.style.display = 'none';
        m.setAttribute('aria-hidden', 'true');
      }
      const b = document.querySelectorAll('.modal-backdrop');
      b.forEach(el => el.remove());
      document.body.classList.remove('modal-open');
      document.body.classList.remove('has-global-popup');
      document.body.style.removeProperty('overflow');
      document.body.style.removeProperty('padding-right');
    }, 120);
  };

  /**
   * PROTECCIÓN ABSOLUTA:
   * Bloquea cualquier cierre accidental (clic en fondo, escape, o llamadas externas a .modal('hide'))
   * hasta que el usuario haya pulsado explícitamente en el botón de visto.
   */
  if (window.jQuery) {
    $(document).on('hide.bs.modal', '#modalNotificacionGlobal', function(e) {
      if (!cierreAutorizadoPorUsuario) {
        e.preventDefault();
        e.stopPropagation();
        return false;
      }
    });
  }

  function verificarPopupEnServidor() {
    // Si el usuario lleva inactivo más de 2 minutos, suspender el sondeo para ahorrar recursos
    var lastAct = parseInt(localStorage.getItem('siris_last_user_activity') || '0', 10);
    if (lastAct && (Date.now() - lastAct > 120000)) {
      return;
    }

    fetch('{{ route('popup.activo.json') }}', {
      credentials: 'omit',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data && data.activo && data.popup) {
        const popup = data.popup;
        if (estaVisto(popup.id, popup.version_envio)) {
          return; // Ya visto, no volver a mostrar
        }

        renderizarDatosEnModal(popup);
        abrirModal();
      }
    })
    .catch(err => {});
  }

  // =========================================================================
  // CARGA INSTANTÁNEA (0ms) CON PRE-RENDERIZADO DE SERVIDOR
  // =========================================================================
  const popupInicial = {!! json_encode($popupInicialArray) !!};

  if (popupInicial) {
    currentPopupId = popupInicial.id;
    currentPopupVersion = popupInicial.version_envio || 1;
    
    if (!estaVisto(popupInicial.id, popupInicial.version_envio)) {
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
          setTimeout(abrirModal, 50);
        });
      } else {
        setTimeout(abrirModal, 50);
      }
    }
  }

  // Monitoreo en segundo plano cada 25 segundos para nuevos envíos o reenvíos
  setInterval(verificarPopupEnServidor, 25000);

  // Verificación reactiva inmediata al volver o enfocar la pestaña
  document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'visible') {
      verificarPopupEnServidor();
    }
  });

  window.addEventListener('focus', function() {
    verificarPopupEnServidor();
  });
})();
</script>
