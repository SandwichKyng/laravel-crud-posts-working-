<!DOCTYPE html>
<html>
<head>
    <title>Car info</title>
</head>
<body>
    <h1>Auto informācija</h1>

    <p><strong>Marka:</strong> {{ $car['brand'] }}</p>
    <p><strong>Modelis:</strong> {{ $car['model'] }}</p>
    <p><strong>Gads:</strong> {{ $car['year'] }}</p>
    <p><strong>Krāsa:</strong> {{ $car['color'] }}</p>
    
</body>
</html>