@foreach($categories as $category)

<li class="nav-item submenu">
    <a class="nav-link" href="{{ url('products/'.$category->slug) }}">
        {{ $category->title }}
    </a>
    @if($category->children->count())
        <ul class="sub-menu">
            @include('front.partials.category-menu', [
                'categories' => $category->children
            ])
        </ul>
    @endif
</li>
@endforeach