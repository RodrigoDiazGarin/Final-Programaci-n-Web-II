<?php
require_once __DIR__ . '/../db/connection.php';

class Album
{
    private $id;
    private $title;
    private $release_date;
    private $cover_path;

    public function __construct($row = null)
    {
        if ($row) {
            $this->id           = $row['id'];
            $this->title        = $row['title'];
            $this->release_date = $row['release_date'];
            $this->cover_path   = $row['cover_path'];
        }
    }

    /* ============================================================
       GET ALL ALBUMS
    ============================================================ */
    public static function getAll()
    {
        $db = getDB();
        $result = $db->query("SELECT * FROM albums ORDER BY release_date DESC");

        $albums = [];
        while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
            $albums[] = new Album($row);
        }
        return $albums;
    }

    /* ============================================================
       GET BY ID
    ============================================================ */
    public static function getById($id)
    {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM albums WHERE id = :id LIMIT 1");
        $stmt->bindValue(":id", $id, SQLITE3_INTEGER);
        $res = $stmt->execute();
        $row = $res->fetchArray(SQLITE3_ASSOC);
        return $row ? new Album($row) : null;
    }

    /* ============================================================
       SAVE / CREATE OR UPDATE
    ============================================================ */
    public function save()
    {
        $db = getDB();

        if ($this->id) {
            return $this->update();
        }

        $stmt = $db->prepare("
            INSERT INTO albums (title, release_date, cover_path)
            VALUES (:title, :release_date, :cover_path)
        ");
        $stmt->bindValue(":title", $this->title, SQLITE3_TEXT);
        $stmt->bindValue(":release_date", $this->release_date, SQLITE3_TEXT);
        $stmt->bindValue(":cover_path", $this->cover_path, SQLITE3_TEXT);

        return $stmt->execute() !== false;
    }

    /* ============================================================
       UPDATE
    ============================================================ */
    public function update()
    {
        if (!$this->id) return false;

        $db = getDB();

        if ($this->cover_path) {
            $sql = "UPDATE albums SET title = :title, release_date = :release_date, cover_path = :cover_path WHERE id = :id";
        } else {
            $sql = "UPDATE albums SET title = :title, release_date = :release_date WHERE id = :id";
        }

        $stmt = $db->prepare($sql);
        $stmt->bindValue(":title", $this->title, SQLITE3_TEXT);
        $stmt->bindValue(":release_date", $this->release_date, SQLITE3_TEXT);
        $stmt->bindValue(":id", $this->id, SQLITE3_INTEGER);
        if ($this->cover_path) $stmt->bindValue(":cover_path", $this->cover_path, SQLITE3_TEXT);

        return $stmt->execute() !== false;
    }

    /* ============================================================
       DELETE
    ============================================================ */
    public function delete()
    {
        if (!$this->id) return false;

        $db = getDB();
        $stmt = $db->prepare("DELETE FROM albums WHERE id = :id");
        $stmt->bindValue(":id", $this->id, SQLITE3_INTEGER);
        return $stmt->execute() !== false;
    }

    /* ============================================================
       GETTERS / SETTERS
    ============================================================ */
    public function getId()
    {
        return $this->id;
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function getReleaseDate()
    {
        return $this->release_date;
    }
    public function getCoverPath()
    {
        return $this->cover_path;
    }

    public function setId($id)
    {
        $this->id = $id;
    }
    public function setTitle($title)
    {
        $this->title = $title;
    }
    public function setReleaseDate($date)
    {
        $this->release_date = $date;
    }
    public function setCoverPath($path)
    {
        $this->cover_path = $path;
    }
}
