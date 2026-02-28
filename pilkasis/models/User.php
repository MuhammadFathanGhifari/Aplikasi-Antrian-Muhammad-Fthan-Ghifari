<?php
abstract class User
{
    protected $id;
    protected $username;
    protected $password;
    protected $role;

    public function __construct($id, $username, $password, $role)
    {
        $this->id = $id;
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }

    abstract public function login($username, $password);

    // getters and setters
    public function getId() { return $this->id; }
    public function getUsername() { return $this->username; }
    public function getRole() { return $this->role; }
}
