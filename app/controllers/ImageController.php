<?php

namespace app\controllers;

use flight\Engine;
use app\models\ImageModel;
use Flight;

class ImageController {
    // ImageController implementation

    public function __construct() {
        // Constructor code here
    }

    

    public function listImages(){
    $imageModel = new ImageModel(Flight::db());
    $images = $imageModel->getAllImages();

    Flight::render('liste-images', ['images' => $images]);
    
    }

    public function deleteImage($id){
        $ImageModel = new ImageModel(Flight::db());
        $ImageModel->deleteImage($id);

        Flight::redirect('/liste-images'); 
    }

        public function updateImage($id){
        $model = new ImageModel(Flight::db());

        $current = $model->findById($id);

        $desce = trim($_POST['desce'] ?? $current['desce']);

        $path = $current['path'];

        // Si une nouvelle image est uploadée → on la remplace
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            $fileName =$_FILES['image']['name'];
            $newPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $newPath)) {
                $path = '/' . $newPath;  // chemin relatif pour la base
            }
        }

        $model->updateImage($id, $desce, $path);

        Flight::redirect('/liste-images');
    }

    public function formImage(){
    $desce = $_POST['desce'] ?? '';

    // Dossier où sauvegarder les images
    $uploadDir = 'assets/images/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Nom unique pour éviter les conflits
    $fileName = $_FILES['image']['name'];
    $path = $uploadDir . $fileName;                     // chemin complet
    $pathInDb = '/' . $path;                            // chemin à mettre en DB

    // Déplace le fichier
    move_uploaded_file($_FILES['image']['tmp_name'], $path);

    $ImageModel = new ImageModel(Flight::db());
    $ImageModel->InsertImage($desce, $pathInDb);

    Flight::redirect('/liste-images');
}
}
?>
