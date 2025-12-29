@extends('layouts.administrator.main')
@section('content')
<div class="row">
<div class="col-md-12 mb-2">
<a href="{{route('newpost')}}" class="popup btn btn-success float-right mr-1">
<i class="fa fa-plus-square"></i>  Tambah </a>
</div>
<div class="col-md-12">
<table id="example1" class="table table-striped">
   <thead>
   <tr>
	 <th>Judul</th>
	 <th>Excerpt</th>
	 <th>Aksi</th>
   </tr>
   </thead>
   <tbody>
@foreach($posts as $post)
   <tr>
	 <td>{{ $post->judul }}</td>
	 <td>{{ $post->excerpt }}</td>
	 <td>
		<a href="{{route('editpost', $post->id)}}"><i class="fa fa-edit"></i></a>
		<a href="{{route('hapuspost',$post->id)}}"><i class="fa fa-trash"></i></a>
	 </td>
   </tr>
@endforeach
   </tbody>
 </table>
</div><!-- End of col -->
</div><!-- End of row -->
@endsection