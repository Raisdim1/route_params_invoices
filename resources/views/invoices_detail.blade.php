<!DOCTYPE html>
<html>
<head>
    <title>Offerte detail</title>
</head>
<body>
    <h1>Offerte {{ $offerte['offertenummer'] }}</h1>
    <p>Klant: {{ $offerte['klant'] }}</p>
    <p>Bedrag: €{{ number_format($offerte['bedrag'], 2, ',', '.') }}</p>
    <a href="/">← Terug naar overzicht</a>
</body>
</html>
