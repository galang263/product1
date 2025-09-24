<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>ini game yang pernah saya mainin</h1>
    @foreach ($game as $main)
    <ul>
        <li>{{$main}}</li>
    </ul>
    @endforeach
</body>
</html>