@props(['crumbs'])

<nav aria-label="Breadcrumb" class="text-sm text-muted">
    <ol class="flex flex-wrap items-center gap-1">
        @foreach($crumbs as $label => $url)
        <li class="flex items-center gap-1">
            @if(!$loop->last)
            <a href="{{ $url }}" class="hover:text-brand">{{ $label }}</a>
            <span>/</span>
            @else
            <span class="text-dark-text font-medium">{{ $label }}</span>
            @endif
        </li>
        @endforeach
    </ol>
</nav>
