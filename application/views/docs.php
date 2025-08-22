<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="SwaggerUI" />
    <title>Enternity's API Docs</title>
    <link href="<?= base_url(); ?>assets/demo/images/favicon.png" rel="icon" />
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui.css" />
    <style>
        body {
            padding-block: 2.75rem;
        }

        .swagger-ui .info {
            margin-block: 0;
        }

        hgroup .link, hgroup .title span {
            display: none;
        }

        /* Hide the parameter input fields */
        .swagger-ui .parameters-col_description .parameter__value,
        .swagger-ui .parameters-col_description input {
            display: none;
        }
    </style>
</head>

<body>
    <div id="main-docs-wrapper"></div>
    <script src="https://unpkg.com/swagger-ui-dist@5.11.0/swagger-ui-bundle.js" crossorigin></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/swagger-ui/5.11.0/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = () => {
            window.ui = SwaggerUIBundle({
                url: '<?= base_url('assets/docs/api-integration-data.json'); ?>',
                dom_id: '#main-docs-wrapper',
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIBundle.SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "BaseLayout",
                operationsSorter: 'alpha',
                docExpansion: 'none',
                supportedSubmitMethods: [],
            });
        };
    </script>
</body>

</html>