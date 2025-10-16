<?php
/** @var array $cuadrado */
/** @var string|null $error */
?>

<section>
  <h2>Editar Cuadrado</h2>

  <?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="form">
    
    <input type="hidden" name="id" value="<?= htmlspecialchars($cuadrado['id']) ?>" />

    <label>
      Lado
      <input type="number" name="lado" step="any" required
             value="<?= htmlspecialchars($cuadrado['lado']) ?>" />
    </label>

    <label>
      Área
      <input type="number" name="area" step="any" required
             value="<?= htmlspecialchars($cuadrado['area']) ?>" />
    </label>

    <label>
      Perímetro
      <input type="number" name="perimetro" step="any" required
             value="<?= htmlspecialchars($cuadrado['perimetro']) ?>" />
    </label>

    <label>
      Fecha
      <input type="date" name="fecha" required
             value="<?= htmlspecialchars($cuadrado['fecha']) ?>" />
    </label>

    <button type="submit" class="btn">Actualizar</button>
    <a class="btn secondary" href="/cuadrado/show?id=<?= htmlspecialchars($cuadrado['id']) ?>">Cancelar</a>
  </form>
</section>
