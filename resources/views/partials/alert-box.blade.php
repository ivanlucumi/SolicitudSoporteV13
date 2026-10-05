<div class="alert alert-{{ $class ?? 'warning' }} alert-dismissible fade in" role="alert" style="margin-top: 10px; margin-bottom: 20px;">
    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
        <span aria-hidden="true">&times;</span>
    </button>

    @if(!empty($html))
        {!! $html !!}
    @endif

    @if(!empty($mensajes) && count($mensajes) > 0)
        <ul style="margin-top: 10px; margin-bottom: 0;">
            @foreach($mensajes as $msg)
                <li>{{ $msg }}</li>
            @endforeach
        </ul>
    @endif
</div>
