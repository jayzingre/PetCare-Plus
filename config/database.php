<?php
$host='localhost'; $user='root'; $pass=''; $db='petcare_plus';
try{
 $pdo=new PDO("mysql:host=$host;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
 $pdo->exec("USE `$db`");
}catch(Exception $e){die('Database connection failed. Start MySQL in XAMPP.');}
function db(){global $pdo;return $pdo;}

/* Ensure the shop catalog exists on older installations too. */
try{
 $pdo->exec("CREATE TABLE IF NOT EXISTS products(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(150),category VARCHAR(60),price DECIMAL(10,2),stock INT DEFAULT 20,description TEXT,image VARCHAR(500),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
 $pc=(int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
 if($pc===0){
  $items=[
   ['Premium Dog Food','Food',899,25,'Balanced daily nutrition for adult dogs.','assets/shop/prod-1.jpg'],
   ['Interactive Chew Toy','Toys',349,40,'Durable enrichment toy for playful pets.','assets/shop/prod-2.jpg'],
   ['Pet Grooming Kit','Grooming',699,18,'Brush, nail tool and grooming essentials.','assets/shop/prod-3.jpg'],
   ['Adjustable Pet Collar','Accessories',299,35,'Comfortable adjustable collar for everyday walks.','assets/shop/prod-4.jpg'],
   ['Dental Care Pack','Care',449,22,'Everyday oral-care essentials for pets.','assets/shop/prod-5.jpg'],
   ['Soft Pet Bed','Accessories',1299,12,'Comfortable washable bed for restful naps.','assets/shop/prod-6.jpg']
  ];
  $ins=$pdo->prepare('INSERT INTO products(name,category,price,stock,description,image) VALUES(?,?,?,?,?,?)');
  foreach($items as $it) $ins->execute($it);
 }
}catch(Exception $e){}

/* Small automatic migrations so an existing internship database upgrades without deleting data. */
try{
 $cols=$pdo->query("SHOW COLUMNS FROM veterinarians")->fetchAll(PDO::FETCH_COLUMN);
 if(!in_array('city',$cols,true)) $pdo->exec("ALTER TABLE veterinarians ADD city VARCHAR(80) DEFAULT 'Nagpur'");
 if(!in_array('area',$cols,true)) $pdo->exec("ALTER TABLE veterinarians ADD area VARCHAR(120) DEFAULT ''");
 if(!in_array('lat',$cols,true)) $pdo->exec("ALTER TABLE veterinarians ADD lat DECIMAL(10,7) NULL");
 if(!in_array('lng',$cols,true)) $pdo->exec("ALTER TABLE veterinarians ADD lng DECIMAL(10,7) NULL");
 if(!in_array('image',$cols,true)) $pdo->exec("ALTER TABLE veterinarians ADD image VARCHAR(500) NULL");

 $pdo->exec("UPDATE veterinarians SET city='Nagpur',area='Central Nagpur',lat=21.1458,lng=79.0882,image='https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=90' WHERE id=1 AND (lat IS NULL OR lat=0)");
 $pdo->exec("UPDATE veterinarians SET image='https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=90' WHERE id=2 AND (image IS NULL OR image='')");

 $seed=[
  [2,'Dr. Sarah','Happy Paws Veterinary Clinic','General Veterinary',8,600,'Both','Preventive care, vaccinations and general pet wellness.','Central Nagpur',21.1458,79.0882,'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=900&q=90'],
  [null,'Dr. Aarav Mehta','PetWell Animal Hospital','Veterinary Medicine',11,750,'Both','Experienced in preventive medicine, diagnostics and long-term pet wellness.','Dharampeth',21.1411,79.0736,'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=900&q=90'],
  [null,'Dr. Riya Kulkarni','Paws & Care Clinic','Surgery & General Care',9,800,'Both','Compassionate consultations, minor procedures and post-treatment care.','Sadar',21.1547,79.0807,'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=900&q=90'],
  [null,'Dr. Kabir Shah','Happy Tails Pet Hospital','Dermatology & Wellness',7,650,'Online','Skin, allergy, nutrition and everyday wellness support for dogs and cats.','Manish Nagar',21.1158,79.0786,'https://images.unsplash.com/photo-1580281657527-47f249e8f1df?auto=format&fit=crop&w=900&q=90'],
  [null,'Dr. Neha Joshi','Companion Vet Centre','Pet Dentistry & Care',10,700,'Both','Dental checks, vaccinations, nutrition and routine preventive care.','Wardha Road',21.1077,79.0815,'https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&w=900&q=90'],
  [null,'Dr. Vikram Patil','Green Paws Animal Care','Emergency & General Care',12,900,'Both','General and urgent pet care with a focus on clear treatment plans.','Trimurti Nagar',21.1317,79.0617,'https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=900&q=90']
 ];
 foreach($seed as $i=>$s){
   if($i===0) continue;
   $check=$pdo->prepare("SELECT id FROM veterinarians WHERE clinic=? LIMIT 1");$check->execute([$s[2]]);
   if(!$check->fetch()){
     $pdo->prepare("INSERT INTO veterinarians(user_id,clinic,specialization,experience,fee,consultation,bio,city,area,lat,lng,image) VALUES(?,?,?,?,?,?,?,?,?,?,?,?)")
       ->execute([$s[0],$s[2],$s[3],$s[4],$s[5],$s[6],$s[7],'Nagpur',$s[8],$s[9],$s[10],$s[11]]);
   }
 }
 $vets=$pdo->query("SELECT id FROM veterinarians ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
 foreach($vets as $vid){
   $times=[['10:00:00','10:30:00'],['12:00:00','12:30:00'],['16:00:00','16:30:00'],['18:00:00','18:30:00']];
   for($d=1;$d<=7;$d++) foreach($times as $tm){
    $q=$pdo->prepare("SELECT id FROM vet_slots WHERE vet_id=? AND date=DATE_ADD(CURDATE(),INTERVAL ? DAY) AND start_time=? LIMIT 1");
    $q->execute([$vid,$d,$tm[0]]);
    if(!$q->fetch()) $pdo->prepare("INSERT INTO vet_slots(vet_id,date,start_time,end_time,is_booked) VALUES(?,DATE_ADD(CURDATE(),INTERVAL ? DAY),?,?,0)")->execute([$vid,$d,$tm[0],$tm[1]]);
   }
 }
}catch(Exception $e){ /* Existing installations can still run if migration is partially unavailable. */ }
?>
