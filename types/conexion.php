<?php

class Conexion
{

    private $conn;

    public function __construct()
    {
        $this->conn = new PDO("sqlite:" . __DIR__ . "/../database/db.sqlite");
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    public function getConexion()
    {
        return $this->conn;
    }
}
