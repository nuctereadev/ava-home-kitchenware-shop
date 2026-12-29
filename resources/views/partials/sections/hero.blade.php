<div class="hero">
  <div class="hero-txt">
    <span class="tag"><svg class="ic"><use href="#i-percent"/></svg>{{ setting('hero_tag') }}</span>
    <h1><span class="ln">{{ setting('hero_ln1') }}</span><span class="ln">{{ setting('hero_ln2') }}</span></h1>
    <p>{{ setting('hero_text') }}</p>
    <div class="hero-cta">
      <a class="btn" href="{{ nav_url(setting('hero_cta1_link', '/#discount')) }}">{{ setting('hero_cta1') }}<svg class="ic"><use href="#i-arrow-l"/></svg></a>
      <a class="btn ghost" href="{{ nav_url(setting('hero_cta2_link', '/#features')) }}">{{ setting('hero_cta2') }}</a>
    </div>
    <div class="hero-stats">
      <div><b dir="ltr">{{ setting('hero_stat1_b') }}</b><span>{{ setting('hero_stat1_t') }}</span></div>
      <div><b dir="ltr">{{ setting('hero_stat2_b') }}</b><span>{{ setting('hero_stat2_t') }}</span></div>
      <div><b>{{ setting('hero_stat3_b') }}</b><span>{{ setting('hero_stat3_t') }}</span></div>
    </div>
  </div>
  <div class="hero-media">
    <img src="{{ asset('images/hero-cookware.jpg') }}" alt="{{ setting('hero_img_alt') }}">
    <div class="hero-chip">
      <span class="ic-wrap"><svg class="ic"><use href="#i-card"/></svg></span>
      <span><b>{{ setting('hero_chip_b') }}</b><span>{{ setting('hero_chip_t') }}</span></span>
    </div>
  </div>
</div>
