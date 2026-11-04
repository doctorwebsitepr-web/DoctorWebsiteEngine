<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h1>Productos</h1>

    <?php foreach ($productos as $producto): ?>
        <p> <?= htmlspecialchars((string) $producto->id, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->titulo, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->slug, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->descripcion, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->costo, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->demo_url, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_src_html, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_src_css, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_src_audio, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_src_video, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_trailerimg, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->url_trailervideo, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->estado, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->created_at, ENT_QUOTES, 'UTF-8') ?> </p>
        <p> <?= htmlspecialchars((string) $producto->updated_at, ENT_QUOTES, 'UTF-8') ?> </p>

        <br />
        <hr />
        <br />
    <?php endforeach; ?>
    
</body>
</html>