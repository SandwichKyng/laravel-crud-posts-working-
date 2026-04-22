<x-app-layout>
    <a href="{{ route('posts.index') }}">All posts</a>

    <h1>Title: {{ $post->title }}</h1>
    <p>Content: {{ $post->content }}</p>

    <h3>Status: {{ $post->status }}</h3>

    <form action="{{ route('posts.updateStatus', $post->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <input type="text" name="status" value="{{ $post->status }}">
        <button type="submit">Mainīt statusu</button>
    </form>
</x-app-layout>