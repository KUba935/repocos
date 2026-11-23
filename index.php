<?php
abstract class Database implements Sql{

    abstract public function tryToConnect();

    abstract public function createDatabase();

    abstract public function createTable();

    abstract public function 

}

interface Sql{
    public function findAll();
    public function find();
    public function readOne();
    public function readFirstTen();
}

class Mysqldb extends Database{
    public $database;
}
?>
