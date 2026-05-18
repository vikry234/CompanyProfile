<li class="nav-item {{ $menu->children->count() ? 'dropdown' : '' }} list-none">

    <a class="text-sm font-bold text-gray-800 nav-link {{ $menu->children->count() ? 'dropdown-toggle' : '' }}"
        href="{{ $menu->page_id ? url($menu->page->slug) : ($menu->url ?? '#') }}">

        {{ $menu->title }}

    </a>

    @if($menu->children->count())

    <ul class="dropdown-menu">

        @foreach($menu->children as $child)

        @include('components.menu-item', ['menu' => $child])

        @endforeach

    </ul>

    @endif

</li>