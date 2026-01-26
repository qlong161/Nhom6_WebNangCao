<a href="{{ route('category.show', $category->slug) }}"
   class="category-card text-decoration-none d-block">

    <div class="category-card__image">
        <img
            src="{{ $category->image
                    ? asset('storage/' . $category->image)
                    : asset('images/category-default.png') }}"
            alt="{{ $category->name }}">
    </div>

    <div class="category-card__body">
        <h6 class="category-card__title">
            {{ $category->name }}
        </h6>
        <span class="category-card__count">
            {{ $category->products_count ?? 0 }} sản phẩm
        </span>
    </div>

</a>
