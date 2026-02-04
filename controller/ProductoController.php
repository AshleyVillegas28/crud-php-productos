<?php
require_once __DIR__ . '/../config/Config.php';
require_once __DIR__ . '/../config/Funciones.php';
require_once ROOT . '/model/dao/ProductoDAO.php';
require_once ROOT . '/model/dto/Producto.php';

class ProductoController{

    private $model;

    public function __construct()
    {
        $this->model = new ProductoDAO();
    }

    public function index()
    {
        $resultados = $this->model->selectAll('');
        $titulo = 'Lista de Productos';
        require_once ROOT . '/view/Producto/Producto.List.php';
    }

    public function search()
    {
        $parametro = htmlspecialchars($_POST['b'] ?? '');
        $resultados = $this->model->selectAll($parametro);
        $titulo = 'Lista de Productos';
        require_once VPRODUCTO . 'List.php';
    }

    public function delete()
    {
        $id_producto = htmlentities($_GET['id_producto'] ?? 0);
        $exito = $this->model->delete($id_producto);

        redirectWithMessage(
            $exito,
            'Producto eliminado correctamente',
            'Error al eliminar la producto',
            'index.php?c=producto&f=index'
        );
    }

    public function view_nuevo()
    {
        $titulo = 'Nueva PRODUCTO';
        require_once VPRODUCTO . 'Nuevo.php';
    }

    public function nuevo()
    {
        $pro = $this->populate($_POST);
        $exito = $this->model->insert($pro);

        if ($pro->precio <= 0 || $pro->stock < 0) {
            redirectWithMessage(false, '', 'Datos inválidos', 'index.php?c=producto&f=index');
            return;
        }

        redirectWithMessage(
            $exito,
            'Producto creado correctamente',
            'Error al crear la producto',
            'index.php?c=producto&f=index'
        );
    }

    public function view_edit()
    {
        $titulo = 'Editar PRODUCTO';

        $id = $_GET['id_producto'] ?? null;
        if ($id === null) {
            header("Location: index.php?c=producto&f=index");
            exit;
        }

        $producto = $this->model->selectOne((int)$id);

        if ($producto === null) {
            header("Location: index.php?c=producto&f=index");
            exit;
        }

        require_once VPRODUCTO . 'Edit.php';
    }


    public function edit()
    {
        $pro = $this->populate($_POST);
        $exito = $this->model->update($pro);

        if ($pro->precio <= 0 || $pro->stock < 0) {
            redirectWithMessage(false, '', 'Datos inválidos', 'index.php?c=producto&f=index');
            return;
        }

        redirectWithMessage(
            $exito,
            'Producto actualizado correctamente',
            'Error al actualizar la producto',
            'index.php?c=producto&f=index'
        );
    }


    public function populate(array $row): Producto
    {
        $producto = new Producto();
        $producto->setId_producto($row['id_producto'] ?? null);
        $producto->setNombre($row['nombre'] ?? null);
        $producto->setPrecio($row['precio'] ?? null);
        $producto->setStock($row['stock'] ?? null);
        $producto->setCreated_at($row['created_at'] ?? null);

        return $producto;
    }

}