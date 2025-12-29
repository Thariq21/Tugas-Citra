@inject('website', 'App\Http\Controllers\WebsiteController')
@extends('layouts.website.main')
@section('content')
<!--Section: Content-->
  <section class="text-center">
<h4 class="mb-5"><strong>Latest posts</strong></h4>
<div class="row">
@foreach($posts as $post)
 <div class="col-lg-4 col-md-12 mb-4">
<div class="card">
 <div class="bg-image hover-overlay ripple" data-mdb-ripple-color="light">
<img src="{{ $website->lokasiimage($post->id, 'thumbimage'); }}" class="img-fluid" />
<a href="{{route('detailartikel',$post->slug)}}">
<div class="mask" style="background-color: rgba(251, 251, 251, 0.15);">
</div></a></div>
  <div class="card-body">
<h5 class="card-title">{{$post->judul}}</h5>
<p class="card-text">
{{$post->excerpt}}
</p>
<a href="{{route('detailartikel',$post->slug)}}" class="btn btn-primary">Read</a>
  </div>
</div>
 </div>
@endforeach
<div class="col-md-12">
{{$posts->links()}}
</div>
  </div>
  </section>
<!--Section: Content-->
@endsection