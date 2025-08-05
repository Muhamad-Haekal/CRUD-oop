<?php
include("clasess\user.php");
class auth extends user{
    public $name;
    public $username;
    public $password;
    public function register($name, $username, $password){
    $data = [
        'name' => $name,
        'username' => $username,
        'password' => $password
    ];
    return $this->create($data);
}
}

?>