<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <title>Students List</title>
     <h1>Student List</h1>
     <ul>
        @foreach ($students as $student)
            <li>{{ $student["name"] }} - Age: {{ $student["age"] }}</li>
    
        @endforeach
     </ul>
</body>
</html>
    