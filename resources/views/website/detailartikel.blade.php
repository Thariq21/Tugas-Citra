@extends('layouts.website.main')
@section('content')
@inject('website', 'App\Http\Controllers\WebsiteController')
<div class="row py-3">
    <div class="col-md-12">
        <h2 class="mb-2"><strong>{{$post->judul}}</strong></h2>
        <figure class="figure">
            <img src="{{$website->lokasiimage($post->id, 'bigimage')}}"
                class="figure-img img-fluid rounded" alt="{{$post->figcaption}}">
            <figcaption class="figure-caption">{{$post->figcaption}}.</figcaption>
        </figure>
        <p>{!! $post->body !!}</p>
    </div>
</div>
@endsection