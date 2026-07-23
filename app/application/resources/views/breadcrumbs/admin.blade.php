@unless ($breadcrumbs->isEmpty())
    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
        <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
            @foreach ($breadcrumbs as $breadcrumb)
                @if ($breadcrumb->url && !$loop->last)
                    <li class="breadcrumb-item"><a href="{{ $breadcrumb->url }}" aria-label="{{ $breadcrumb->title }}">
                        @if(!empty($breadcrumb->icon))
                            {!! $breadcrumb->icon !!}
                        @else
                            {{ $breadcrumb->title }}
                        @endif
                    </a></li>
                @else
                    <li class="breadcrumb-item active" aria-current="page">
                        @if(!empty($breadcrumb->icon))
                            {!! $breadcrumb->icon !!}
                        @else
                            {{ $breadcrumb->title }}
                        @endif
                    </li>
                @endif
            @endforeach
        </ol>
    </nav>
@endunless
