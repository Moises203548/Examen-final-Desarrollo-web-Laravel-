<?php

namespace App\EntryPoints\Rest\V1\Controller;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/** Sirve Swagger UI y el contrato OpenAPI (Docs/openapi.json). */
final class DocsController
{
    public function ui(): Response
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>API Canciones — Swagger UI</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.17.14/swagger-ui.css">
</head>
<body>
  <div id="swagger-ui"></div>
  <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.17.14/swagger-ui-bundle.js"></script>
  <script>
    window.ui = SwaggerUIBundle({ url: '/api/docs/openapi.json', dom_id: '#swagger-ui', persistAuthorization: true });
  </script>
</body>
</html>
HTML;

        return response($html, 200, ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    public function spec(): JsonResponse
    {
        $contenido = json_decode(file_get_contents(__DIR__ . '/../Docs/openapi.json'), true, 512, JSON_THROW_ON_ERROR);

        return response()->json($contenido);
    }
}
