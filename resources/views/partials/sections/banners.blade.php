<section id="banners">
  <div class="banners">
    @foreach ($banners as $banner)
      <div class="banner {{ $banner->theme }}">
        <div class="banner-txt">
          <h3>{{ $banner->title }}</h3>
          <p>{{ $banner->subtitle }}</p>
          <a class="btn" href="{{ nav_url($banner->link) }}">{{ $banner->cta_label }}<svg class="ic"><use href="#i-arrow-l"/></svg></a>
        </div>
        <img src="{{ asset('images/'.$banner->image) }}" alt="{{ $banner->title }}" loading="lazy">
      </div>
    @endforeach
  </div>
</section>
