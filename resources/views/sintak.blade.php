<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>halo selamat datang {{ $nama }}</p>
    <p>id user : {{ $id_user }}</p>
    
    <a href="{{ url('./sintak') }}"></a>

    @isset($id_user)
        <b>ID User: {{ $id_user }}</b>
    @endisset

    {{--data kosong--}}
    @empty($id_user)
        <b>Data Kosong</b>
    @endempty

    <br>
    

</body>
</html>