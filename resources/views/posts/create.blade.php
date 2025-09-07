@extends('layouts.app')

@section('title' , 'create a blogPost')

@section('section')
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        @include('posts.partials.form')
        <div><input class="btn btn-primary btn-block" type="submit" value="Create"></div>
    </form>
@endsection