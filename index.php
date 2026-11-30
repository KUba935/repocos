<?php
abstract class Database implements Sql{

    protected $connection;

public function connect(){
    $this->connection = mysqli_connect("localhost", "root", "xd");
    return $this->connection;
}
    abstract public function createDatabase($name);

    abstract public function createTable($sql);

    abstract public function readTable($table);

    abstract public function updateTable($sql, $id);

    abstract public function deleteTable($id);
}

interface Sql{
    public function findAll($id);
    public function find($id);
    public function readOne($id);
    public function readFirstTen($id);
}

class Mysqldb extends Database implements Sql{

    public function createDatabase($name){
        return mysqli_query($this->connection, "CREATE DATABASE IF NOT EXISTS $name");
    }

    public function createTable($sql){
        return mysqli_query($this->connection, $sql);
    }

    public function readTable($table){
        return mysqli_query($this->connection, "SELECT * FROM $table");
    }

    public function updateTable($sql, $id){
        $xd = mysqli_query($this->connection, $sql);
    }

    public function findAll($table, $id){
        
    }
}
?>
