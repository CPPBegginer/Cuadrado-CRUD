<?php /** @var string|null $error */ ?>
<section>
  <h2>Nuevo Cuadrado</h2>

  <?php if (!empty($error)): ?>
    <div class="alert"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="form">

    <label>
      Lado
      <input type="number" name="lado" step="any" required maxlength="120" />
    </label>

    <label>
      Área
      <input type="number" name="area" step="any" required />
    </label>

    <label>
      Perímetro
      <input type="number" name="perimetro" step="any" required />
    </label>

    <label>
      Fecha
      <input type="date" name="fecha" required />
    </label>

    <button type="submit" class="btn" id="saveBtn" >Guardar</button>
    <a class="btn secondary" onclick="window.location.href='/../cuadrado/app/Views/layout.php'">Cancelar</a>
  </form>
  <link rel="stylesheet" href="/../cuadrado/public/assets/css/create-style.css">
</section>
