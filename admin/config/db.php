<?php
class Db
{
    public $conn;

    public function __construct($dsn, $username, $pass)
    {
        try {
            $this->conn = new PDO($dsn, $username, $pass);
            // Error Mode
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Default Fetch Mode
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $th) {
            die('Error! ' . $th->getMessage());
        }
    }
}

$dbh = new Db('mysql:host=localhost;dbname=institute_db', 'root', '');


