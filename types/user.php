<?php
require_once __DIR__ . "/../db/connection.php";

class User
{

    private $id;
    private $name;
    private $email;
    private $password_hash;
    private $role;
    private $created_at;

    public function __construct($row = null)
    {
        if ($row) {
            $this->id            = $row["id"];
            $this->name          = $row["name"];
            $this->email         = $row["email"];
            $this->password_hash = $row["password_hash"];
            $this->role          = $row["role"];
            $this->created_at    = $row["created_at"];
        }
    }

    /* ============================================================
       FIND BY EMAIL
    ============================================================ */
    public function getByEmail($email)
    {
        $db = getDB();

        $stmt = $db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->bindValue(":email", $email, SQLITE3_TEXT);

        $result = $stmt->execute();
        $row = $result->fetchArray(SQLITE3_ASSOC);

        if ($row) {
            return new User($row);
        }

        return null;
    }

    /* ============================================================
       CREATE NEW USER
    ============================================================ */
    public function create($name, $email, $password_plain, $role = "user")
    {
        $db = getDB();

        $password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

        $stmt = $db->prepare("
            INSERT INTO users (name, email, password_hash, role, created_at)
            VALUES (:name, :email, :password_hash, :role, :created_at)
        ");

        $stmt->bindValue(":name", $name, SQLITE3_TEXT);
        $stmt->bindValue(":email", $email, SQLITE3_TEXT);
        $stmt->bindValue(":password_hash", $password_hash, SQLITE3_TEXT);
        $stmt->bindValue(":role", $role, SQLITE3_TEXT);
        $stmt->bindValue(":created_at", date("Y-m-d H:i:s"), SQLITE3_TEXT);

        return $stmt->execute();
    }

    /* ============================================================
       PASSWORD VERIFY
    ============================================================ */
    public function verifyPassword($plain)
    {
        return password_verify($plain, $this->password_hash);
    }

    /* ============================================================
       UPDATE USERS
    ============================================================ */
    public function updateName($id, $newName)
    {
        $db = getDB();

        $sql = "UPDATE users SET name = :name WHERE id = :id";
        $stmt = $db->prepare($sql);

        $stmt->bindValue(":name", $newName, SQLITE3_TEXT);
        $stmt->bindValue(":id", $id, SQLITE3_INTEGER);

        return $stmt->execute() !== false;
    }

    /* ============================================================
       GETTERS
    ============================================================ */
    public function getId()
    {
        return $this->id;
    }
    public function getName()
    {
        return $this->name;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getRole()
    {
        return $this->role;
    }
    public function getPasswordHash()
    {
        return $this->password_hash;
    }
}
