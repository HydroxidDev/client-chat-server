<?php
// classes.php - OOP classes for RELAY

// ============================================================
// CLASS: Utilisateur (a user account)
// ============================================================
class Utilisateur {

    public $id;
    public $prenom;
    public $nom;
    public $email;
    public $password;
    public $role;

    public function __construct($prenom, $nom, $email, $password) {
        $this->prenom   = $prenom;
        $this->nom      = $nom;
        $this->email    = $email;
        $this->password = password_hash($password, PASSWORD_DEFAULT);
        $this->role     = 'user';
    }

    // Save new user to DB
    public function save($conn) {
        $p  = mysqli_real_escape_string($conn, $this->prenom);
        $n  = mysqli_real_escape_string($conn, $this->nom);
        $e  = mysqli_real_escape_string($conn, $this->email);
        $pw = mysqli_real_escape_string($conn, $this->password);
        $r  = mysqli_real_escape_string($conn, $this->role);

        $sql = "INSERT INTO utilisateurs (prenom, nom, email, password, role)
                VALUES ('$p', '$n', '$e', '$pw', '$r')";
        mysqli_query($conn, $sql);
        $this->id = mysqli_insert_id($conn);
        return $this->id;
    }

    // Find user by email
    public static function findByEmail($conn, $email) {
        $e   = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT * FROM utilisateurs WHERE email = '$e' LIMIT 1";
        $res = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($res);
    }

    // Find user by id
    public static function findById($conn, $id) {
        $id  = (int)$id;
        $sql = "SELECT * FROM utilisateurs WHERE id = $id LIMIT 1";
        $res = mysqli_query($conn, $sql);
        return mysqli_fetch_assoc($res);
    }

    // Change password
    public static function changePassword($conn, $id, $newPassword) {
        $id   = (int)$id;
        $hash = mysqli_real_escape_string($conn, password_hash($newPassword, PASSWORD_DEFAULT));
        mysqli_query($conn, "UPDATE utilisateurs SET password = '$hash' WHERE id = $id");
    }

    // Delete user
    public static function delete($conn, $id) {
        $id = (int)$id;
        mysqli_query($conn, "DELETE FROM utilisateurs WHERE id = $id");
    }

    // Get initials from name, e.g. "Alice Dupont" -> "AD"
    public static function initials($prenom, $nom) {
        return strtoupper(mb_substr($prenom, 0, 1) . mb_substr($nom, 0, 1));
    }
}
