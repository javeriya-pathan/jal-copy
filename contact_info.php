<?php
$u=$_GET["FullName"];
$e=$_GET["EmailAddress"];
$f=$_GET["Subject"];
$s=$_GET["Message"];
$connection=mysqli_connect('localhost','root','','jal');






$insert_query="INSERT INTO contact_info VALUES('$u','$e','$f','$s')";
$result=mysqli_query($connection,$insert_query);





$fetch_query="Select*from contact_info";
$result=mysqli_query($connection,$fetch_query);
echo "<h3>user Contact Details</h3>";
echo "<table border='1'>";
echo "<tr> <th>Username</th><th>email </th><th>message</th></tr><th>feedback</th></tr>";

while($row=mysqli_fetch_assoc($result)){
    echo"<tr>";
    echo"<td>".$row['FullName']."</td>";
     echo"<td>".$row['EmailAddress']."</td>";
      echo"<td>".$row['Subject']."</td>";
       echo"<td>".$row['Message']."</td>";
       
echo"</tr>";
}
echo "</table>"
?>