<?php require_once HEADER; ?>

<div class="container mt-5 pt-5">
    <h2 class="mb-4 text-center"><?php echo $titulo ?></h2>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body">

                    <form action="index.php?c=producto&f=edit" method="POST" id="formProductoEdit">

                        <input type="hidden" name="id_producto" id="id_producto"
                            value="<?= htmlspecialchars($producto['id_producto']); ?>">

                        <div class="form-group">
                            <label for="nombre">Nombre</label>
                            <input type="text" name="nombre" id="nombre" class="form-control"
                                value="<?= htmlspecialchars($producto['nombre']); ?>" required>
                            <small id="errorNombre" class="text-danger"></small>
                        </div>

                        <div class="form-group">
                            <label for="precio">Precio</label>
                            <input type="number" step="0.01" name="precio" id="precio" class="form-control"
                                value="<?= htmlspecialchars($producto['precio']); ?>" required>
                            <small id="errorPrecio" class="text-danger"></small>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock</label>
                            <input type="number" name="stock" id="stock" class="form-control"
                                value="<?= htmlspecialchars($producto['stock']); ?>" required>
                            <small id="errorStock" class="text-danger"></small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-primary"
                                onclick="return confirm('¿Está seguro de modificar el Producto?');">
                                Guardar
                            </button>

                            <a href="index.php?c=producto&f=index" class="btn btn-secondary">
                                Cancelar
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once FOOTER; ?>