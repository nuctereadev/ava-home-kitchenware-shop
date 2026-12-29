@extends('layouts.app')

@section('content')
  @include('partials.sections.hero')
  @include('partials.sections.cats')
  @include('partials.sections.discount')
  @include('partials.sections.banners')
  @include('partials.sections.newest')
  @include('partials.sections.features')
@endsection
