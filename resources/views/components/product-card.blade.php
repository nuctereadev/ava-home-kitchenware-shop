@props(['product', 'discount' => false])
<article class="pcard" data-name="{{ $product->name }}" data-href="{{ route('product', $product) }}">
  @if ($discount && $product->discount_percent > 0)
    <span class="off">٪{{ fa_num($product->discount_percent) }} تخفیف</span>
  @endif
  <div class="ph"><img src="{{ asset('images/'.($product->image ?: 'cat-pot.jpg')) }}" alt="{{ $product->name }}" loading="lazy" @class(['contain' => $product->contain])></div>
  <h3><a href="{{ route('product', $product) }}">{{ $product->name }}</a></h3>
  <span class="rate"><svg class="ic fill" aria-hidden="true"><use href="#i-star"/></svg><b>{{ fa_rating($product->rating) }}</b>از ۵</span>
  <div class="foot">
    <div class="price">
      @if ($product->old_price && $product->old_price > $product->price)
        <del>{{ toman($product->old_price) }}</del>
      @else
        <del aria-hidden="true"></del>
      @endif
      <b>{{ toman($product->price) }}</b> <span>تومان</span>
    </div>
    <button class="add" type="button" data-url="{{ route('cart.add', $product) }}" data-name="{{ $product->name }}" aria-label="افزودن {{ $product->name }} به سبد خرید" @disabled($product->stock <= 0)><svg class="ic" aria-hidden="true"><use href="#i-cart"/></svg></button>
  </div>
</article>
