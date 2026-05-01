<?php
include_once 'dbConn.php';

class crud extends dbConn{


public function createUser($name,$email,$password){
$sql='INSERT INTO users(name,email,password) VALUES(?,?,?)';
$stmt=$this->getConn()->prepare($sql);
return $stmt->execute([$name,$email,$password]);
}

public function getUserEmail($email){
$sql='SELECT * FROM users where email=?';
$stmt=$this->getConn()->prepare($sql);
$stmt->execute([$email]);
return $stmt->fetch();
}

public function getUserById($id){
    $sql='SELECT * FROM users where id=?';
    $stmt=$this->getConn()->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch();
}

public function readUsers(){
$sql='SELECT * FROM users ';
$stmt=$this->getConn()->prepare($sql);
$stmt->execute();
return $stmt->fetchAll();
}

public function deleteUser($id){
$sql='DELETE FROM users  where id=?';
$stmt=$this->getConn()->prepare($sql);
 return $stmt->execute([$id]);
}

   public function updateUser($name,$email,$id)
    {

        $sql = 'UPDATE users 
            SET name = ?, email = ?
            WHERE id = ?';

        $stmt = $this->getConn()->prepare($sql);

        return $stmt->execute([$name, $email, $id]);
    }
}