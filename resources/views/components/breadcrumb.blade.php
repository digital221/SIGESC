@props(['items' => []])

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">
                <i class="mdi mdi-home-outline me-1"></i>Accueil
            </a>
        </li>
        @foreach($items as $item)
            @if(!$loop->last)
                <li class="breadcrumb-item">
                    @if(isset($item['route']))
                        <a href="{{ route($item['route']) }}">{{ $item['label'] }}</a>
                    @else
                        {{ $item['label'] }}
                    @endif
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
