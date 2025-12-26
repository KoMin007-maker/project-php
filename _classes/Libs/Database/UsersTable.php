<?php 

namespace Libs\Database;

use PDOException;

class UsersTable
{
    private $db;

    public function __construct(MySQL $mysql)
    {
        $this->db = $mysql->connect();
    }

    public function all()
    {
        $statement = $this->db->query("SELECT clients.*, levels.name AS level FROM clients LEFT JOIN levels ON clients.role_id=levels.id");
        $statement->execute();
        return $statement->fetchAll();
    }

    public function suspend($id)
    {
        $statement = $this->db->prepare("UPDATE clients SET suspended=1 WHERE id=:id");
        $statement->execute(['id'=>$id]);
        return $statement->rowCount();
    }

    public function unsuspend($id)
    {
        $statement = $this->db->prepare("UPDATE clients SET suspended=0 WHERE id=:id");
        $statement->execute(["id"=>$id]);
        return $statement->rowCount();
    }

    public function changeRole($id, $role_id)
    {
        $statement = $this->db->prepare("UPDATE clients SET role_id=:role_id WHERE id=:id");
        $statement->execute(['role_id'=>$role_id, 'id'=>$id]);
        return $statement->rowCount();
    }

    public function ChangePhoto($id, $photo)
    {
        $statement = $this->db->prepare("UPDATE clients SET photo=:photo WHERE id=:id");
        $statement->execute(['photo'=>$photo, 'id'=>$id]);
        return $statement->rowCount();
    }

    public function find($email)
    {
        try{
            $statement = $this->db->prepare("SELECT * FROM clients WHERE email=:email");
            $statement->execute(['email'=>$email]);
            return $statement->fetch();
        } catch (PDOException $e){
            echo $e->getMessage();
            exit();
        }
    }

    public function delete($id)
    {
        $statement = $this->db->prepare("DELETE FROM clients WHERE id=:id");
        $statement->execute(['id'=>$id]);
        return $statement->rowCount();
    }

    public function insert($data)
    {
        try {
            $statement = $this->db->prepare("INSERT INTO clients (name,email,phone,password,address,created_at) VALUES(:name,:email,:phone,:password,:address,NOW())");
            $statement->execute($data);
            return $this->db->lastInsertId();
        } catch (PDOException $e){
            echo $e->getMessage();
            exit();
        }
    }
}

?>