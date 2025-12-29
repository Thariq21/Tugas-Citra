@extends('layouts.administrator.main')
@section('content')
<div class="row">
<div class="col-md-12 mb-2">
  <form role="form" action="{{route('storepost') }}" method="post" 
	enctype="multipart/form-data" data-toggle="validator">
	 {{ csrf_field() }}
	<div class="form-group">
		<label>Judul</label>
		<input type="text" class="form-control" id="judul" name="judul" required/>
	</div>
	<div class="form-group">
		<label>excerpt</label>
		<textarea class="form-control" name="excerpt"></textarea>
	</div>
	<div class="form-group">
          <label>Body</label>
          <textarea class="form-control" name="body" id="summernote"></textarea>
     </div>
	 <div class="form-group">
	  <label>Kategori</label>
	  <select name="kategori" id="kategori" class="form-control">
		  @foreach($refKategories as $key=>$value)
		  <option value="{{$key }}">{{$value}}</option>
		  @endforeach
	  </select>
     </div>
	 <div class="form-group">
		<label>Image</label>
	    <input type="file" class="form-control" name="image">
	</div>
	<div class="form-group">
		<label>Fig Caption</label>
		<input type="text" class="form-control" name="figcaption"/>
	</div>
   </form>
</div><!-- End of col -->
</div><!-- End of row -->
@endsection

@section('js')
<script>
  $(function () {
    $('#summernote').summernote()
  })
</script>
@endsection