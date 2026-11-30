<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>API de usuarios y calificaciones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.36.0/swagger-ui.css" crossorigin="anonymous">
</head>
<body>
    <main id="swagger-ui" data-spec="{{ route('api.openapi', absolute: false) }}"></main>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.36.0/swagger-ui-bundle.js" crossorigin="anonymous"></script>
    <script>
        const documentation = document.getElementById('swagger-ui');
        SwaggerUIBundle({
            url: documentation.dataset.spec,
            dom_id: '#swagger-ui',
            validatorUrl: null,
            persistAuthorization: false,
        });
    </script>
</body>
</html>
