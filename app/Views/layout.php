<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuadrado</title>
</head>
<body>
    <div class="title">
        <h1>✔️CRUD CUADRADO✔️</h1>
    </div>
    <div class="form">
        <div class="form-title">
            <h2>Cuadrados</h2>
        </div>
        <div class="form-btn">
            <button name="Nuevo" id="createBtn" onclick="window.location.href='cuadrado/create.php'">Nuevo</button>
        </div>
        <div class="form-list">
            <?php
            //Aquí va una lista de registros creados
            //Incluir botones: Ver, Editar, Eliminar
            if (empty($cuadrados)): ?>
                <p>No hay registros disponibles.</p>
            <?php else: ?>
                <?php foreach ($cuadrados as $cuadrado): ?>
                    <form method="post">
                        <div>ID: <?= htmlspecialchars($cuadrado['id']) ?></div>
                        <div>Lado: <?= htmlspecialchars($cuadrado['lado']) ?></div>

                        <!-- Botón Ver -->
                        <button type="submit" formaction="/cuadrado/show" formmethod="get" name="id" value="<?= urlencode($cuadrado['id']) ?>">Ver</button>

                        <!-- Botón Editar -->
                        <button type="submit" formaction="/cuadrado/edit" formmethod="get" name="id" value="<?= urlencode($cuadrado['id']) ?>">Editar</button>

                        <!-- Botón Eliminar -->
                        <input type="hidden" name="id" value="<?= htmlspecialchars($cuadrado['id']) ?>" />
                        <button type="submit" formaction="/cuadrado/destroy" formmethod="post" onclick="return confirm('¿Seguro que quieres eliminar este registro?')">Eliminar</button>
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
            ?>
        </div>
    </div>
    <link rel="stylesheet" href="/../cuadrado/public/assets/css/styles.css">
</body>
</html>