<!DOCTYPE html>
<html>
<head>
    <title>Offertes</title>
</head>
<body>
    <h1>Overzicht Offertes</h1>
    <ul>
        @foreach($offertes as $id => $offerte)
            <li>
                <a href="/offertes/{{ $id }}">{{ $offerte['offertenummer'] }} - {{ $offerte['klant'] }}</a>
            </li>
        @endforeach
    </ul>
</body>
</html>
