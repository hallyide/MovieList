<?php

namespace app\models;

use flight\Engine;
use PDO;

class ImageModel{
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getAllImages(){
        $stmt = $this->db->query("SELECT * FROM image");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function InsertImage($desce, $path){
        $stmt = $this->db->prepare("INSERT INTO image (desce, path) VALUES (:desce, :path)");
        $stmt->bindParam(':desce', $desce);
        $stmt->bindParam(':path', $path);
        return $stmt->execute();
    }

    public function deleteImage($id){
        $stmt = $this->db->prepare("DELETE FROM image WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateImage($id, $desce, $path){
        $stmt = $this->db->prepare("UPDATE image SET desce = :desce, path = :path WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':desce', $desce);
        $stmt->bindParam(':path', $path);
        return $stmt->execute();
    }


    public function findById($id){
        $stmt = $this->db->prepare("SELECT * FROM image WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>