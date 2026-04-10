<x-app-layout>

<h1>Edit post</h1>

<form action="{{ route('posts.update', $post) }}" method="post">
    @csrf
    @method('put')

    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title', $post->title) }}">

    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <br>

    <label>Content:</label>
    <textarea name="content">{{ old('content', $post->content) }}</textarea>

    @error('content')
        <p class="error">{{ $message }}</p>
    @enderror

    <br>

    <input type="submit" value="Update">
</form>

</x-app-layout>