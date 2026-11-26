<?php
abstract class Database implements Sql{

    protected $connection;

public function connect(){
    $this->connection = mysqli_connect("localhost", "root", "xd")
    return $this->connection;
}

    abstract public function tryToConnect();

    abstract public function createDatabase();

    abstract public function createTable();

    abstract public function readDatabase();

    abstract public function updateDatabase();

    abstract public function deleteDatabse($id);
}

interface Sql{
    public function findAll($id);
    public function find($id);
    public function readOne($id);
    public function readFirstTen($id);
}

class Mysqldb extends Database{
    public $database;

    public function createDatabase(){
        $name

        return mysqli_query($this->connection, $name)
    }

    public function createaTable(){

    }

    public function readDatabase(){

    }

    public function updateDatabase(){

    }

    public function deleteDatabase(){

    }

    public function findAll($table){
        
    }
}
?>
