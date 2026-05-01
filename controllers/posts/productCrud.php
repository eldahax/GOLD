<?php
include_once __DIR__ . '../../dbConn.php';

class productCrud extends dbConn{

public function createPost($title,$description,$price,$file){
$sql='INSERT INTO posts(title,description,price,image_url) VALUES (?,?,?,?)';
$stmt=$this->getConn()->prepare($sql);
 return $stmt->execute([$title,$description,$price,$file]);
}

public function read(){
    $sql='SELECT * FROM posts';
    $stmt=$this->getConn()->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

public function delete($id){
    $sql='DELETE FROM posts where product_id=?';
    $stmt=$this->getConn()->prepare($sql);
    return $stmt->execute([$id]);
}

public function getProduct($id){
    $sql='SELECT * FROM posts where product_id=?';
    $stmt=$this->getConn()->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

public function updatePost($title,$description,$price,$id){
    $sql='UPDATE posts
    SET
    title=?,
    description=?,
    price=?
    where product_id=? ';
    $stmt=$this->getConn()->prepare($sql);
   return $stmt->execute([$title,$description,$price,$id]);
   }
}
?>