<?php

$host='db';
$user='root';
$pass='root';
$db='my_first_db';

$conn=@mysqli_connect($host,$user,$pass,$db);

?>

<!DOCTYPE html>
<html>
<head>
<title>Review & Rating</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{
width:500px;
margin:auto;
margin-top:50px;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0px 0px 10px lightgray;
}

h1{
text-align:center;
}

.status{
margin-bottom:15px;
padding:10px;
border-radius:5px;
background:#eeeeee;
}

input,select,textarea,button{
width:100%;
padding:10px;
margin-top:10px;
margin-bottom:15px;
box-sizing:border-box;
}

textarea{
height:100px;
resize:none;
}

.hasil{
margin-top:20px;
padding:15px;
background:#eeeeee;
border-radius:10px;
}

</style>

</head>

<body>

<div class="container">

<h1>Review & Rating</h1>

<div class="status">

<?php

if($conn){
echo "✅ Database berhasil terhubung";
}else{
echo "⚠ Database belum terhubung";
}

?>

</div>

<form method="POST">

<label>Judul</label>
<input type="text" name="judul" required>

<label>Kategori</label>
<select name="kategori">
<option>Film</option>
<option>Anime</option>
<option>Buku</option>
</select>

<label>Rating (1-10)</label>
<input type="number" name="rating" min="1" max="10" required>

<label>Review Singkat</label>
<textarea name="review" required></textarea>

<button type="submit">
Kirim Review
</button>

</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

$judul=$_POST['judul'];
$kategori=$_POST['kategori'];
$rating=$_POST['rating'];
$review=$_POST['review'];

echo "<div class='hasil'>";

echo "<h3>Hasil Review</h3>";

echo "Judul : <b>$judul</b><br>";
echo "Kategori : <b>$kategori</b><br>";
echo "Rating : <b>$rating/10</b><br><br>";

echo "<b>Review:</b><br>";
echo $review;

echo "</div>";

}

?>

</div>

</body>
</html>