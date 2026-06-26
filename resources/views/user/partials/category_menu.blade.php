<div class="category-menu">
    <ul class="category-menu-list">
        @foreach ($parentCategories as $parent)
            <li class="category-menu-item">
                <a href="{{ route('products.byCategory', $parent->slug) }}">
                    {{ $parent->name }}
                </a>

                @if ($parent->subcategories->count())
                <ul class="category-dropdown">
                    @foreach ($parent->subcategories as $subcategory)
                        <li>
                            <a href="{{ route('products.byCategory', $subcategory->slug) }}">
                                {{ $subcategory->name }}
                            </a>

                            @if ($subcategory->subcategories->count())
                                <ul class="subcategory-dropdown">
                                    @foreach ($subcategory->subcategories as $subsubcategory)
                                        <li>
                                            <a href="{{ route('products.byCategory', $subsubcategory->slug) }}">
                                                {{ $subsubcategory->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                        </li>
                    @endforeach
                </ul>
            @endif
            </li>
        @endforeach
    </ul>
</div>
