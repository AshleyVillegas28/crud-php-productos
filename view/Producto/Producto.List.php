<?php require_once HEADER; ?>

<div class="container mt-5 pt-5">
    <h2><?php echo $titulo ?></h2>

    <div class="row mb-3">
        <div class="col-sm-6">
            <form action="index.php?c=producto&f=search" method="POST" class="form-inline">
                <input type="text" name="b" id="busqueda" class="form-control mr-2" placeholder="buscar…">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Buscar
                </button>
            </form>
        </div>

        <div class="col-sm-6 d-flex justify-content-end align-items-center">
            <a href="index.php?c=producto&f=view_nuevo" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered w-100">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Created_at</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody class="tabladatos">
                <?php if (!empty($resultados)): ?>
                <?php $contador = 1; ?>
                <?php foreach ($resultados as $fila): ?>
                <tr>
                    <td><?= $contador++; ?></td>
                    <td><?= htmlspecialchars($fila['nombre']); ?></td>
                    <td><?= htmlspecialchars($fila['precio']); ?></td>
                    <td><?= htmlspecialchars($fila['stock']); ?></td>
                    <td><?= htmlspecialchars($fila['created_at']); ?></td>
                    <td class="text-center">
                        <a class="btn btn-primary btn-sm"
                            href="index.php?c=producto&f=view_edit&id_producto=<?= $fila['id_producto']; ?>">
                            Editar
                        </a>
                        <a class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Está seguro de eliminar este producto?');"
                            href="index.php?c=producto&f=delete&id_producto=<?= $fila['id_producto']; ?>">
                            Eliminar
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Sin resultados</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<?php require_once FOOTER; ?>