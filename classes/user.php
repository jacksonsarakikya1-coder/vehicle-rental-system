<?php

abstract class User
{
    protected int $id;
    protected string $fullName;
    protected string $email;
    protected string $password;
    protected string $role;
    protected DateTime $created_at;

    public function __construct(int $id, string $fullName, string $email, string $password, string $role)
    {
        $this->id = $id;
        $this->fullName = $fullName;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->created_at = new DateTime();
    }

    abstract public function dashboard();

    public function getFullName()
    {
        return $this->fullName;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getCreatedAt()
    {
        return $this->created_at;
    }
}