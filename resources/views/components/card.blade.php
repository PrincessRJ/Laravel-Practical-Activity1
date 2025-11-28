<div class="card mb-3">
    @isset($header)
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>{!! $header !!}</div>
        </div>
    @endisset

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <div class="card-footer text-end">
            {!! $footer !!}
        </div>
    @endisset
</div>