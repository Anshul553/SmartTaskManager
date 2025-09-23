<?php
$servername="localhost"; $username="root"; $password=""; $dbname="task_manager";
$conn=new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){die("Connection failed: ".$conn->connect_error);}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=intval($_POST['id']);
    $completed=isset($_POST['completed'])?intval($_POST['completed']):0;
    if(isset($_POST['title'])){
        $title=$_POST['title']; $due_date=$_POST['due_date']; $repeat_interval=$_POST['repeat_interval'];
        $priority=$_POST['priority'];
        $stmt=$conn->prepare("UPDATE tasks SET title=?,due_date=?,repeat_interval=?,priority=? WHERE id=?");
        $stmt->bind_param("ssssi",$title,$due_date,$repeat_interval,$priority,$id);
        $stmt->execute(); $stmt->close();
    }else{
        $stmt=$conn->prepare("UPDATE tasks SET completed=? WHERE id=?");
        $stmt->bind_param("ii",$completed,$id);
        $stmt->execute(); $stmt->close();
    }
}
$conn->close(); header("Location:index.php"); exit();
?>

