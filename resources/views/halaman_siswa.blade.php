<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>data post</h1>

    <table border="1">
    <tr>
        <th>id</th>
        <th>nama_lengkap</th>
        <th>jenis_kelamin</th>
        <th>tanggal_lahir</th>
        <th>kelas</th>
    </tr>
    @foreach($siswa as $data)
    <tr>
        <td>{{ $data->id }}</td>
        <td>{{$data->nama_lengkap}}</td>
        <td>{{$data->jenis_kelamin}}</td>
        <td>{{$data->tanggal_lahir}}</td>
        <td>{{$data->kelas}}</td>
    </tr>
    @endforeach
    </table>
</body>
</html>