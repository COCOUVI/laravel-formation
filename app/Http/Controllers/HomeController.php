<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;
use PhpParser\Node\Expr\FuncCall;

class HomeController extends Controller
{
    //
    public function home()
    {


        return view(
            "index");

    }


    public function store(PostRequest $request)
    {

        $request['photo_url'] = $request->file('photo_url')->store('picture', 'public');

        Post::create($request->all());

        return back()->with("success","post saved successfully");

//        $request->file('photo_url')->store('pictures');


//              "titre",
//        "description",
//        "photo_url",

    }
}
