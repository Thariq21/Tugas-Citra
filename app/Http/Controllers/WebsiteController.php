<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class WebsiteController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->simplePaginate(3);
        return view('website.index', compact('posts'));
    }

    public function lokasiimage($id, $imagesize)
    {
        $post = Post::find($id);
        $img = "";

        if ($post) {
            $tglcreated = $post->created_at;
            if ($tglcreated) {
                $tanggal = explode('-', $tglcreated);
                $month = $tanggal[1];
                $year  = $tanggal[0];
            }
        }

        return $img;
    }
}
