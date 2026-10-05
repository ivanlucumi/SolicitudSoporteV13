
  <div class="modal fade bd-example-modal-lg" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"><strong> SOLICITAR PRESTAMO DE EXPEDIENTE</strong> </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <form id="form-almacenar-detenido" action="{{ route('expediente.registrar.prestamo') }}" method="POST">
    @csrf
          <div class="container-fluid">
            <div class="col-xs-12 col-xs-12">
                    <label for="fechaA">RADICACI&Oacute;N:</label><br>
                    <input class="form-control form-group mr-sm-2 shadow @error('radicado') is-invalid @enderror" placeholder="Registrar Radicacion" autocomplete="off" type="number" name="radicado" id="radicado" value="{{ old('radicado') }}" readonly>
                    <input type="hidden" name="id" id="id" value="">
@error('radicado')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
            </div>
            <div class="col-xs-12 col-xs-6">
                <label for="fechaA">CEDULA:</label><br>
                <div class="input-group">
                    <input class="form-control shadow @error('prestado_a_cedula') is-invalid @enderror" placeholder="Registrar Radicacion" autocomplete="off" type="number" name="prestado_a_cedula" id="prestado_a_cedula" value="{{ old('prestado_a_cedula') }}">
                    <span class="input-group-btn">
                        <button class="btn btn-primary shadow" type="button" id="btn-buscar-cedula" title="Buscar Funcionario"><i class="fa fa-search"></i></button>
                    </span>
                </div>
@error('prestado_a_cedula')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
             </div>
             <div class="col-xs-12 col-xs-6">
                 <label for="fechaA">NOMBRE:</label><br>
                 <input class="form-control form-group mr-sm-2 shadow @error('prestado_a_nombre') is-invalid @enderror" placeholder="Registrar Radicacion" autocomplete="off" type="text" name="prestado_a_nombre" id="prestado_a_nombre" value="{{ old('prestado_a_nombre') }}">
@error('prestado_a_nombre')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
              </div>
              <div class="col-xs-12 col-sm-12">
				    <label for="id_despacho">JUZGADOS:</label><br>
					<select class="form-control select2 @error('prestado_a_despacho') is-invalid @enderror" style="width:100%" name="prestado_a_despacho" id="prestado_a_despacho">
    <option value="">Seleccione Despacho para busqueda</option>
    @foreach($despachos as $key => $value)
        <option value="{{ $key }}" @selected(old('prestado_a_despacho', old('prestado_a_despacho')) == $key)>{{ $value }}</option>
    @endforeach
</select>
@error('prestado_a_despacho')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror<br>	
					</div>
              <div class="col-xs-12 col-sm-12">
                  <label for="fecha_esperada_devolucion">FECHA ESPERADA DE DEVOLUCIÓN (Opcional):</label><br>
                  <input class="form-control form-group mr-sm-2 shadow @error('fecha_esperada_devolucion') is-invalid @enderror" type="date" name="fecha_esperada_devolucion" id="fecha_esperada_devolucion" value="{{ old('fecha_esperada_devolucion') }}">
@error('fecha_esperada_devolucion')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
              </div>
            <div class="col-xs-12 col-sm-12">
                <hr>
                <label for="observaciones">OBSERVACIONES:</label>
                <textarea class="form-control @error('observaciones') is-invalid @enderror" id="observaciones" name="observaciones">{{ old('observaciones') }}</textarea>
@error('observaciones')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
            </div>
          </div>
        </div>
        <div class="modal-footer">
         <div class="row">
            <div class="col-xs-6">
                <button type="button" class="btn btn-secondary btn-block " data-dismiss="modal">CERRAR</button>
            </div>
            <div class="col-xs-6">
                <button class="btn btn-warning  btn-block" style="background-color: #004182; color: #fff;" type="submit">REGISTRAR PRESTAMO</button>
                </div>
         </div>
           </form>
        </div>
      </div>
    </div>
  </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let cedulaInput = document.getElementById("prestado_a_cedula");
    let nombreInput = document.getElementById("prestado_a_nombre");
    let despachoSelect = document.getElementById("prestado_a_despacho");
    let btnBuscar = document.getElementById("btn-buscar-cedula");

    if(btnBuscar) {
        btnBuscar.addEventListener("click", function() {
            let cedula = cedulaInput.value;
            if (cedula.length > 3) {
                // Fetch employee data
                let searchUrl = "{{ route('reporte.danos.buscar_empleado') }}";
                if (window.location.protocol === "https:" && searchUrl.startsWith("http:")) {
                    searchUrl = searchUrl.replace(/^http:/, "https:");
                }
                
                fetch(searchUrl + "?cedula=" + cedula, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.encontrado) {
                            nombreInput.value = data.nombre_completo;
                            // Intentar seleccionar el despacho si existe en el select
                            if (data.codigo_juzgado) {
                                // En select2 a veces hay que usar jQuery para actualizar
                                if ($('#prestado_a_despacho').find("option[value='" + data.codigo_juzgado + "']").length) {
                                    $('#prestado_a_despacho').val(data.codigo_juzgado).trigger('change');
                                }
                            }
                        } else {
                            alert("No se encontró ningún empleado con esta cédula. Puede ingresar el nombre y despacho manualmente.");
                        }
                    })
                    .catch(error => console.error('Error fetching employee:', error));
            } else {
                alert("Por favor ingrese una cédula válida.");
            }
        });
    }
});
</script>
