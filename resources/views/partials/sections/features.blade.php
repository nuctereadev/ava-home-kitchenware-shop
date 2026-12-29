<section id="features">
  <div class="feats">
    @foreach ($features as $feature)
      <div class="feat"><span class="ic-wrap"><svg class="ic"><use href="#i-{{ $feature->icon }}"/></svg></span><div><b>{{ $feature->title }}</b><span>{{ $feature->subtitle }}</span></div></div>
    @endforeach
  </div>
</section>
