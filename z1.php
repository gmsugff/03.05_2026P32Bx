<?php
class User {
    public $login;
    public $pass;
    public $email;

    public function __construct($login, $pass, $email) {
        $this->login = $login;
        $this->pass = $pass;
        $this->email = $email;
    }

    public function show() {
        echo "<div>";
        echo "Логин: " . htmlspecialchars($this->login) . "<br>";
        echo "Email: " . htmlspecialchars($this->email);
        echo "</div>";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['go'])) {
    $user = new User($_POST['login'], $_POST['pass'], $_POST['email']);
    $user->show();
}
?>

<form method="POST">
    <input type="text" name="login" required>
    <input type="password" name="pass" required>
    <input type="email" name="email" required>
    <button type="submit" name="go">OK</button>
</form>