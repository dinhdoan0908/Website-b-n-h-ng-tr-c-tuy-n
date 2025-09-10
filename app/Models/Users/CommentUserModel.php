<?php
class CommentUserModel
{
    public $db;
    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllComment()
    {
        // $sql = "SELECT product_comment.id, product_comment.product_id, product_comment.user_id, product_comment.comment, product_comment.created_at, products.name AS productsName FROM product_comment JOIN products ON products.id = product_comment.product_id;";
        $sql = "SELECT product_comment.id, product_comment.product_id, product_comment.user_id, product_comment.comment, product_comment.created_at, p.product_name, u.user_name
        FROM product_comment product_comment
        JOIN products p ON product_comment.product_id = p.id
        JOIN users u ON product_comment.user_id = u.id
 ";
        $query = $this->db->pdo->query($sql);
        $result = $query->fetchAll();
        return $result;
    }

    public function postCommentToDB()
    {
        $product_id = $_POST['product_id'];
        $user_id = $_POST['user_id'];
        $comment = $_POST['comment'];
        $now = date('Y-m-d H:i:s');
        $sql = "INSERT INTO `product_comment`(`product_id`, `user_id`, `comment`, `created_at`) VALUES (:product_id, :user_id, comment, created_at)";
        $stmt = $this->db->pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':product_id', $product_id);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':comment', $comment);
        $stmt->bindParam(':created_at', $now);

        if ($stmt->execute()) {
            $lastInsertId = $this->db->pdo->lastInsertId();
            return $lastInsertId;
        } else {
            return false;
        }
    }
}
