<?php
$servername = "localhost"; $username="root"; $password=""; $dbname="task_manager";
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){die("Connection failed: ".$conn->connect_error);}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title=$_POST['title'];
    $due_date=$_POST['due_date'];
    $repeat_interval=$_POST['repeat_interval'];
    $priority=$_POST['priority'];
    $stmt=$conn->prepare("INSERT INTO tasks(title,due_date,repeat_interval,priority) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$title,$due_date,$repeat_interval,$priority);
    $stmt->execute(); $stmt->close();
}
$conn->close(); header("Location:index.php"); exit();
?>



