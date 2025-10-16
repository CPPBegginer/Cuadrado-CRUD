<?php
/** @var array $cuadrado */
?>

<section>
  <h2>Detalles del Cuadrado #<?= htmlspecialchars($cuadrado['id']) ?></h2>

  <dl>
    <dt>Lado</dt>
    <dd><?= htmlspecialchars($cuadrado['lado']) ?></dd>

    <dt>Área</dt>
    <dd><?= htmlspecialchars($cuadrado['area']) ?></dd>

    <dt>Perímetro</dt>
    <dd><?= htmlspecialchars($cuadrado['perimetro']) ?></dd>

    <dt>Fecha</dt>
    <dd><?= htmlspecialchars($cuadrado['fecha']) ?></dd>
  </dl>

  <a class="btn" href="/cuadrado/edit?id=<?= htmlspecialchars($cuadrado['id']) ?>">Editar</a>
  <a class="btn secondary" href="/cuadrado">Volver al listado</a>

  <form method="post" action="/cuadrado/destroy" onsubmit="return confirm('¿Seguro que deseas eliminar este cuadrado?');">
    <input type="hidden" name="id" value="<?= htmlspecialchars($cuadrado['id']) ?>" />
    <button type="submit" class="btn danger">Eliminar</button>
  </form>
</section>
