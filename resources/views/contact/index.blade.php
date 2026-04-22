<x-app-layout>
    <h1>Kontaktu ziņojumi</h1>
    <ul>
        @foreach($contacts as $contact)
            <li>
                <strong>{{ $contact->name }}</strong> ({{ $contact->email }})<br>
                {{ $contact->message }}
            </li>
            <hr>
        @endforeach
    </ul>
</x-app-layout>