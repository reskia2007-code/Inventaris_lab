<?php require 'config.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
 $u=$conn->real_escape_string($_POST['username']);
 $q=$conn->query("SELECT * FROM users WHERE username='$u'");
 if($r=$q->fetch_assoc()){
  if(password_verify($_POST['password'],$r['password'])){
   $_SESSION['user_id']=$r['id']; $_SESSION['nama']=$r['nama']; $_SESSION['role']=$r['role'];
   header("Location: index.php"); exit;
  }
 } $err="Login gagal!";
}
?>
<h2>Login Inventaris Lab</h2>
<?php if(isset($err)) echo $err; ?>
<form method="POST">
<input name="username" value="admin"><br>
<input type="password" name="password" value="password"><br>
<button>LOGIN</button>
</form>