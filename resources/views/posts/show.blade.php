@extends('layouts.app')

@section('title' , $post->title)

@section('section')
    <h1>{{ $post->title }}</h1>
    <p>&nbsp;{{ $post->content }}</p>
    {{-- <p>Added {{ $post->created_at->diffForHumans()}}</p> --}}
        @badge(['feild'=>'primary' , 'show'=>now()->diffInMinutes($post->created_at) < 20])
            New Post
        @endbadge

        @updated(['date'=>$post->created_at , 'name' =>$post->user->name])
        @endupdated

        @updated(['date'=>$post->updated_at])
            Updated
        @endupdated
    <h2>Comments</h2>
    @forelse ($post->comments as $comment)
        <p>{{ $comment->content }}</p>
        <p style="color:gray">Added : {{ $comment->created_at->diffForHumans() }}</p>
        <hr>
    @empty
        <p style="color:red">No Comments Yet !</p>
    @endforelse
@endsection