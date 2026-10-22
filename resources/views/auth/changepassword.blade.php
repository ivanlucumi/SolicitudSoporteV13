@extends('layouts.app')
<!--ponerle titulo a la paginga-->
@section('title', 'Cambio password')
<!--ponerle titulo a la cabecera-->


@section('content') 

<div class="container-fluid" >
		<div class="row">
			<center>
				<p>
					<h1>Buenos días  <strong> {!!"  ". auth()->user()->name."   ". auth()->user()->lastname!!}</strong></h1>
					<br>
					<p >
						<a class="btn btn-danger " href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cancelar
						</a>
							<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
							@csrf
							</form> 
						</p>
				</p>
			</center>
			<br>
			<br>
			<div class="col-xs-12 col-sm-4" >
					<center>
						<img src="/img/csjCambioPass.png" >
							<br>					
							<center>
							<p>
								<h3>
									Por favor realiza el cambio de contraseña. Está restringido el acceso hasta que se haga la actualización.
								</h3>
							</p>
							</center>
					</center>	
					
				</div>

			<div class="col-xs-12 col-sm-8">
								
			  <div class="col-xs-12 col-md-3"></div>

				<div class=" col-xs-12 col-md-6" >
					<div class="panel panel-default elevation-3 shadow" >
					<div class="panel-heading" style="text-align: center; background-color: #004182; color: #fff;">	<strong><i class="fa fa-key fa-4x  " aria-hidden="true"></i> </strong></div>
					<hr>
					<div class="panel-body">
						@if (session('error'))
							<div class="alert alert-danger">
							{{ session('error') }}
							</div>
							@endif
							@if (session('success'))
							<div class="alert alert-success">
							{{ session('success') }}
							</div>
						@endif
						<form id="passworform" action="{{ route('changePassword') }}" method="POST">
    @csrf
							<div class="form-group{{ $errors->has('current-password') ? ' has-error' : '' }}">
								<label for="current-password" class="col-md-12 control-label">Contraseña Actual</label>
								<div class="col-md-12">
									<div class="input-group">
										<input id="current-password" type="password" class="form-control" name="current-password" required autocomplete="off" placeholder="Ingresa tu contraseña actual o temporal (123456)">
										<span class="input-group-btn">
											<button class="btn btn-default" type="button" onclick="togglePassVisibility('current-password', this)">
												<i class="fa fa-eye"></i>
											</button>
										</span>
									</div>
									@if ($errors->has('current-password'))
										<span class="help-block" style="color: red">
											<strong>{{ $errors->first('current-password') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<div class="form-group{{ $errors->has('new-password') ? ' has-error' : '' }}">
								<label for="new-password" class="col-md-12 control-label">Nueva Contraseña</label>
								<div class="col-md-12">
									<div class="input-group">
										<input id="new-password" type="password" class="form-control" name="new-password" autocomplete="off" required placeholder="Mínimo 6 caracteres">
										<span class="input-group-btn">
											<button class="btn btn-default" type="button" onclick="togglePassVisibility('new-password', this)">
												<i class="fa fa-eye"></i>
											</button>
										</span>
									</div>
									@if ($errors->has('new-password'))
										<span class="help-block" style="color: red">
											<strong>{{ $errors->first('new-password') }}</strong>
										</span>
									@endif
								</div>
							</div>
							<div class="form-group">
								<label for="new-password-confirm" class="col-md-12 control-label">Confirmar Nueva Contraseña</label>
								<div class="col-md-12">
									<div class="input-group">
										<input id="new-password-confirm" type="password" class="form-control" name="new-password_confirmation" autocomplete="off" required placeholder="Repite la nueva contraseña">
										<span class="input-group-btn">
											<button class="btn btn-default" type="button" onclick="togglePassVisibility('new-password-confirm', this)">
												<i class="fa fa-eye"></i>
											</button>
										</span>
									</div>
								</div>
								<br>
							</div>
							<br>
							<div class="form-group">
								<div class="row">				

									<div class="col-xs-12 col-sm-2"></div>
									<div class="col-xs-12 col-sm-8 ">
									<br>
										<button type="submit" class="btn btn-success btn-block elevation-3" style="font-weight: 600; padding: 10px;">
											<i class="fa fa-unlock-alt" style="margin-right: 6px;"></i> ACTUALIZAR CONTRASEÑA
										</button>
									</div>
									<div class="col-xs-12 col-sm-2"></div>
									
								</div>
								<br>
							</div>
							
						</form>
						<script>
							function togglePassVisibility(inputId, btn) {
								var input = document.getElementById(inputId);
								var icon = btn.querySelector('i');
								if (input.type === 'password') {
									input.type = 'text';
									icon.className = 'fa fa-eye-slash';
								} else {
									input.type = 'password';
									icon.className = 'fa fa-eye';
								}
							}
						</script>
					</div>
					</div>
				</div>
				<div class="col-xs-12 col-md-3"></div>
				</div>
				
			</div>
			


</div>
@endsection
