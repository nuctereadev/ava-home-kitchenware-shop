<section id="cats">
  <div class="sec-head"><h2>{{ setting('cats_title', 'دسته‌بندی محصولات') }}</h2><p>{{ setting('cats_sub') }}</p><div class="line"></div></div>
  <div class="cat-row slider" data-slider>
    @foreach ($categories as $category)
      <a class="cat" href="{{ route('category', $category) }}">
        <span class="circ"><img src="{{ asset('images/'.($category->image ?: 'cat-pot.jpg')) }}" alt="{{ $category->name }}" loading="lazy"></span>
        <b>{{ $category->name }}</b><span>{{ fa_num($category->products()->where('is_active', true)->count()) }} کالا</span>
      </a>
    @endforeach
  </div>
  <div class="slider-ui" data-ui></div>
</section>
