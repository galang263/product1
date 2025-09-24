<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>biodata</h1>

    <table border="1">
    <tr>
        <th>id</th>
        <th>nama_lengkap</th>
        <th>jenis_kelamin</th>
        <th>tanggal_lahir</th>
        <th>tempat_lahir</th>
        <th>agama</th>
        <th>alamat</th>
        <th>telpon</th>
        <th>email</th>
    </tr>
    @foreach($biodata as $data)
    <tr>
        <td>{{ $data->id }}</td>
        <td>{{$data->nama_lengkap}}</td>
        <td>{{$data->jenis_kelamin}}</td>
        <td>{{$data->tanggal_lahir}}</td>
        <td>{{$data->tempat_lahir}}</td>
         <td>{{$data->agama}}</td>
        <td>{{$data->alamat}}</td>
        <td>{{$data->telpon}}</td>
        <td>{{$data->email}}</td>
    </tr>
    @endforeach
    </table>
</body>
</html>