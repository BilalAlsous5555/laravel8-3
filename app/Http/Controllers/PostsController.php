<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePost;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
// [CONTROLLER | POLICY
//     'show'=>'view',
//     'create'=>'create',
//     'store'=>'create',
//     'edit'=>'update',
//     'update'=>'update',
//     'destroy'=>'delete',
// ]
class PostsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')
        ->only('create','show','store','edit','update','destroy');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        
        return view("posts.index",
        ['posts'=>BlogPost::latest()->withCount('comments')->get(), // latest() is a built in function that order BlogPost 'desc'
            'mostCommented' => BlogPost::withMostCommented()->take(7)->get(),
            'mostActive' => User::withMostActive()->take(4)->get(),
            'mostActiveLastMonth' => User::withMostActiveLastMonth()->take(5)->get(),
        ]) ;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StorePost $request)
    {
        // dd($request);
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;  // the current authenticated user 
        $post = BlogPost::create($validated); // you have to add 'user_id' to $fillable
        $request->session()->flash('status','The BlogPost Was Created');
        return redirect()->route('posts.show',['post'=>$post->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // abort_if(!isset($posts[$id]),404);
        return view('posts.show',['post'=>BlogPost::with('comments')->findOrFail($id)]) ;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $post = BlogPost::findOrFail($id) ; 
        $this->authorize($post);
        return view('posts.edit',['post'=> $post ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(StorePost $request, $id)
    {
        $post = BlogPost::findOrFail($id);
        $this->authorize($post);
        $validated = $request->validated();
        $post->fill($validated);
        $post->save();
        $request->session()->flash('status','BlogPost Was Updated');
        return redirect()->route('posts.show',['post'=>$post->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = BlogPost::findOrFail($id);
        // if(Gate::denies('post_delete',$post))
        // {
        //     abort(403 , "You are not Authorized");
        // }
        /// shorthand for gate //
        $this->authorize($post);//converting destroy to delete in BlogPostPolicy
        $post->delete();
        session()->flash('status','Blog post Was Deleted!');
        return redirect()->route('posts.index');
    }

    public function restore($id)
    {
        $post = BlogPost::onlyTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('posts.index')->with('success','Post restored successfully');
    }
}
