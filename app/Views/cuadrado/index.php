<?php
/** @var array $cuadrado */
?>

<section>
  <h2>Lista de Cuadrados</h2>

  <a class="btn" href="/cuadrado/create">Nuevo Cuadrado</a>

  <?php if (empty($cuadrado)): ?>
    <p>No hay cuadrados registrados.</p>
  <?php else: ?>
    <table border="1" cellspacing="0" cellpadding="8">
      <thead>
        <tr>
          <th>ID</th>
          <th>Lado</th>
          <th>Área</th>
          <th>Perímetro</th>
          <th>Fecha</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cuadrado as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['id']) ?></td>
            <td><?= htmlspecialchars($item['lado']) ?></td>
            <td><?= htmlspecialchars($item['area']) ?></td>
            <td><?= htmlspecialchars($item['perimetro']) ?></td>
            <td><?= htmlspecialchars($item['fecha']) ?></td>
            <td>
              <a href="/cuadrado/show?id=<?= htmlspecialchars($item['id']) ?>">Ver</a> |
              <a href="/cuadrado/edit?id=<?= htmlspecialchars($item['id']) ?>">Editar</a> |
              <form method="post" action="/cuadrado/destroy" onsubmit="return confirm('¿Seguro que deseas eliminar este cuadrado?');">
                <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>" />
                <button type="submit">Eliminar</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
