<?php

class Admin
{
    private int $adminId;
    private string $fullName;
    private string $phone;
    private string $email;
    private string $username;
    private string $password;
    private string $createdAt;

    public function __construct(
        int $adminId,
        string $fullName,
        string $phone,
        string $email,
        string $username,
        string $password,
        string $createdAt
    ) {
        $this->adminId = $adminId;
        $this->fullName = $fullName;
        $this->phone = $phone;
        $this->email = $email;
        $this->username = $username;
        $this->password = $password;
        $this->createdAt = $createdAt;
    }

    public function getAdminId()
    {
        return $this->adminId;
    }

    public function getFullName()
    {
        return $this->fullName;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function setFullName(string $fullName)
    {
        $this->fullName = $fullName;
    }

    public function setPhone(string $phone)
    {
        $this->phone = $phone;
    }

    public function setEmail(string $email)
    {
        $this->email = $email;
    }

    public function setUsername(string $username)
    {
        $this->username = $username;
    }

    public function setPassword(string $password)
    {
        $this->password = $password;
    }

    public function setCreatedAt(string $createdAt)
    {
        $this->createdAt = $createdAt;
    }
}

?>