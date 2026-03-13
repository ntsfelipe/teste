<?php include "../inc/dbinfo.inc"; ?>
<html>
<body>
<h1>User Registration</h1>

<?php

/* Connect to MariaDB */
$connection = mysqli_init();

mysqli_ssl_set($connection, NULL, NULL, NULL, NULL, NULL);

mysqli_real_connect(
    $connection,
    DB_SERVER,
    DB_USERNAME,
    DB_PASSWORD,
    DB_DATABASE,
    3306,
    NULL,
    MYSQLI_CLIENT_SSL
);


if (mysqli_connect_errno()) {
  echo "Failed to connect to MariaDB: " . mysqli_connect_error();
}

$database = mysqli_select_db($connection, DB_DATABASE);

/* Ensure that the USERS table exists */
VerifyUsersTable($connection, DB_DATABASE);

/* Read form inputs */
$user_name = htmlentities($_POST['NAME']);
$user_email = htmlentities($_POST['EMAIL']);
$user_age = htmlentities($_POST['AGE']);
$user_active = isset($_POST['IS_ACTIVE']) ? 1 : 0;

/* Insert data if fields are filled */
if (strlen($user_name) || strlen($user_email) || strlen($user_age)) {
  AddUser($connection, $user_name, $user_email, $user_age, $user_active);
}

?>

<!-- Input Form -->
<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
<table border="0">

<tr>
<td>Name</td>
<td>Email</td>
<td>Age</td>
<td>Active</td>
</tr>

<tr>

<td>
<input type="text" name="NAME" maxlength="100" size="30"/>
</td>

<td>
<input type="text" name="EMAIL" maxlength="255" size="40"/>
</td>

<td>
<input type="number" name="AGE" min="0"/>
</td>

<td>
<input type="checkbox" name="IS_ACTIVE"/>
</td>

<td>
<input type="submit" value="Add User"/>
</td>

</tr>

</table>
</form>

<!-- Display table data -->
<table border="1" cellpadding="2" cellspacing="2">

<tr>
<td>ID</td>
<td>Name</td>
<td>Email</td>
<td>Age</td>
<td>Active</td>
</tr>

<?php

$result = mysqli_query($connection, "SELECT * FROM USERS");

while($query_data = mysqli_fetch_row($result)) {
  echo "<tr>";
  echo "<td>", $query_data[0], "</td>",
       "<td>", $query_data[1], "</td>",
       "<td>", $query_data[2], "</td>",
       "<td>", $query_data[3], "</td>",
       "<td>", $query_data[4], "</td>";
  echo "</tr>";
}

?>

</table>

<?php

mysqli_free_result($result);
mysqli_close($connection);

?>

</body>
</html>

<?php

/* Insert a user */
function AddUser($connection, $name, $email, $age, $active) {

  $n = mysqli_real_escape_string($connection, $name);
  $e = mysqli_real_escape_string($connection, $email);
  $a = mysqli_real_escape_string($connection, $age);

  $query = "INSERT INTO USERS (NAME, EMAIL, AGE, IS_ACTIVE)
            VALUES ('$n','$e','$a','$active');";

  if(!mysqli_query($connection, $query)) {
    echo("<p>Error adding user data.</p>");
  }
}

/* Create table if it does not exist */
function VerifyUsersTable($connection, $dbName) {

  if(!TableExists("USERS", $connection, $dbName))
  {
     $query = "CREATE TABLE USERS (
         ID INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
         NAME VARCHAR(100),
         EMAIL VARCHAR(255),
         AGE INT,
         IS_ACTIVE BOOLEAN
       )";

     if(!mysqli_query($connection, $query)) {
       echo("<p>Error creating table.</p>");
     }
  }
}

/* Check if table exists */
function TableExists($tableName, $connection, $dbName) {

  $t = mysqli_real_escape_string($connection, $tableName);
  $d = mysqli_real_escape_string($connection, $dbName);

  $checktable = mysqli_query(
      $connection,
      "SELECT TABLE_NAME FROM information_schema.TABLES
       WHERE TABLE_NAME = '$t' AND TABLE_SCHEMA = '$d'"
  );

  if(mysqli_num_rows($checktable) > 0) return true;

  return false;
}
?>
