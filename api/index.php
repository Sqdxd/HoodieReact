<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD']==='OPTIONS') exit;
session_set_cookie_params(['samesite'=>'Lax']); session_start();
require __DIR__.'/db.php';
$path=trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/'); $path=preg_replace('#^api/?#','',$path); $method=$_SERVER['REQUEST_METHOD']; $data=body();
try {
 if ($path==='auth/register' && $method==='POST') { $name=trim($data['name']??'');$email=trim($data['email']??'');$pass=$data['password']??'';if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<6||($data['confirm']??'')!==$pass)json(['error'=>'Проверьте имя, email и пароль (от 6 символов)'],400);$q=db()->prepare('INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,?)');try{$q->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),'User']);}catch(PDOException $e){if($e->getCode()==='23000')json(['error'=>'Этот email уже зарегистрирован'],400);throw $e;}json(['message'=>'Аккаунт создан']); }
 if ($path==='auth/login' && $method==='POST') { $q=db()->prepare('SELECT id,name,email,role,password_hash FROM users WHERE email=?');$q->execute([trim($data['email']??'')]);$u=$q->fetch();if(!$u||!password_verify($data['password']??'',$u['password_hash']))json(['error'=>'Неверный email или пароль'],401);unset($u['password_hash']);$_SESSION['user']=$u;json(['user'=>$u]); }
 if ($path==='auth/logout' && $method==='POST') { session_destroy();json(['message'=>'Вы вышли']); }
 if ($path==='auth/me' && $method==='GET') json(['user'=>user()]);
 if ($path==='items' && $method==='GET') { $limit=max(1,min(20,(int)($_GET['limit']??20)));$q=db()->prepare('SELECT i.id,i.title,i.description FROM items i WHERE i.user_id=0 OR i.user_id IS NULL ORDER BY i.id DESC LIMIT ?');$q->bindValue(1,$limit,PDO::PARAM_INT);$q->execute();json(['items'=>$q->fetchAll()]); }
 if (preg_match('#^items/(\d+)$#',$path,$m) && $method==='GET') { $q=db()->prepare('SELECT id,title,description FROM items WHERE id=? AND (user_id=0 OR user_id IS NULL)');$q->execute([$m[1]]);$item=$q->fetch();if(!$item)json(['error'=>'Товар не найден'],404);json(['item'=>$item]); }
 if ($path==='contact' && $method==='POST') { $name=trim($data['name']??'');$email=trim($data['email']??'');$message=trim($data['message']??'');if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||$message==='')json(['error'=>'Заполните все поля корректно'],400);$q=db()->prepare('INSERT INTO contacts(name,email,message) VALUES(?,?,?)');$q->execute([$name,$email,$message]);json(['message'=>'Сообщение отправлено']); }
 if ($path==='admin/contacts' && $method==='GET') { $u=needLogin();if($u['role']!=='Admin')json(['error'=>'Доступ только для администратора'],403);$messages=db()->query('SELECT id,name,email,message,created_at FROM contacts ORDER BY id DESC')->fetchAll();json(['messages'=>$messages]); }
 if (str_starts_with($path,'cabinet/')) { $u=needLogin();$pdo=db();
   if($path==='cabinet/summary'&&$method==='GET'){$q=$pdo->prepare('SELECT COUNT(*) FROM items WHERE user_id=?');$q->execute([$u['id']]);json(['count'=>(int)$q->fetchColumn()]);}
   if($path==='cabinet/items'&&$method==='GET'){$q=$pdo->prepare('SELECT id,title,description FROM items WHERE user_id=? ORDER BY id DESC');$q->execute([$u['id']]);json(['items'=>$q->fetchAll()]);}
   if($path==='cabinet/items'&&$method==='POST'){[$title,$description]=itemFields($data);$q=$pdo->prepare('INSERT INTO items(user_id,title,description) VALUES(?,?,?)');$q->execute([$u['id'],$title,$description]);json(['id'=>$pdo->lastInsertId()]);}
   if(preg_match('#^cabinet/items/(\d+)$#',$path,$m)){ $id=(int)$m[1];if($method==='GET'){$q=$pdo->prepare('SELECT id,title,description FROM items WHERE id=? AND user_id=?');$q->execute([$id,$u['id']]);$item=$q->fetch();if(!$item)json(['error'=>'Запись не найдена'],404);json(['item'=>$item]);}if($method==='PUT'){[$title,$description]=itemFields($data);$q=$pdo->prepare('UPDATE items SET title=?,description=? WHERE id=? AND user_id=?');$q->execute([$title,$description,$id,$u['id']]);if(!$q->rowCount())json(['error'=>'Запись не найдена'],404);json(['message'=>'Сохранено']);}if($method==='DELETE'){$q=$pdo->prepare('DELETE FROM items WHERE id=? AND user_id=?');$q->execute([$id,$u['id']]);if(!$q->rowCount())json(['error'=>'Запись не найдена'],404);json(['message'=>'Удалено']);}}
   if($path==='cabinet/profile'&&$method==='GET'){$q=$pdo->prepare('SELECT name,email,created_at FROM users WHERE id=?');$q->execute([$u['id']]);json(['user'=>$q->fetch()]);}
   if($path==='cabinet/profile'&&$method==='PUT'){$name=trim($data['name']??'');$email=trim($data['email']??'');if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))json(['error'=>'Проверьте имя и email'],400);try{$q=$pdo->prepare('UPDATE users SET name=?,email=? WHERE id=?');$q->execute([$name,$email,$u['id']]);}catch(PDOException $e){if($e->getCode()==='23000')json(['error'=>'Email уже занят'],400);throw $e;}$_SESSION['user']['name']=$name;$_SESSION['user']['email']=$email;json(['message'=>'Профиль сохранён']);}
   if($path==='cabinet/change-password'&&$method==='POST'){$q=$pdo->prepare('SELECT password_hash FROM users WHERE id=?');$q->execute([$u['id']]);$hash=$q->fetchColumn();if(!password_verify($data['oldPassword']??'',$hash))json(['error'=>'Старый пароль неверный'],400);$new=$data['newPassword']??'';if(strlen($new)<6)json(['error'=>'Новый пароль должен быть не короче 6 символов'],400);$q=$pdo->prepare('UPDATE users SET password_hash=? WHERE id=?');$q->execute([password_hash($new,PASSWORD_DEFAULT),$u['id']]);json(['message'=>'Пароль изменён']);}
 }
 json(['error'=>'Маршрут не найден'],404);
} catch(Throwable $e){json(['error'=>'Ошибка сервера: '.$e->getMessage()],500);}
