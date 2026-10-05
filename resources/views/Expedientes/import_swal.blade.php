@extends('layouts.expedientes')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        title: "{!! $title !!}",
        html: `{!! $html !!}`,
        icon: "{!! $icon !!}",
        allowOutsideClick: false,
        confirmButtonText: 'Aceptar y Volver'
    }).then(() => {
        window.location.href = "{!! $redirect !!}";
    });
});
</script>
@endsection
