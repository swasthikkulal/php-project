<?php

class Delivery extends Main
{
    protected $id;

    public function __construct()
    {
        parent::__construct();
    }

    public function loginDelivery($email, $password)
    {
        try {
            $stmnt = $this->conn->prepare("SELECT * FROM delivery_person WHERE email = :email AND status = 'active'");
            $stmnt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmnt->execute();
            $res = $stmnt->fetch(PDO::FETCH_ASSOC);
            
            if ($res && password_verify($password, $res['password'])) {
                $_SESSION['delivery'] = $res['id'];
                $_SESSION['delivery_name'] = $res['name'];
                return true;
            } else {
                return false;
            }

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function getAssignedOrders($delivery_id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT o.*, u.name as customer_name, u.phone as customer_phone, u.address as customer_address 
                                        FROM orders o 
                                        JOIN users u ON o.user_id = u.id 
                                        WHERE o.delivery_person_id = :delivery_id 
                                        ORDER BY o.created_at DESC");
            $stmt->bindParam(":delivery_id", $delivery_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function updateOrderStatus($order_id, $status)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE orders SET delivery_status = :status WHERE id = :order_id");
            $stmt->bindParam(":status", $status, PDO::PARAM_STR);
            $stmt->bindParam(":order_id", $order_id, PDO::PARAM_INT);
            $stmt->execute();
            
            // Sync order_status with delivery_status
            if ($status == 'delivered') {
                $stmt2 = $this->conn->prepare("UPDATE orders SET order_status = 'delivered' WHERE id = :order_id");
                $stmt2->bindParam(":order_id", $order_id, PDO::PARAM_INT);
                $stmt2->execute();
            } elseif ($status == 'out_for_delivery') {
                $stmt2 = $this->conn->prepare("UPDATE orders SET order_status = 'shipped' WHERE id = :order_id");
                $stmt2->bindParam(":order_id", $order_id, PDO::PARAM_INT);
                $stmt2->execute();
            }
            
            $_SESSION['success_message'] = "Order status updated to $status";
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            $_SESSION['error_message'] = "Failed to update order status";
            return false;
        }
    }

    public function getOrderDetails($order_id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT o.*, u.name as customer_name, u.phone as customer_phone, u.address as customer_address 
                                        FROM orders o 
                                        JOIN users u ON o.user_id = u.id 
                                        WHERE o.id = :order_id");
            $stmt->bindParam(":order_id", $order_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    
    public function getOrderItems($order_id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT oi.*, p.name as product_name 
                                        FROM order_items oi 
                                        JOIN products p ON oi.product_id = p.id 
                                        WHERE oi.order_id = :order_id");
            $stmt->bindParam(":order_id", $order_id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
?>
