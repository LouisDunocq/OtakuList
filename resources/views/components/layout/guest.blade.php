@vite(['resources/css/head.css', 'resources/js/app.js'])
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OtakuList</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="logo" type="image/png" href="{{ asset('faviconNoback.png') }}">
    @vite(['/resources/css/head.css'])
</head>
<body>
<x-partials.log-head />

@if($errors->any())
    <x-partials.alert type="error" title="Il y a eu des erreurs lors de la soumission du formulaire." dismissible>
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </x-partials.alert>
@endif

{{$slot}}

<x-partials.footer />
</body>
</html>
