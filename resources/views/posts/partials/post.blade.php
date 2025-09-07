<h3>
@if ($post->trashed())
    <del>
@endif
<a class="{{ $post->trashed() ? 'text-muted' : '' }}" href="{{ route('posts.show',['post'=>$post->id]) }}">{{ $post->title }}</a></h3>
@if ($post->trashed())
    </del>
@endif
{{-- <p>Added {{ $post->created_at->diffForHumans() }} By : ({{ $post->user->name }})</p> --}}
@updated(['date'=>$post->created_at , 'name'=>$post->user->name])
@endupdated

@if ( $post->comments_count )
    <p>Comments : {{ $post->comments_count }}</p>
@else
    <p>No Comments yet ! </p>
@endif

<div>
    {{-- can current user update this blogPost ?? --}}
    @can('update',$post) {{-- update is a method in BlogPostPolicy --}}
        <a href="{{ route('posts.edit',['post'=>$post->id]) }}"  class="btn btn-primary">Edit</a>
    @endcan

    @if (!$post->trashed())
        @can('delete',$post) {{-- delete method in BlogPostPolicy --}}
            <form class="d-inline" action="{{route('posts.destroy',['post'=>$post->id]) }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="submit" value="delete" class="btn btn-primary">
            </form>
        @endcan
    @else
    <form class="d-inline" action="{{route('posts.restore',['post'=>$post->id]) }}" method="POST">
        @csrf
        @method('PATCH')
        <input type="submit" value="Restore" class="btn btn-success">
    </form>
    @endif
    <hr>
</div>
