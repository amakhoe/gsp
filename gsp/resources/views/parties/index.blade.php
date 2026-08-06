<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parties Form</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <table class="">
        <thead>
            <tr>#</tr>
             <tr>Nome do Banco</tr>
             <tr>Descricao</tr>
             <tr>Accao</tr>
        </thead>
        <tbody>
    @foreach($getRecord as $value)
    <tr>
        <td>{{$value->mds_id}}</td>
        <td>{{$value->name}}</td>
        <td>{{$value->description}}</td>
        <td><a href="{{url('/parties/edit/' . $value->id)}}">editar<i class="bi bi-pencil-square"></i></a></td></a></td>
        <td><a href="">Apagar</a></td>
    </tr>
    @endforeach
</tbody>
    </table>

</body>
</html>
