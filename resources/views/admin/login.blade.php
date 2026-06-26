<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'login admin') }}</title>
    <link rel="stylesheet" href="style.css">
    <style>

    </style>
</head>

<body>
    <form action="{{route("admin.login.subimit")}}" method="post">
        @csrf
        <label for="passpharese">Senha de admin:</label>
        <input type="password" placeholder="Digite a senha" name="passphrase">
        
        
        <button type="submit">Enviar</button>
        @error("passphrase")
            <p>{{ $message }}</p>
        @enderror
    </form>
</body>

</html>