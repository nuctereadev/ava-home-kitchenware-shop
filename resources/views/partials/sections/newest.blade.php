<section id="new">
  <div class="block">
    <aside class="side">
      <span class="side-ic"><svg class="ic"><use href="#i-package"/></svg></span>
      <h2>{{ setting('new_title', 'محصولات جدید') }}</h2>
      <p>{{ setting('new_text') }}</p>
      <div class="tabs" id="tabs" role="tablist">
        @foreach ($tabs as $tab)
          <button type="button" class="{{ $loop->first ? 'on' : '' }}" data-set="{{ $loop->index }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $tab->title }}</button>
        @endforeach
      </div>
      <a class="more" href="{{ route('search', ['sort' => 'new']) }}">{{ setting('new_more', 'مشاهده همه') }}<svg class="ic"><use href="#i-arrow-l"/></svg></a>
    </aside>
    <div id="newCards">
      @foreach ($tabs as $tab)
        <div class="tab-panel" data-panel="{{ $loop->index }}" @if (! $loop->first) hidden @endif>
          <div class="cards slider" data-slider>
            @foreach ($tab->products as $product)
              <x-product-card :product="$product" />
            @endforeach
          </div>
          <div class="slider-ui" data-ui></div>
        </div>
      @endforeach
    </div>
  </div>
</section>
