<?php
require_once __DIR__ . "/Conexion.php";

class Usuario
{

    private $id;
    private $username;
    private $pass;     // hash bcrypt
    private $rol;
    private $perfil;

    /* -----------------------------------------------------------
       MÉTODOS DE CONSULTA
    -------------------------------------------------------------*/

    public function obtenerTodos()
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->query("SELECT * FROM usuarios");
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public function obtenerUsuarioById($id)
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    public function obtenerUsuarioByUsername($username)
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE username = :u LIMIT 1");
        $stmt->execute([':u' => $username]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    /* -----------------------------------------------------------
       CRUD
    -------------------------------------------------------------*/

    public function guardar()
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->prepare("
            INSERT INTO usuarios (username, pass, rol, perfil)
            VALUES (:username, :pass, :rol, :perfil)
        ");
        return $stmt->execute([
            ':username' => $this->username,
            ':pass'     => $this->pass,
            ':rol'      => $this->rol,
            ':perfil'   => $this->perfil
        ]);
    }

    public function editar()
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->prepare("
            UPDATE usuarios 
            SET username = :username,
                pass = :pass,
                rol = :rol,
                perfil = :perfil
            WHERE id = :id
        ");
        return $stmt->execute([
            ':username' => $this->username,
            ':pass'     => $this->pass,
            ':rol'      => $this->rol,
            ':perfil'   => $this->perfil,
            ':id'       => $this->id
        ]);
    }

    public function eliminar()
    {
        $db = (new Conexion())->getConexion();
        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $this->id]);
    }

    /* -----------------------------------------------------------
        PASSWORD HELPERS
    -------------------------------------------------------------*/

    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verificarPassword($passwordPlano)
    {
        return password_verify($passwordPlano, $this->pass);
    }

    /* -----------------------------------------------------------
       Getters y setters
    -------------------------------------------------------------*/

    public function getId()
    {
        return $this->id;
    }
    public function setId($id)
    {
        $this->id = $id;
    }

    public function getUsername()
    {
        return $this->username;
    }
    public function setUsername($username)
    {
        $this->username = $username;
    }

    public function getPass()
    {
        return $this->pass;
    }
    public function setPass($passHash)
    {
        $this->pass = $passHash;
    }

    public function getRol()
    {
        return $this->rol;
    }
    public function setRol($rol)
    {
        $this->rol = $rol;
    }

    public function getPerfil()
    {
        return $this->perfil;
    }
    public function setPerfil($perfil)
    {
        $this->perfil = $perfil;
    }
}
