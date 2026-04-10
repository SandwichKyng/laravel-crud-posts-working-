

<x-app-layout>

<h1>Create post</h1>

<form action="{{ route('posts.store') }}" method="post">
    @csrf

    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title') }}">

    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <br>

    <label>Content:</label>
    <textarea name="content">{{ old('content') }}</textarea>

    @error('content')
        <p class="error">{{ $message }}</p>
    @enderror

    <br>

    <input type="submit" value="Create">
</form>

</x-app-layout>



