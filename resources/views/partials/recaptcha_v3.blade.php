@php
    $siteKey = trim((string) config('services.recaptcha_v3.site_key', ''));
    $enabled = \App\Services\RecaptchaV3Service::isEnabled();
    $action = preg_replace('/[^A-Za-z0-9_\/]/', '_', (string) ($action ?? 'submit')) ?: 'submit';
    $formId = $formId ?? null;
    $errorBagActive = $errorBagActive ?? true;
@endphp

<div class="recaptcha-v3-wrapper" style="margin: 14px 0;">
    <input type="hidden"
           name="g-recaptcha-response"
           class="g-recaptcha-response-v3"
           data-action="{{ $action }}"
           @if($formId) data-form-id="{{ $formId }}" @endif
           value="{{ $enabled ? '' : 'local-bypass' }}">

    @if($enabled)
        <div style="background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); border: 1px solid #dbeafe; border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
            <div style="display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: #1e293b;">
                <span style="width: 26px; height: 26px; border-radius: 7px; background: #e0f2fe; color: #004182; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="fas fa-shield-alt fa-solid fa-shield-halved" style="font-size: 13px;"></i>
                </span>
                <span>Protegido por <strong style="color: #004182;">Google reCAPTCHA v3</strong></span>
            </div>

            @if(!empty($siteKey))
                <span style="font-size: 10.5px; color: #64748b;">
                    Verificación automática ·
                    <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer" style="color: #475569; text-decoration: underline;">Privacidad</a> y
                    <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer" style="color: #475569; text-decoration: underline;">Condiciones</a>
                </span>
            @else
                <span style="font-size: 11px; color: #b45309; font-weight: 600;">
                    Llave v3 pendiente en configuración
                </span>
            @endif
        </div>
    @else
        <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 11.5px; color: #64748b;">
            <i class="fas fa-laptop-code fa-solid fa-code" style="color: #64748b; font-size: 13px;"></i>
            <span>Entorno local · <strong>reCAPTCHA v3 inactivo</strong> (activo solo en producción)</span>
        </div>
    @endif

    @if(isset($errors) && $errorBagActive && ($errors->has('g-recaptcha-response') || $errors->has('captcha')))
        <div class="text-danger text-center" style="font-size: 12px; font-weight: 600; margin-top: 6px;">
            <i class="fas fa-exclamation-circle fa-solid fa-circle-exclamation"></i>
            {{ $errors->first('g-recaptcha-response') ?: $errors->first('captcha') }}
        </div>
    @endif
</div>

@once
    @if($enabled && !empty($siteKey))
        <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode($siteKey) }}" async defer></script>
        <script>
            (function () {
                var RECAPTCHA_SITE_KEY = @json($siteKey);

                function getActionForInput(input) {
                    return input.getAttribute('data-action') || 'submit';
                }

                function populateToken(input) {
                    return new Promise(function (resolve) {
                        if (typeof grecaptcha === 'undefined') {
                            resolve('');
                            return;
                        }
                        grecaptcha.ready(function () {
                            grecaptcha.execute(RECAPTCHA_SITE_KEY, { action: getActionForInput(input) })
                                .then(function (token) {
                                    input.value = token || '';
                                    input.setAttribute('data-ts', String(Date.now()));
                                    resolve(token || '');
                                })
                                .catch(function () {
                                    resolve('');
                                });
                        });
                    });
                }

                window.refreshRecaptchaV3 = function (container) {
                    var root = container || document;
                    var inputs = root.querySelectorAll('.g-recaptcha-response-v3');
                    var promises = [];
                    inputs.forEach(function (inp) {
                        promises.push(populateToken(inp));
                    });
                    return Promise.all(promises);
                };

                function bindForm(input) {
                    var formId = input.getAttribute('data-form-id');
                    var form = formId ? document.getElementById(formId) : input.closest('form');
                    if (!form || form.dataset.recaptchaV3Bound === '1') {
                        return;
                    }
                    form.dataset.recaptchaV3Bound = '1';

                    form.addEventListener('submit', function (e) {
                        if (e.defaultPrevented || form.dataset.recaptchaV3Ajax === '1') {
                            return;
                        }
                        if (form.dataset.recaptchaV3Submitting === '1') {
                            return;
                        }

                        var ts = parseInt(input.getAttribute('data-ts') || '0', 10);
                        if (input.value && (Date.now() - ts) < 90000) {
                            return;
                        }

                        if (typeof grecaptcha === 'undefined') {
                            return;
                        }

                        e.preventDefault();
                        populateToken(input).then(function () {
                            form.dataset.recaptchaV3Submitting = '1';
                            HTMLFormElement.prototype.submit.call(form);
                        });
                    });
                }

                function initRecaptchaV3() {
                    var inputs = document.querySelectorAll('.g-recaptcha-response-v3');
                    inputs.forEach(function (input) {
                        bindForm(input);
                    });

                    var attempts = 0;
                    var timer = setInterval(function () {
                        attempts++;
                        if (typeof grecaptcha !== 'undefined') {
                            clearInterval(timer);
                            window.refreshRecaptchaV3(document);
                            setInterval(function () {
                                window.refreshRecaptchaV3(document);
                            }, 90000);
                        } else if (attempts > 60) {
                            clearInterval(timer);
                        }
                    }, 150);
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initRecaptchaV3);
                } else {
                    initRecaptchaV3();
                }
            })();
        </script>
    @endif
@endonce
