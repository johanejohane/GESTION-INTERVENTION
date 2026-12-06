<?php
namespace App\Models;
use Flight;
use PDO;

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }
     public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($email,$password,$nom)
    {
        //verifie si l'email est deja utilisé
        $check = $this->getUserByEmail($email);
        if ($check) {
            return [
                'success' => false,
                'message' => 'Cette adresse email est déjà utilisée.'
            ];
        }
           // 2. Hasher le mot de passe
        $password = password_hash($password, PASSWORD_DEFAULT);
        //insrtion nouvelle utilisateur dans la base de données
        $stmt = $this->db->prepare("INSERT INTO users (nom,password,email) Values (:nom, :password, :email)");
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
    if ($stmt->execute()) {
        return [
            'success' => true,
            'id' => $this->db->lastInsertId()
        ];
    }
    return [
        'success' => false,
        'message' => "Erreur lors de la création du compte."
    ];
    }

    

   
}