<x-app-layout>
    <a href="{{ route('contacts.index') }}">All contacts</a>

    <h1>Contact #{{ $contact->id }}</h1>

    <p>Status: {{ $contact->status }}</p>

    <form action="{{ route('contacts.updateStatus', $contact->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <input type="text" name="status" value="{{ $contact->status }}">
        <button type="submit">Mainīt statusu</button>
    </form>
</x-app-layout>