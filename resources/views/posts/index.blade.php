@extends('layouts.app')

@section('title' , 'All Posts')

@section('section')
<div class="row">
    <div class="col-8">

    @forelse ($posts as $key=>$post)
        @include('posts.partials.post' , [])
    @empty
        <h1 style="color: red">No posts found</h1>
    @endforelse
</div>
{{-- SideBar --}}
<div class="col-4">
    <div class="container">
        <div class="row">
            @card(['title'=>'Most Commented Posts'])
                @slot('subtitle')
                    Most Commented Posted 
                @endslot
                @slot('items')
                    {{-- rendering as HTML not Collection --}}
                    @foreach ($mostCommented as $post)
                        <li class="list-group-item">
                            <a href="{{ route('posts.show',['post'=>$post->id]) }}">
                                {{ $post->title }}
                            </a>
                        </li>
                    @endforeach
                @endslot
            @endcard
        </div>

        <div class="row mt-4">
            @card(['title'=>'Most Active Users'])
                @slot('subtitle')
                    Most User Posted
                @endslot
                @slot('items',collect($mostActive)->pluck('name'))
                
            @endcard
        </div>

        <div class="row mt-4">
            @card(['title'=>'Most Active Last Month'])
            @slot('subtitle')
                Most User Posted Last Month
            @endslot
            @slot('items',collect($mostActiveLastMonth)->pluck('name'))
            @endcard
        </div>
    </div>
</div>

@endsection