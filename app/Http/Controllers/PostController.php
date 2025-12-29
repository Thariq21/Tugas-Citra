<?php
namespace App\Http\Controllers;
use App\Models\Post;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Image;
use FIle;
use Auth;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
	public function posts(){
		//Tampilkan semua post
		$page_title = "Post Listing";
		$posts = Post::orderBy("created_at","DESC")
				->get();
	    return view('administrator.posts', compact(
		'page_title',
            'posts'
      ));
	}
	public function newpost(){
        //Form tambah post
        $page_title = "Tambah Post";
        $refKategories  = $this->kategoriberita();
        return view('administrator.newpost', compact(
        'page_title',
        'refKategories'
        ));
    }
	public function storepost(Request $request){
		//Simpan post
		$request->validate([
			'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
		]);
		$postgambar = $this->simpanGambar($request);
		$user = Auth::user();
		$post = new Post;
		$post->user_id = $user->id;
		$post->judul = $request->judul;
		$post->slug = Str::slug($request->judul, '-');
		$post->excerpt = $request->excerpt;
		$post->body = $request->body;
		$post->kategori = $request->kategori;
		$post->bigimage = $postgambar[0];
		$post->thumbimage = $postgambar[1];
		$post->figcaption = $request->figcaption;
		try {
			$post->save();
			$pesan = "Post Berhasil di Tambah";
			$redirectpage = route('posts');
		} catch (\Exception $e){
			$pesan = $e->getMessage();
			$redirectpage = route('posts');
		}
		return redirect($redirectpage);
	}
	public function editpost($id){
		//Form Edit post dengan $id
		$page_title = "Edit Post";
		$refKategories  = $this->kategoriberita();
		$post = Post::find($id);
		return view('administrator.editpost', compact(
			'page_title',
		'post',
			'refKategories'
		));
	}
	public function updatepost(Request $request,$id){
		//Update edited post
		$user = Auth::user();
		$post = Post::find($id);
		$tglcreated = $post->created_at;
		$tanggal = explode('-', $tglcreated);
		$month   = $tanggal[1];
		$year  = $tanggal[0];
		$directoryPath = public_path($year .'/'.$month);
		$file = $request->file('image');
		if(!is_null($file)){
			$request->validate([
				'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10240',
			]);
			//hapus image lama
			File::delete($directoryPath .'/'.$post->bigimage);
			File::delete($directoryPath .'/'.$post->thumbimage);
			$postgambar = $this->simpanGambar($request);
			$post->bigimage = $postgambar[0];
			$post->thumbimage = $postgambar[1];
		}
		$post->judul = $request->judul;
		$post->slug = Str::slug($request->judul, '-');
		$post->excerpt = $request->excerpt;
		$post->body = $request->body;
		$post->kategori = $request->kategori;
		$post->figcaption = $request->figcaption;
		$post->updated_by = $user->id;
		$post->save();
		$pesan = "Post Berhasil diperbaharui";
		$redirectpage = route('posts');
		return redirect($redirectpage)->with('alert-success', $pesan);
	}
	public function hapuspost($id){
		//Hapus post $id
		$post = Post::find($id);
		$tglcreated = $post->created_at;
		$tanggal = explode('-', $tglcreated);
		$month   = $tanggal[1];
		$year  = $tanggal[0];
		$directoryPath = public_path($year .'/'.$month);
		File::delete($directoryPath .'/'.$post->bigimage);
		File::delete($directoryPath .'/'.$post->thumbimage);
		$post->delete();
		$pesan = "Post berhasil dihapus";
		$redirectpage = route('posts');
		return redirect($redirectpage)->with('alert-success', $pesan);
	}
    public function kategoriberita(){
            $cats = array();
            $cats[1] = "Programming";
            $cats[2] = "Multimedia";
            $cats[3] = "Operating System";
            return $cats;
	}
	public function simpanGambar($request){
		$namaimages = array();
		$nowYear = date('Y');
		$nowMonth = date('m');
		$directoryPath = public_path($nowYear .'/'.$nowMonth);
        if(!File::isDirectory($directoryPath)){
        //make the directory because it doesn't exists
            File::makeDirectory($directoryPath, 0777, true, true);
            //File::makeDirectory($directoryPath);
        }
		$time = time();
		$file = $request->file('image');
		// Get the original image extension
		$extension = $file->getClientOriginalExtension();
		$big_img = Image::make($file)->resize(1280, 720);
		$thum_img = Image::make($file)->resize(350, 250);
		$namaimageslug = $time."-".$nowMonth."-".$nowYear;
		$bigimage = $namaimageslug.".jpg";
		$thumbnimage = $namaimageslug."_thumb.jpg";
		$big_img->save($directoryPath . '/' . $bigimage);
		$thum_img->save($directoryPath . '/' . $thumbnimage);
		$namaimages[0] = $bigimage;
		$namaimages[1] = $thumbnimage;
		return $namaimages;
	}
}