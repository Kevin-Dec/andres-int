<ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link" href="{{ route('panel-principal') }}">
            <span class="nav-link-title">Inicio</span>
        </a>
    </li>

    @php $started = false; @endphp

    @foreach (Session::get('Menu') as $item)
        @if ($item->MENU_PADRE == $item->MENU_ID)
            @if ($started)
                </div></div></div></li>
            @endif
            @php $started = true; @endphp
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                    <span class="nav-link-title">{{ $item->MENU_ETIQUETA }}</span>
                </a>
                <div class="dropdown-menu">
                    <div class="dropdown-menu-columns">
                        <div class="dropdown-menu-column">
        @else
            <a class="dropdown-item" 
                @switch($item->MENU_TIPO)
                    @case(0) href="{{ route($item->MENU_URL) }}" @break
                    @case(1) target="_blank" href="{{ $item->MENU_URL }}" @break
                    @case(2) href="#" onclick="openModal('{{ route($item->MENU_URL) }}','GET')" @break
                    @case(3) target="_blank" href="{{ route($item->MENU_URL) }}" @break
                @endswitch>
                {{ $item->MENU_ETIQUETA }}
            </a>
        @endif
        @if ($item->MENU_BAR)
            <div class="dropdown-divider"></div>
        @endif
    @endforeach
</ul>