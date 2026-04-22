<x-app-layout>
    <h1>Sazināties ar mums</h1>

    @if(session('success'))
        <div style="color: green; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <div>
            <label>Vārds:</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>E-pasts:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <div>
            <label>Ziņa:</label><br>
            <textarea name="message">{{ old('message') }}</textarea>
            @error('message') <span style="color: red;">{{ $message }}</span> @enderror
        </div>

        <button type="submit">Sūtīt</button>
    </form>
</x-app-layout>