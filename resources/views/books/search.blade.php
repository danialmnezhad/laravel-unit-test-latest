<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
      <h1>list of books</h1>
      <table>
        <thead>
            <tr>
                <th>title</th>
                <th>author</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
             <tr>
                <td>{{$d->title}}</td>
                <td>{{$d->author}}</td>
             </tr>
            @endforeach
        </tbody>
      </table>  
    </div>
</body>
</html>