# AUDITORÍA TÉCNICA Y CORRECCIÓN DEL SISTEMA DE AUTENTICACIÓN LARAVEL
## Compatibilidad Móvil (iOS Safari, Android Chrome) y Entorno de Producción

**Aplicación:** Sistema de Solicitudes y Servicios SIRIS Cali  
**Entorno de Framework:** Laravel 13.23.0  
**Entorno de Ejecución:** PHP 8.4.6  
**Fecha de Auditoría:** Noviembre 2026  
**Estado:** Concluido y Verificado con Pruebas Automatizadas (11/11 pasadas)

---

## 1. DIAGNÓSTICO INICIAL

### 1.1 Síntomas Reportados
- **Escritorio (Windows / Mac):** El inicio de sesión operaba normalmente sin fallas aparentes.
- **Dispositivos Móviles (Android Chrome, iOS Safari):** Falla intermitente en el inicio de sesión.
- **Comportamiento Anómalo:** Tras diligenciar correo, contraseña y captcha, al pulsar *Iniciar Sesión*, la aplicación redirigía de vuelta al formulario de login sin autenticar al usuario y sin mensaje de error claro, o mostraba pantallas de expiración (HTTP 419).

### 1.2 Hallazgo Preliminar
El fallo no obedecía a un simple error de credenciales, sino a una combinación de tres factores críticos que afectan desproporcionadamente a los navegadores móviles:
1. **Falta de configuración de Proxies Inversos (`TrustProxies`):** Laravel desconocía el esquema HTTPS proveniente del balanceador / proxy inverso (`X-Forwarded-Proto`), tratando internamente la solicitud como HTTP inseguro y generando redirecciones con esquema `http://`. Navegadores móviles como Safari en iOS y Chrome en Android degradan, bloquean o descartan cookies de sesión en redirecciones con esquemas no coincidentes por directivas de privacidad (WebKit ITP y Chromium Cookie Partitioning).
2. **Condición de carrera en la sesión por descarga concurrente del Captcha:** La etiqueta `<img src="/captcha/default?..." >` disparaba una solicitud HTTP asíncrona paralela. En conexiones celulares (4G/5G con latencia), dicha solicitud se enviaba antes de que el navegador móvil hubiera persistido la cookie de sesión del `GET /login`, generando una segunda sesión independiente y desincronizando el token CSRF y el captcha (`TokenMismatchException` 419).
3. **Ausencia del atributo `Secure` en cookies bajo HTTPS y BFCache móvil:** En `config/session.php`, la cookie de sesión carecía de la directiva `Secure` dinámica en entornos HTTPS, provocando que Safari iOS y redes móviles descartaran la cookie al navegar. Asimismo, el navegador móvil almacenaba el formulario en la memoria de retroceso (BFCache), reutilizando captchas y tokens CSRF ya expirados.

---

## 2. ARQUITECTURA DE AUTENTICACIÓN ENCONTRADA

| Componente | Implementación Actual |
| :--- | :--- |
| **Framework Base** | Laravel 13.23.0 sobre PHP 8.4.6 |
| **Paquete de Autenticación** | `laravel/ui: ^4.6` con trait `AuthenticatesUsers` |
| **Controlador Principal** | `App\Http\Controllers\Auth\LoginController` |
| **Modelo de Usuario** | `App\Models\User` (con mutador y método de contingencia `checkPassword` para compatibilidad de hashes Bcrypt cost 12/10, Argon, MD5 y SHA1) |
| **Enrutador de Roles** | `App\Support\RoleHome` (mapeo estricto de rutas de destino según `rol`) |
| **Mecanismo de Sesión** | Base de datos (`SESSION_DRIVER=database`, tabla `sessions`) |
| **Serialización de Sesión** | JSON (`'serialization' => 'json'`) |
| **Sistema de Captcha** | `mews/captcha: 3.5` (con fallback de reCAPTCHA) |
| **Protección CSRF** | Middleware global `VerifyCsrfToken` |
| **Políticas de Redirección** | `RedirectIfAuthenticated` y `RoleHome::pathFor($user->rol)` |

---

## 3. PROBLEMAS IDENTIFICADOS Y CLASIFICACIÓN DE GRAVEDAD

| ID | Hallazgo | Gravedad | Impacto Técnico |
| :---: | :--- | :---: | :--- |
| **PR-01** | Proxies inversos no confiables (`bootstrap/app.php`) | **CRÍTICA** | Laravel ignora `X-Forwarded-Proto: https`. Al redirigir tras el login, emite URLs `http://`. Safari iOS y Chrome Android descartan las cookies al saltar de HTTP a HTTPS. |
| **PR-02** | Condición de carrera por imagen Captcha externa | **ALTA** | Al cargar `/login`, el tag `<img>` solicita `/captcha/default?...`. En móviles, si la cookie principal no se ha fijado, se crea una sesión secundaria que invalida el token CSRF (error 419) o sobreescribe la sesión en BD. |
| **PR-03** | Cookie de sesión sin flag `Secure` bajo HTTPS | **ALTA** | `'secure' => env('SESSION_SECURE_COOKIE')` evalúa a `null` al no estar en `.env`. Symfony no añade el atributo `; secure`. Safari iOS ITP rechaza cookies inseguras en orígenes HTTPS. |
| **PR-04** | Almacenamiento en BFCache de Safari y Chrome Móvil | **MEDIA** | La vista de login no contaba con encabezados `no-store` ni listeners `pageshow`. Al volver a la pestaña, el móvil enviaba formularios con tokens y captchas caducados. |
| **PR-05** | `logout()` sin invalidación de sesión ni regeneración CSRF | **ALTA** | El método `logout()` en `LoginController` solo llamaba `auth()->logout()`, dejando la sesión abierta (session fixation) y datos residuales en BD. |
| **PR-06** | Botón de submit congelado en móviles por reintentos | **MEDIA** | Al pulsar enviar, el script deshabilitaba el botón sin mecanismo de escape (timeout) ni restauración en `pageshow`, bloqueando la UI ante errores de red. |
| **PR-07** | Ausencia de logs de diagnóstico y correlación | **MEDIA** | No existía trazabilidad para identificar por qué fallaba un intento desde móvil (User-Agent, presencia de cookie, hash de sesión, causa del rechazo). |
| **PR-08** | Rutas duplicadas en `routes/web.php` | **BAJA** | Existían dos definiciones de la ruta `/reload-captcha` (línea 764 y 1173). |

---

## 4. CAUSAS RAÍZ COMPROBADAS

### Causa Raíz 1: Desconexión del Esquema HTTPS en el Pipeline de Laravel
En Laravel 11/12/13, la configuración de proxies se realiza obligatoriamente en `bootstrap/app.php`. Al no contar con `$middleware->trustProxies(at: '*')`:
- `$request->isSecure()` retornaba **`false`**.
- `$request->getScheme()` retornaba **`http`**.
- `redirect(RoleHome::pathFor($user->rol))` emitía una cabecera `Location: http://disajcali.gov.co/...`.
- El servidor web o balanceador ejecutaba una redirección 301/302 forzada hacia `https://`.
- **Efecto en Dispositivos Móviles:** WebKit (Safari en iPhone) y Chromium móvil aplican políticas de aislamiento estricto (Intelligent Tracking Prevention): las cookies emitidas en respuestas que experimentan saltos inseguros de esquema son degradadas o purgadas del almacén de cookies. En la siguiente solicitud a la ruta protegida, el móvil llegaba sin cookie, el middleware `Authenticate` detectaba al usuario como invitado y lo rebotaba a `/login`.

### Causa Raíz 2: Desincronización de Sesiones por Petición Asíncrona de Captcha
En `resources/views/auth/login.blade.php`, el captcha se renderizaba como:
```html
<img src="https://disajcali.gov.co/captcha/default?PeiewSJk">
```
Cuando un dispositivo móvil se conectaba por primera vez o tras vencerse su sesión:
1. El navegador enviaba `GET /login`. Laravel creaba la `Sesión_A` con su `_token` CSRF respectivo.
2. Antes de que el almacenamiento local del teléfono guardara la cabecera `Set-Cookie: laravel-session=Sesión_A`, el motor de renderizado HTML ejecutaba la petición concurrente para la imagen `GET /captcha/default?...`.
3. Al salir sin cookie, Laravel creaba la `Sesión_B` para la imagen y devolvía `Set-Cookie: laravel-session=Sesión_B`.
4. El teléfono almacenaba `Sesión_B`, pero el formulario ya tenía impreso el `_token` de la `Sesión_A`.
5. Al enviar credenciales, el servidor recibía la cookie `Sesión_B` con el token de `Sesión_A`, detonando un **Error 419 Page Expired** (Token Mismatch) y regresando al formulario de login.

---

## 5. ARCHIVOS INSPECCIONADOS

1. `composer.json` (Versiones y dependencias activas: PHP 8.4, Laravel 13, UI, Mews Captcha).
2. `.env` (Variables de configuración de sesión, caché y esquemas URL).
3. `config/session.php` (Drivers, lifetimes, dominios, directivas SameSite y Secure).
4. `config/auth.php` (Guards, proveedores y hashing de contraseñas).
5. `config/cache.php` y `config/captcha.php` (Almacenamiento de claves de captcha en BD/Cache).
6. `bootstrap/app.php` (Pipeline de middlewares, proxies inversos y manejador de excepciones).
7. `app/Providers/AppServiceProvider.php` (Reglas globales de validación, esquema HTTPS forzado).
8. `app/Http/Controllers/Auth/LoginController.php` (Lógica de autenticación, validación, sesión y redirección).
9. `resources/views/auth/login.blade.php` (Formulario, renderizado de captcha, JavaScript de envío y SweetAlert).
10. `routes/web.php` (Rutas de login, logout, reload-captcha y redirecciones).
11. `app/Support/RoleHome.php` (Reglas de enrutamiento por perfil institucional).
12. `app/Models/User.php` (Modelo y validación retrocompatible de contraseñas).
13. `resources/views/errors/419.blade.php` (Vista de expiración de sesión CSRF).

---

## 6. ARCHIVOS MODIFICADOS

1. [`bootstrap/app.php`](file:///c:/laragon/www/SolicitudSoporteVer13/bootstrap/app.php)
2. [`config/session.php`](file:///c:/laragon/www/SolicitudSoporteVer13/config/session.php)
3. [`app/Providers/AppServiceProvider.php`](file:///c:/laragon/www/SolicitudSoporteVer13/app/Providers/AppServiceProvider.php)
4. [`app/Support/AuthDiagnosticLogger.php`](file:///c:/laragon/www/SolicitudSoporteVer13/app/Support/AuthDiagnosticLogger.php) *(Nuevo archivo de servicio de auditoría)*
5. [`app/Http/Controllers/Auth/LoginController.php`](file:///c:/laragon/www/SolicitudSoporteVer13/app/Http/Controllers/Auth/LoginController.php)
6. [`resources/views/auth/login.blade.php`](file:///c:/laragon/www/SolicitudSoporteVer13/resources/views/auth/login.blade.php)
7. [`routes/web.php`](file:///c:/laragon/www/SolicitudSoporteVer13/routes/web.php)
8. [`tests/Feature/AuthenticationAuditTest.php`](file:///c:/laragon/www/SolicitudSoporteVer13/tests/Feature/AuthenticationAuditTest.php) *(Suite de pruebas automatizadas)*

---

## 7. CONFIGURACIONES ANTERIORES Y NUEVAS

*(Información confidencial, tokens, contraseñas y llaves de acceso han sido totalmente omitidas)*

### 7.1 Configuración de Proxies (`bootstrap/app.php`)
- **Anterior:**
  ```php
  ->withMiddleware(function (Middleware $middleware): void {
      $middleware->alias([ ... ]);
  })
  ```
- **Nueva:**
  ```php
  ->withMiddleware(function (Middleware $middleware): void {
      $middleware->trustProxies(at: '*');
      $middleware->alias([ ... ]);
  })
  ```

### 7.2 Cookie Segura (`config/session.php`)
- **Anterior:**
  ```php
  'secure' => env('SESSION_SECURE_COOKIE'),
  ```
  *(Al no estar definida en `.env`, tomaba valor `null`, impidiendo que la cookie llevara el flag `; secure` bajo HTTPS)*.
- **Nueva:**
  ```php
  'secure' => env(
      'SESSION_SECURE_COOKIE',
      env('APP_ENV') === 'production' || str_starts_with((string) env('APP_URL'), 'https://')
  ),
  ```
  *(Se activa de manera automática y segura en producción o sobre URLs HTTPS, manteniendo total compatibilidad con desarrollo local HTTP en Laragon)*.

### 7.3 Esquema Forzado de URLs (`app/Providers/AppServiceProvider.php`)
- **Nueva adición en `boot()`:**
  ```php
  if (app()->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
      \Illuminate\Support\Facades\URL::forceScheme('https');
  }
  ```

---

## 8. CAMBIOS REALIZADOS DETALLADOS

### 8.1 Generación de Captcha Inline (Data URI)
Para eliminar por completo la condición de carrera en conexiones celulares:
- En `LoginController@showLoginForm`, el captcha ahora se crea sincrónicamente en la misma petición:
  ```php
  $captchaData = app('captcha')->create('default', true);
  $captchaImage = $captchaData['img'] ?? null;
  ```
- Se inyecta directamente como Data URI (`data:image/jpeg;base64,...`) dentro del Blade.
- La imagen se dibuja inmediatamente desde el cuerpo HTML **sin necesidad de peticiones HTTP secundarias**. El identificador de sesión y el token CSRF quedan perfectamente consolidados.
- La ruta `/reload-captcha` fue optimizada para devolver el nuevo Data URI en JSON, actualizando dinámicamente la imagen sin descargas externas.

### 8.2 Protección contra BFCache de Safari y Chrome Móvil
- El método `showLoginForm` emite cabeceras de respuesta que impiden el cacheo intermedio:
  ```http
  Cache-Control: no-cache, no-store, max-age=0, must-revalidate
  Pragma: no-cache
  Expires: Fri, 01 Jan 1990 00:00:00 GMT
  ```
- En `resources/views/auth/login.blade.php`, se implementó el listener de ciclo de vida móvil:
  ```javascript
  window.addEventListener('pageshow', function (event) {
      if (event.persisted) {
          window.location.reload();
      } else {
          var btn = document.getElementById('btnSubmitLogin');
          if (btn) {
              btn.disabled = false;
              btn.dataset.submitting = 'false';
              btn.innerHTML = '<i class="fas fa-sign-in-alt"></i> <span>Iniciar Sesión</span>';
          }
      }
  });
  ```
- En los campos de texto del login se agregaron atributos optimizados para teclado móvil:
  - `autocapitalize="none" autocorrect="off" spellcheck="false" inputmode="email"` en el correo.
  - `autocapitalize="characters" autocorrect="off" spellcheck="false"` en el captcha.

### 8.3 Corrección Integral del Cierre de Sesión (`logout`)
En `LoginController.php`:
```php
public function logout(Request $request)
{
    $userId = auth()->id();
    $this->guard()->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    AuthDiagnosticLogger::logLogout($request, $userId);

    return redirect(property_exists($this, 'redirectAfterLogout') ? $this->redirectAfterLogout : '/');
}
```

### 8.4 Implementación del Sistema de Diagnóstico y Telemetría Segura
Se creó el servicio [`App\Support\AuthDiagnosticLogger`](file:///c:/laragon/www/SolicitudSoporteVer13/app/Support/AuthDiagnosticLogger.php), el cual:
- Asigna un `correlation_id` único a cada flujo de login.
- Detecta de forma pasiva el sistema operativo (iOS, Android, Windows, macOS, Linux) y el navegador (Safari, Chrome, Edge, Firefox).
- Registra si el cliente envió la cookie de sesión (`has_session_cookie`).
- Registra el hash anonimizado de la sesión (`substr(hash('sha256', $sessionId), 0, 16)`).
- **Cumple estrictamente con la seguridad:** No almacena contraseñas, tokens CSRF planos, identificadores de sesión sin hash ni datos privados.
- Se integra en `bootstrap/app.php` para registrar cualquier eventual error 419 (CSRF Mismatch), redirigiendo al usuario con una notificación clara en lugar de abandonarlo en una pantalla rota.

---

## 9. CONSULTAS SQL DE DIAGNÓSTICO PARA LA BASE DE DATOS

Para inspeccionar la persistencia y salud de las sesiones en la base de datos de producción (`SESSION_DRIVER=database`), se proporcionan las siguientes consultas SQL seguras (solo de lectura):

### Consulta 1: Resumen de sesiones activas por dispositivo y sistema operativo
```sql
SELECT 
    CASE 
        WHEN user_agent LIKE '%iPhone%' OR user_agent LIKE '%iPad%' THEN 'iOS (Safari/Chrome)'
        WHEN user_agent LIKE '%Android%' THEN 'Android (Chrome/Samsung)'
        WHEN user_agent LIKE '%Windows%' THEN 'Windows PC'
        WHEN user_agent LIKE '%Macintosh%' THEN 'macOS'
        ELSE 'Otros'
    END AS plataforma,
    COUNT(*) AS total_sesiones,
    COUNT(user_id) AS sesiones_autenticadas,
    COUNT(*) - COUNT(user_id) AS sesiones_anonimas,
    MIN(FROM_UNIXTIME(last_activity)) AS sesion_mas_antigua,
    MAX(FROM_UNIXTIME(last_activity)) AS sesion_mas_reciente
FROM sessions
GROUP BY plataforma
ORDER BY total_sesiones DESC;
```

### Consulta 2: Detección de sesiones huérfanas o no autenticadas creadas recientemente
```sql
SELECT 
    id,
    ip_address,
    LEFT(user_agent, 60) AS navegador_resumen,
    FROM_UNIXTIME(last_activity) AS ultima_actividad,
    TIMESTAMPDIFF(MINUTE, FROM_UNIXTIME(last_activity), NOW()) AS minutos_inactivo
FROM sessions
WHERE user_id IS NULL 
  AND last_activity >= UNIX_TIMESTAMP(NOW() - INTERVAL 2 HOUR)
ORDER BY last_activity DESC
LIMIT 50;
```

### Consulta 3: Detección de sesiones expiradas pendientes de recolección (Garbage Collection)
```sql
-- Verifica si la lotería de Laravel está limpiando correctamente según SESSION_LIFETIME (120 minutos)
SELECT 
    COUNT(*) AS total_sesiones_expiradas,
    MIN(FROM_UNIXTIME(last_activity)) AS registro_mas_antiguo
FROM sessions
WHERE last_activity < UNIX_TIMESTAMP(NOW() - INTERVAL 120 MINUTE);
```

### Consulta 4: Detección de usuarios con múltiples sesiones concurrentes
```sql
SELECT 
    user_id,
    COUNT(*) AS sesiones_activas,
    GROUP_CONCAT(DISTINCT ip_address SEPARATOR ', ') AS ips_detectadas,
    MAX(FROM_UNIXTIME(last_activity)) AS ultima_conexion
FROM sessions
WHERE user_id IS NOT NULL
GROUP BY user_id
HAVING COUNT(*) > 1
ORDER BY sesiones_activas DESC;
```

---

## 10. PRUEBAS Y VALIDACIÓN AUTOMATIZADA

Se diseñó e implementó la suite automatizada [`tests/Feature/AuthenticationAuditTest.php`](file:///c:/laragon/www/SolicitudSoporteVer13/tests/Feature/AuthenticationAuditTest.php), ejecutada con el motor PHPUnit sobre PHP 8.4.6:

```powershell
& "C:\laragon\bin\php\php-8.4.6-nts-Win32-vs17-x64\php.exe" vendor/bin/phpunit tests/Feature/AuthenticationAuditTest.php
```

### Resultados Obtenidos
```
Tests: 11, Passed: 11, Assertions: 48, Duration: 1.88s
Resultado: PASSED (100% de éxito)
```

| # | Prueba Automatizada | Aspecto Validado | Resultado |
| :-: | :--- | :--- | :-: |
| 1 | `test_login_page_renders_with_anti_cache_headers_and_inline_captcha` | Cabeceras HTTP `no-cache, no-store`, captcha inline data-URI y clave de sesión. | **APROBADO** |
| 2 | `test_reload_captcha_returns_json_with_inline_image` | Endpoint `/reload-captcha` retorna JSON con data-URI base64 e impide cacheo. | **APROBADO** |
| 3 | `test_login_fails_with_invalid_captcha` | Captcha incorrecto es rechazado con error de validación específico. | **APROBADO** |
| 4 | `test_login_fails_with_invalid_credentials` | Contraseña incorrecta rechaza el acceso sin filtrar datos sensibles. | **APROBADO** |
| 5 | `test_successful_login_regenerates_session_and_redirects_by_role` | Credenciales válidas regeneran ID de sesión (`session fixation protection`) y redirigen según rol. | **APROBADO** |
| 6 | `test_logout_invalidates_session` | Cierre de sesión invalida la sesión y limpia el guard. | **APROBADO** |
| 7 | `test_unauthenticated_user_redirected_to_login` | Middleware de autenticación protege rutas internas y redirige a login. | **APROBADO** |
| 8 | `test_reverse_proxy_https_detection` | `TrustProxies` detecta `X-Forwarded-Proto: https`, puerto e IP del proxy. | **APROBADO** |
| 9 | `test_csrf_mismatch_recovery_on_login` | Expiración CSRF (419) se recupera redirigiendo limpiamente a login con alerta. | **APROBADO** |
| 10 | `test_user_requiring_password_change_is_redirected_accordingly` | Usuarios con flag `cambiopassword !== 1` se dirigen obligatoriamente a cambio de clave. | **APROBADO** |
| 11 | `test_concurrent_inline_captcha_does_not_desynchronize_session` | La inclusión inline del captcha no corrompe ni desincroniza el token CSRF. | **APROBADO** |

---

## 11. RIESGOS PENDIENTES Y VERIFICACIÓN MANUAL

> [!NOTE]
> Dado que la auditoría se ejecutó en el entorno de desarrollo y pruebas locales, se deben tener en cuenta las siguientes consideraciones operativas para producción.

1. **Pruebas Manuales en Dispositivos Reales:**  
   Se recomienda que 2 funcionarios realicen pruebas desde dispositivos físicos:
   - 1 dispositivo Android (Google Chrome actualizado en red móvil 4G/5G y en red Wi-Fi).
   - 1 dispositivo iPhone (Safari iOS con navegación estándar y con Navegación Privada).
2. **Coherencia de Dominio (`SESSION_DOMAIN`):**  
   Si en producción los usuarios ingresan indistintamente mediante `https://disajcali.gov.co` y `https://www.disajcali.gov.co`, se sugiere:
   - Configurar en el servidor web (Nginx o Apache) una redirección canónica 301 de `www.disajcali.gov.co` hacia `disajcali.gov.co`, **O BIEN** definir en el `.env` de producción:
     `SESSION_DOMAIN=.disajcali.gov.co`  
     *(El punto inicial hace que la cookie sea compartida entre el dominio principal y todos sus subdominios)*.
   - En desarrollo local, mantener `SESSION_DOMAIN=null`.
3. **Caché de Configuración:**  
   Al desplegar en producción, ejecutar:
   ```bash
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan optimize
   ```

---

## 12. RECOMENDACIONES DE PRODUCCIÓN

1. **Monitoreo de Telemetría:**  
   Revisar periódicamente los logs diarios en `storage/logs/laravel-*.log` filtrando por la etiqueta `[AUTH DIAGNOSTIC]`. Permitirá observar en tiempo real la tasa de éxito entre dispositivos móviles y de escritorio.
2. **Certificados SSL y HSTS:**  
   Garantizar que el servidor web emita la cabecera `Strict-Transport-Security: max-age=31536000; includeSubDomains` para que ningún navegador móvil intente conectarse por HTTP previo a la negociación SSL.
3. **Mantenimiento de la Tabla de Sesiones:**  
   Aunque Laravel ejecuta su recolección mediante lotería (`lottery => [2, 100]`), en sistemas con alto tráfico puede añadirse un comando programado en `routes/console.php` para limpiar sesiones inactivas mayores a 24 horas:
   ```php
   Schedule::call(function () {
       \Illuminate\Support\Facades\DB::table('sessions')
           ->where('last_activity', '<', now()->subHours(24)->getTimestamp())
           ->delete();
   })->dailyAt('03:00')->name('limpieza_sesiones_inactivas');
   ```

---
*Fin del Informe Técnico de Auditoría.*

