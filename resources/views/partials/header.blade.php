@php
  $cartCount = \App\Support\Cart::count();
  $siteName = setting('site_name', 'آوا هوم');
@endphp
<header>
  <div class="wrap">
    <div class="top">
      <button class="burger" id="burger" type="button" aria-label="باز کردن منو" aria-expanded="false"><svg class="ic"><use href="#i-menu"/></svg></button>
      <a class="logo" href="{{ route('home') }}"><span class="mark"><svg class="ic"><use href="#i-pot"/></svg></span><span>{{ $siteName }}<small>AVA HOME</small></span></a>
      <nav class="main" aria-label="منوی اصلی">
        @foreach ($navLinks as $link)
          <a href="{{ nav_url($link->url) }}">{{ $link->title }}</a>
        @endforeach
      </nav>
      <a class="phone" href="tel:{{ setting('phone_link', '+982191008877') }}"><span class="ic-wrap"><svg class="ic"><use href="#i-phone"/></svg></span><span><b>{{ setting('phone_display', '۰۲۱-۹۱۰۰ ۸۸ ۷۷') }}</b><span>{{ setting('phone_note', 'پاسخگویی ۹ تا ۲۱') }}</span></span></a>
      <a class="m-cart" id="mCart" href="{{ route('cart.index') }}" aria-label="سبد خرید"><svg class="ic"><use href="#i-cart"/></svg><span class="badge cart-count" id="mBadge" @if ($cartCount > 0) style="display:grid" @endif>{{ fa_num($cartCount) }}</span></a>
    </div>
    <div class="sub">
      <button class="catbtn" id="catBtn" type="button"><svg class="ic"><use href="#i-grid"/></svg>دسته‌بندی</button>
      <form class="search" action="{{ route('search') }}" method="GET" role="search">
        <svg class="ic"><use href="#i-search"/></svg>
        <input id="searchInp" type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="{{ setting('search_placeholder', 'به دنبال چه می‌گردید؟') }}" aria-label="جستجوی کالا">
      </form>
      <button class="act" type="button" data-toast="ورود به حساب کاربری به‌زودی فعال می‌شود"><svg class="ic"><use href="#i-user"/></svg>حساب کاربری</button>
      <a class="act" id="cartBtn" href="{{ route('cart.index') }}"><svg class="ic"><use href="#i-cart"/></svg>سبد خرید<span class="badge cart-count" id="cartBadge" @if ($cartCount > 0) style="display:grid" @endif>{{ fa_num($cartCount) }}</span></a>
    </div>
  </div>
</header>
