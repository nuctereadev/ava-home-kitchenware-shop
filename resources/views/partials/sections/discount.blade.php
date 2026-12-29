<section id="discount">
  <div class="block">
    <aside class="side">
      <span class="side-ic"><svg class="ic"><use href="#i-percent"/></svg></span>
      <h2>@foreach (preg_split('/\n+/', trim((string) setting('discount_title', "محصولات\nتخفیف‌دار"))) as $line)<span class="ln">{{ $line }}</span>@if (! $loop->last) @endif @endforeach</h2>
      <p>{{ setting('discount_note') }}</p>
      <div class="count" id="count" data-days="{{ en_num(setting('countdown_days', '2')) }}">
        <div><b id="cd">۰۲</b><span>روز</span></div><div><b id="ch">۱۴</b><span>ساعت</span></div><div><b id="cm">۳۶</b><span>دقیقه</span></div><div><b id="cs">۰۹</b><span>ثانیه</span></div>
      </div>
      <a class="more" href="{{ route('search', ['sort' => 'discount']) }}">{{ setting('discount_more', 'مشاهده همه') }}<svg class="ic"><use href="#i-arrow-l"/></svg></a>
    </aside>
    <div>
      <div class="cards slider" data-slider id="discCards">
        @foreach ($discount as $product)
          <x-product-card :product="$product" :discount="true" />
        @endforeach
      </div>
      <div class="slider-ui" data-ui></div>
    </div>
  </div>
</section>
