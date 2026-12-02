<?php
session_start(); $host='localhost';$db='easy_employment';$dbuser='root';$dbpass='';
try{$pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$dbuser,$dbpass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}catch(PDOException $e){die('Database unavailable. Import database.sql and check config.php.');}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');} function auth(){if(empty($_SESSION['uid'])){header('Location: index.php');exit;}}
function me(){global $pdo;$s=$pdo->prepare('SELECT * FROM users WHERE id=?');$s->execute([$_SESSION['uid']]);return $s->fetch();}
function prof($u){$p=json_decode($u['profile']??'{}',true);return is_array($p)?$p:[];}
function flash($m){$_SESSION['flash']=$m;} function notice(){if(isset($_SESSION['flash'])){echo '<p class="notice">'.e($_SESSION['flash']).'</p>';unset($_SESSION['flash']);}}
function upload($key,$folder,$types){if(empty($_FILES[$key]['name']))return null;$f=$_FILES[$key];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));if($f['error']||!in_array($ext,$types)||$f['size']>5242880)throw new Exception('Upload error: allowed formats only, maximum 5 MB.');$dir=__DIR__.'/uploads/'.$folder;if(!is_dir($dir))mkdir($dir,0755,true);$n=bin2hex(random_bytes(12)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$n))throw new Exception('Unable to save upload.');return 'uploads/'.$folder.'/'.$n;}
