<?php
class Db {
    public static function connect($host, $user, $pass, $dbname) {
        $mysqli = new mysqli($host, $user, $pass, $dbname);
        if ($mysqli->connect_error) die($mysqli->connect_error);
        return $mysqli;
    }
}

class User {
    public $login;
    public $pass;
    public $email;

    public function __construct($login, $pass, $email) {
        $this->login = $login;
        $this->pass = $pass;
        $this->email = $email;
    }

    public function toDb($db) {
        $stmt = $db->prepare("INSERT INTO Users (login, pass, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $this->login, $this->pass, $this->email);
        $stmt->execute();
        $stmt->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['go'])) {
    $db = Db::connect('localhost', 'root', '', 'test_db');
    $user = new User($_POST['login'], $_POST['pass'], $_POST['email']);
    $user->toDb($db);
}
?>

<form method="POST">
    <input type="text" name="login" required>
    <input type="password" name="pass" required>
    <input type="email" name="email" required>
    <button type="submit" name="go">Save to DB</button>
</form>