@extends('layouts.administrator.main')
@section('content')
<div class="row">
<div class="col-md-12 mb-2">
  <form role="form" action="{{route('updatepost',$post->id) }}" method="post" 
	enctype="multipart/form-data" data-toggle="validator">
	 {{ csrf_field() }}
	<div class="form-group">
	<label>Judul</label>
	<input type="text" class="form-control" name="judul" value="{{$post->judul}}"/>
	</div>
	<div class="form-group">
	<label>excerpt</label>
	<textarea class="form-control" name="excerpt">{{$post->excerpt}}</textarea>
	</div>
	<div class="form-group">
  <label>Body</label>
 <textarea class="form-control" name="body">{{$post->excerpt}}</textarea>
 </div>
	 <div class="form-group">
	  <label>Kategori</label>
	  <select name="kategori" id="kategori" class="form-control">
	  @foreach($refKategories as $key=>$value)
	  <option value="{{$key }}" {{($post->kategori==$key)?"selected":""}}>
	  {{$value}}
	  </option>
	  @endforeach
	  </select>
     </div>
	 <div class="form-group">
		<label>Image</label>
	    <input type="file" class="form-control" name="image">
	</div>
	<div class="form-group">
		<label>Fig Caption</label>
		<input type="text" class="form-control" name="figcaption" value="{{$post->figcaption}}"/>
	</div>
	<div class="col-md-12" style="background-color: #efefef; padding: 10px; border:1px solid #ccc;overflow:auto;">
    <a href="{{route('posts')}}">
<button type="button" class="btn btn-default btn-close float-left"><i class="fa fa-save"></i> Back</button></a>
<button type="submit" class="btn btn-info float-right mr-1" name="approval_status" value="0"><i class="fa fa-save"></i> Save</button>
<button type="reset" class="btn btn-default float-right mr-1"><i class="fa fa-eraser"></i> Reset</button>
</div>
   </form>
</div><!-- End of col -->
</div><!-- End of row -->
@endsection