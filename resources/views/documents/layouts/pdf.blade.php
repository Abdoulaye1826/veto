<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $document['title'] }} {{ $document['number'] }}</title>
    <style>{!! $documentCss !!}</style>
</head>
<body class="document-page">
    @include($document['type'] === 'invoice' ? 'documents.facture' : 'documents.ordonnance')
</body>
</html>
