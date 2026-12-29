@php
  $cartCount = \App\Support\Cart::count();
  $siteName = setting('site_name', 'آوا هوم');
  $isHome = request()->routeIs('home');
@endphp
<footer id="footer">
  <div class="news">
    <div class="news-card">
      <div><h3>{{ setting('newsletter_title', 'از تخفیف‌ها جا نمانید') }}</h3><p>{{ setting('newsletter_text') }}</p></div>
      <form class="news-form" id="newsForm" action="{{ route('newsletter') }}" method="POST" novalidate>
        @csrf
        <input type="email" id="newsEmail" name="email" required placeholder="{{ setting('newsletter_placeholder', 'آدرس ایمیل شما') }}" aria-label="ایمیل">
        <button type="submit">{{ setting('newsletter_button', 'عضویت') }}</button>
      </form>
    </div>
    <p id="newsMsg" role="status" style="margin:8px 4px 0;font-size:12.5px;color:#ddf0fb;min-height:1em">{{ session('newsletter_status') }}</p>
  </div>
  <div class="fgrid">
    <div class="fcol" id="about">
      <a class="logo" href="{{ route('home') }}"><span class="mark"><svg class="ic"><use href="#i-pot"/></svg></span><span>{{ $siteName }}<small>AVA HOME</small></span></a>
      <p class="about">{{ setting('footer_about') }}</p>
      <div class="socials">
        <a href="{{ nav_url('/#footer') }}" aria-label="اینستاگرام"><svg class="ic"><use href="#i-instagram"/></svg></a>
        <a href="{{ nav_url('/#footer') }}" aria-label="تلگرام"><svg class="ic"><use href="#i-telegram"/></svg></a>
        <a href="{{ nav_url('/#footer') }}" aria-label="واتساپ"><svg class="ic"><use href="#i-whatsapp"/></svg></a>
        <a href="{{ nav_url('/#footer') }}" aria-label="ایکس"><svg class="ic"><use href="#i-x-social"/></svg></a>
      </div>
    </div>
    <div class="fcol links">
      <h4>دسترسی سریع</h4>
      <ul>
        @foreach ($footerQuick as $link)
          <li><a href="{{ nav_url($link->url) }}"><svg class="ic"><use href="#i-chev-l"/></svg>{{ $link->title }}</a></li>
        @endforeach
      </ul>
    </div>
    <div class="fcol links">
      <h4>خدمات مشتریان</h4>
      <ul>
        @foreach ($footerService as $link)
          <li><a href="{{ nav_url($link->url) }}"><svg class="ic"><use href="#i-chev-l"/></svg>{{ $link->title }}</a></li>
        @endforeach
      </ul>
    </div>
    <div class="fcol">
      <h4>تماس با ما</h4>
      <ul class="contact">
        <li><span class="ic-wrap"><svg class="ic"><use href="#i-pin"/></svg></span>{{ setting('address') }}</li>
        <li><span class="ic-wrap"><svg class="ic"><use href="#i-phone"/></svg></span><a href="tel:{{ setting('phone_link') }}" dir="ltr">{{ setting('phone_display') }}</a></li>
        <li><span class="ic-wrap"><svg class="ic"><use href="#i-mail"/></svg></span><a href="mailto:{{ setting('email') }}" dir="ltr">{{ setting('email') }}</a></li>
        <li><span class="ic-wrap"><svg class="ic"><use href="#i-clock"/></svg></span>{{ setting('hours') }}</li>
      </ul>
    </div>
  </div>
  <div class="trust"><div class="trust-in">
    <div class="badges">
      <span class="tbadge"><svg class="ic"><use href="#i-shield"/></svg>{{ setting('badge1', 'نماد اعتماد الکترونیکی') }}</span>
      <span class="tbadge"><svg class="ic"><use href="#i-lock"/></svg>{{ setting('badge2', 'درگاه پرداخت امن') }}</span>
      <span class="tbadge"><svg class="ic"><use href="#i-return"/></svg>{{ setting('badge3', '۷ روز ضمانت بازگشت') }}</span>
    </div>
    <p class="copy">{{ setting('copyright') }}</p>
  </div></div>
</footer>

<div class="drawer" id="drawer"><div class="scrim" id="scrim"></div>
  <div class="panel" role="dialog" aria-label="منوی سایت">
    <div class="drawer-head">
      <a class="logo" href="{{ route('home') }}"><span class="mark"><svg class="ic"><use href="#i-pot"/></svg></span><span>{{ $siteName }}<small>AVA HOME</small></span></a>
      <button class="x" id="drawerX" type="button" aria-label="بستن منو"><svg class="ic"><use href="#i-x"/></svg></button>
    </div>
    <nav aria-label="منوی موبایل">
      @foreach ($drawerLinks as $link)
        <a href="{{ nav_url($link->url) }}">{{ $link->title }}<svg class="ic"><use href="#i-chev-l"/></svg></a>
      @endforeach
    </nav>
    <div class="d-phone"><svg class="ic"><use href="#i-phone"/></svg><span><b dir="ltr" style="text-align:right">{{ setting('phone_display') }}</b><span>پاسخگویی {{ setting('hours') }}</span></span></div>
  </div>
</div>

<nav class="bottombar" aria-label="ناوبری اصلی">
  <a href="{{ route('home') }}" class="{{ $isHome ? 'on' : '' }}"><svg class="ic"><use href="#i-home"/></svg>خانه</a>
  <a href="{{ nav_url('/#cats') }}"><svg class="ic"><use href="#i-grid"/></svg>دسته‌بندی</a>
  <a href="{{ route('cart.index') }}" id="bbCart" class="{{ request()->routeIs('cart.*', 'checkout') ? 'on' : '' }}"><svg class="ic"><use href="#i-cart"/></svg>سبد خرید<span class="badge cart-count" id="bbBadge" @if ($cartCount > 0) style="display:grid" @endif>{{ fa_num($cartCount) }}</span></a>
  <a href="{{ nav_url('/#footer') }}"><svg class="ic"><use href="#i-user"/></svg>حساب من</a>
</nav>

<div class="toast" id="toast" role="status"></div>
