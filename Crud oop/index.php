<?php
// include("clasess/user.php");
include("clasess/auth.php");

$db = new DB("localhost", "root", "", "authoop58");

$user = new Auth("localhost", "root", "", "authoop58");
var_dump($user->getAll());
// var_dump($user->getById(5));
// $user->delete(5);
$user->delete(1);

// $user->update(2,[
//     'name' => 'muuuu'
// ]);

// $user->register('Haekal', 'muhh', '150609');

// $user->create([
//     'name' => 'Rangga',
//     'username' => 'abu',
//     'password' => '101010'
// ]);

?>