<?php
require_once __DIR__ . '/../../config/Conexion.php';

class ProductoDAO{
    private PDO $con;

    public function __construct(){
        $this->con = Conexion::getConexion();
    }

    public function selectAll(string $param = ""): array
    {
        try {
            $sql = "SELECT *
                    FROM producto
                    WHERE nombre LIKE :b
                    ORDER BY created_at DESC";

            $stmt = $this->con->prepare($sql);
            $param = '%' . $param . '%';
            $stmt->bindValue(":b", $param, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en selectAll de ProductoDAO: " . $e->getMessage());
            return [];
        }
    }

        public function selectOne(int $id_producto): ?array
    {
        try {
            $sql = "SELECT * FROM producto WHERE id_producto = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(":id", $id_producto, PDO::PARAM_INT);
            $stmt->execute();

            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res !== false ? $res : null;
        } catch (PDOException $e) {
            error_log("Error en selectOne de ProductoDAO: " . $e->getMessage());
            return null;
        }
    }

    public function insert(Producto $producto): bool
    {
        try {
            $sql = "INSERT INTO producto (nombre, precio, stock, created_at)
                    VALUES (:nombre, :precio, :stock, NOW())";

            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(":nombre", $producto->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(":precio", $producto->getPrecio());
            $stmt->bindValue(":stock", $producto->getStock(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en insert de ProductoDAO: " . $e->getMessage());
            return false;
        }
    }

    public function update(Producto $producto): bool
    {
        try {
            $sql = "UPDATE producto SET
                        nombre = :nombre,
                        precio = :precio,
                        stock  = :stock
                    WHERE id_producto = :id";

            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(":nombre", $producto->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(":precio", $producto->getPrecio());
            $stmt->bindValue(":stock", $producto->getStock(), PDO::PARAM_INT);
            $stmt->bindValue(":id", $producto->getId_producto(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en update de ProductoDAO: " . $e->getMessage());
            return false;
        }
    }

    public function delete(int $id_producto): bool
    {
        try {
            $sql = "DELETE FROM producto WHERE id_producto = :id";
            $stmt = $this->con->prepare($sql);
            $stmt->bindValue(":id", $id_producto, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en delete de ProductoDAO: " . $e->getMessage());
            return false;
        }
    }

}