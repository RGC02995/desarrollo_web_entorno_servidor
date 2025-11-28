<?php
require_once "conexion.php";

class PedidoDAO
{

    public static function crearPedidoConLineas($id_usuario, $lineas)
    {
        // $lineas = array of arrays: [ ['id_producto'=>X,'cantidad'=>N,'precio_unitario'=>P], ... ]
        $conexion = Conexion::conectar();
        try {
            $conexion->beginTransaction();

            // calcular total
            $total = 0;
            foreach ($lineas as $l) {
                $total += $l['cantidad'] * $l['precio_unitario'];
            }

            // insertar pedido
            $sql = "INSERT INTO pedido (id_usuario, fecha, total) VALUES (:id_usuario, NOW(), :total)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':id_usuario' => $id_usuario,
                ':total' => $total
            ]);
            $id_pedido = $conexion->lastInsertId();

            // insertar lineas y actualizar stock
            $sqlLinea = "INSERT INTO linea_pedido (id_pedido, id_producto, cantidad, precio_unitario)
                         VALUES (:id_pedido, :id_producto, :cantidad, :precio_unitario)";
            $stmtLinea = $conexion->prepare($sqlLinea);

            $sqlUpdateStock = "UPDATE producto SET stock = stock - :cantidad WHERE id_producto = :id_producto AND stock >= :cantidad";
            $stmtStock = $conexion->prepare($sqlUpdateStock);

            foreach ($lineas as $l) {
                // insertar linea
                $stmtLinea->execute([
                    ':id_pedido' => $id_pedido,
                    ':id_producto' => $l['id_producto'],
                    ':cantidad' => $l['cantidad'],
                    ':precio_unitario' => $l['precio_unitario']
                ]);
                // actualizar stock (asegurando stock suficiente)
                $stmtStock->execute([
                    ':cantidad' => $l['cantidad'],
                    ':id_producto' => $l['id_producto']
                ]);
                if ($stmtStock->rowCount() === 0) {
                    // stock insuficiente -> rollback
                    throw new Exception("Stock insuficiente para el producto ID " . $l['id_producto']);
                }
            }

            $conexion->commit();
            return $id_pedido;

        } catch (Exception $e) {
            $conexion->rollBack();
            throw $e;
        }
    }

    public static function obtenerPedidoConLineas($id_pedido)
    {
        $conexion = Conexion::conectar();
        $sql = "SELECT p.*, u.nombre AS cliente_nombre, u.email
                FROM pedido p
                JOIN usuario u ON u.id_usuario = p.id_usuario
                WHERE p.id_pedido = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $id_pedido]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($pedido) {
            $sql2 = "SELECT lp.*, pr.nombre AS producto_nombre
                     FROM linea_pedido lp
                     JOIN producto pr ON pr.id_producto = lp.id_producto
                     WHERE lp.id_pedido = :id";
            $stmt2 = $conexion->prepare($sql2);
            $stmt2->execute([':id' => $id_pedido]);
            $pedido['lineas'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        }

        return $pedido;
    }
}
