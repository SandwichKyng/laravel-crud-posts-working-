<x-app-layout>
    <p>Colors:
        @foreach($colors as $color)
            {{ $color }},
        @endforeach
    </p>
</x-app-layout>