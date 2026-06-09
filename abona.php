<?php
session_start();

date_default_timezone_set('Africa/Dar_es_Salaam');

$conn = mysqli_connect("localhost","root","","visitor_system");

if(!$conn){
    die("Database connection failed");
}

/* ADD VISITOR */
if(isset($_POST['save'])){

    $fullname   = $_POST['fullname'];
    $phone      = $_POST['phone'];
    $visit_date = $_POST['visit_date'];
    $visit_time = $_POST['visit_time'];
    $purpose    = $_POST['purpose'];

    mysqli_query($conn,"
        INSERT INTO visitors(
            fullname,
            phone,
            purpose,
            visit_date,
            visit_time
        )
        VALUES(
            '$fullname',
            '$phone',
            '$purpose',
            '$visit_date',
            '$visit_time'
        )
    ");

    $_SESSION['success'] = "Visitor Saved Successfully";
}

/* DELETE VISITOR */
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM visitors
        WHERE id='$id'
    ");
}
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="utf-8">
<title>Visitor Management System</title>

<style>

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:20px;
}

.container{
    width:80%;
    margin:auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
    margin-bottom:20px;
}

h2{
    text-align:center;
    color:#0066cc;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:10px;
    box-sizing:border-box;
}

.button-row{
    display:flex;
    gap:10px;
    align-items:center;
}

button{
    background:#0066cc;
    color:white;
    border:none;
    padding:10px 20px;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:#004c99;
}

.success{
    background:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
    padding:12px;
    border-radius:5px;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:left;
}

table th{
    background:#0066cc;
    color:white;
}

.delete{
    color:red;
    text-decoration:none;
}

</style>

</head>
<body>

<div class="container">

<div class="card">

<h2>Visitor Management System</h2>

<?php
if(isset($_SESSION['success'])){
?>

<div class="success">
    <?php echo $_SESSION['success']; ?>
</div>
<?php
unset($_SESSION['success']);
}
?>

<form method="POST">

<input type="text"
name="fullname"
placeholder="Full Name"
required>

<input type="text"
name="phone"
placeholder="Phone Number"
required>

<input type="date"
name="visit_date"
required>

<input type="time"
name="visit_time"
value="<?php echo date('H:i'); ?>"
required>

<input type="text"
name="purpose"
placeholder="Purpose of Visit"
required>

<div class="button-row">

<button type="submit" name="save">
Save Visitor
</button>

<button type="button" onclick="toggleVisitors()">
View Visitors List
</button>

</div>

</form>

</div>

<div class="card" id="visitorsList" style="display:none;">

<h3>Visitors List</h3>

<table>

<tr>
<th>ID</th>
<th>Full Name</th>
<th>Phone</th>
<th>Date</th>
<th>Time</th>
<th>Purpose</th>
<th>Action</th>
</tr>

<?php

$result = mysqli_query($conn,"
SELECT * FROM visitors
ORDER BY id DESC
");

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['visit_date']; ?></td>
<td><?php echo $row['visit_time']; ?></td>
<td><?php echo $row['purpose']; ?></td>
<td>
<a class="delete"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete visitor?')">
Delete
</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

<script>

function toggleVisitors(){

    var list = document.getElementById("visitorsList");

    if(list.style.display === "none"){
        list.style.display = "block";
    }else{
        list.style.display = "none";
    }

}

console.log("Visitor Management System Ready");

</script>

</body>
</html>

