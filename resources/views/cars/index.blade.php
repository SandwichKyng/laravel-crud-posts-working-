<!DOCTYPE html>
<html>
<head>
    <title>Cars list</title>
</head>
<body>

    <h1>Auto saraksts</h1>

    @foreach ($cars as $car)
        <div>
            <p><strong>Marka:</strong> {{ $car['brand'] }}</p>
            <p><strong>Modelis:</strong> {{ $car['model'] }}</p>
            <p><strong>Gads:</strong> {{ $car['year'] }}</p>
            <p><strong>Krāsa:</strong> {{ $car['color'] }}</p>
        </div>
    @endforeach

</body>
</html>