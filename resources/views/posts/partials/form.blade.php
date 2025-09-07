<div class="form-group">
<label for="title">Title</label>
<input id="title" class="form-control" name="title" type="text" value="{{ old('title',optional($post ?? '')->title) }}">
    @error('title')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
    <br>
<label for="content">Content</label>
<textarea class="form-control" name="content" id="content">{{ old('content',optional($post ?? '' )->content) }}</textarea>
    @error('content')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
{{-- <input type="number" name="user_id" id="" value="{{ Auth::user()->id }}" hidden> --}}
</div>
