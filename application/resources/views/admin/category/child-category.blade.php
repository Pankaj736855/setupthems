<option value="{{ $category->id }}"
    {{ in_array($category->id, $selectedCategories ?? []) ? 'selected' : '' }}>
    {{ str_repeat('-- ', $level) }}{{ $category->title }}
</option>
@if($category->children->count())

    @foreach($category->children as $child)

        @include('admin.category.child-category', [
            'category' => $child,
            'level' => $level + 1
        ])

    @endforeach

@endif