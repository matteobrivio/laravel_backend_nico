<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Document</title>
</head>
<body>
     @if ($errors->any())
            <div id="toast-errors" data-errors='@json($errors->all())'></div>
        @endif
        <x-navbar/>
        <div id="toast-errors"
     data-errors='@json($errors->all())'>
</div>
        <div id="toast-data"
            data-status="{{ session('status') ?? '' }}"
            data-error="{{ session('error') ?? '' }}">
        </div>
        <div class="min-vh-100">
            {{$slot}}
        </div>
        <x-footer/>
</body>
</html>