<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<p>{{$greeting}}</p>
<a href="/ninjas/{{$ninjas[0]["id"]}}">
{{$ninja[0]["name"]}} &nbsp;&nbsp;{{$ninja[0]["skills"]}}<br>
{{$ninja[1]["name"]}};
</a>



</body>
</html>