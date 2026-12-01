
<div class="card">

    <div class="card-header">

        <h3>{{ $title }}</h3>

        @isset($header)
            {{ $header }}
        @endisset

    </div>

    <div class="card-body">

        {{ $slot }}

    </div>

    @isset($footer)
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endisset

</div>
