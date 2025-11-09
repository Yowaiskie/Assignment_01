<?php
$msg = '';
$id = "";
$fname = "";
$mname = "";
$lname = "";
$address = "";
$contact = "";
$email = "";
$birthday = "";
$gender = "";
$civil = "";

include('config.php');

// Success Messages
if (isset($_GET['saved'])) {
  $msg = '<div class="alert success">✅ Record Successfully Saved!</div>';
}
if (isset($_GET['updated'])) {
  $msg = '<div class="alert success">✅ Record Successfully Updated!</div>';
}

// SAVE / UPDATE
if (isset($_POST['btnSave'])) {
  $id       = trim($_POST['record_id']);
  $fname    = trim($_POST['txtFname']);
  $mname    = trim($_POST['txtMname']);
  $lname    = trim($_POST['txtLname']);
  $address  = trim($_POST['txtAddress']);
  $contact  = trim($_POST['txtContact']);
  $email    = trim($_POST['txtEmail']);
  $birthday = trim($_POST['txtBirthday']);
  $gender   = trim($_POST['txtGender']);
  $civil    = trim($_POST['txtCivil']);

  // Contact number validation
  if (!preg_match('/^09[0-9]{9}$/', $contact)) {
    $msg = '<div class="alert" style="background:#f8d7da;color:#721c24;">❌ Invalid Contact Number. Must be 11 digits and start with 09.</div>';
  } else {
    // Duplicate check
    $checkSql = "SELECT * FROM pageone
                 WHERE pds_fname='$fname'
                   AND pds_mname='$mname'
                   AND pds_lname='$lname'
                   AND pds_id != '$id'";
    $check = $conn->query($checkSql);

    if ($check && $check->num_rows > 0) {
      $msg = '<div class="alert" style="background:#f8d7da;color:#721c24;">❌ Record already exists!</div>';
    } else {
      if ($id != "") {
        // Update
        $sql = "UPDATE pageone SET
                  pds_fname='$fname',
                  pds_mname='$mname',
                  pds_lname='$lname',
                  pds_address='$address',
                  pds_contact='$contact',
                  pds_email='$email',
                  pds_birthday='$birthday',
                  pds_gender='$gender',
                  pds_civilstatus='$civil'
                WHERE pds_id=$id";
        if ($conn->query($sql)) {
          header("Location: Assignment_01.php?updated=1");
          exit;
        } else {
          echo $conn->error;
        }
      } else {
        // Insert
        $sql = "INSERT INTO pageone
                (pds_fname, pds_mname, pds_lname, pds_address, pds_contact, pds_email, pds_birthday, pds_gender, pds_civilstatus)
                VALUES ('$fname','$mname','$lname','$address','$contact','$email','$birthday','$gender','$civil')";
        if ($conn->query($sql)) {
          header("Location: Assignment_01.php?saved=1");
          exit;
        } else {
          echo $conn->error;
        }
      }
    }
  }
}

// Fetch Data for Editing
if (isset($_GET['token'])) {
  $token = $_GET['token'];
  $sql = "SELECT * FROM pageone WHERE pds_id=$token";
  if ($rs = $conn->query($sql)) {
    if ($rs->num_rows > 0) {
      $row = $rs->fetch_assoc();
      $fname    = $row['pds_fname'];
      $mname    = $row['pds_mname'];
      $lname    = $row['pds_lname'];
      $address  = $row['pds_address'];
      $contact  = $row['pds_contact'];
      $email    = $row['pds_email'];
      $birthday = $row['pds_birthday'];
      $gender   = $row['pds_gender'];
      $civil    = $row['pds_civilstatus'];
      $id       = $row['pds_id'];
    }
  } else {
    echo $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Assignment_01</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f4f9;
  margin: 0;
  padding: 0;
}
.container {
  width: 90%;
  margin: 30px auto;
  background: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
}
legend {
  font-size: 20px;
  font-weight: bold;
  margin-bottom: 10px;
}
.alert {
  padding: 10px;
  margin-bottom: 15px;
  border-radius: 6px;
}
.success { background: #d4edda; color: #155724; }
form .row {
  display: flex;
  gap: 10px;
  margin-bottom: 10px;
}
form .col {
  flex: 1;
  display: flex;
  flex-direction: column;
}
label { font-weight: bold; margin-bottom: 5px; }
input[type="text"], input[type="email"], input[type="date"], select {
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
}
input[type="submit"] {
  background: #007bff;
  color: #fff;
  padding: 8px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-weight: bold;
}
input[type="submit"]:hover { background: #0056b3; }
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}
th, td {
  border: 1px solid #ddd;
  padding: 8px;
  text-align: center;
}
th {
  background: #007bff;
  color: white;
}
tr:nth-child(even) { background: #f9f9f9; }
.btn {
  padding: 5px 10px;
  border-radius: 5px;
  text-decoration: none;
  color: white;
}
.btn-warning { background: #ffc107; }
.btn-danger { background: #dc3545; }
.btn-danger:hover { background: #a71d2a; }
</style>
<script>
function confirmDelete(id){
  if(confirm("Are you sure you want to delete this record?")){
    window.location.href="del_item.php?token="+id;
  }
}
</script>
</head>
<body>
<div class="container">
  <fieldset>
    <legend>Personal Information</legend>
    <?php echo $msg?>

    <form method="post">
      <input type="hidden" name="record_id" value="<?php echo $id?>">
      <div class="row">
        <div class="col">
          <label for="txtFname">First Name</label>
          <input type="text" name="txtFname" value="<?php echo $fname?>" required>
        </div>
        <div class="col">
          <label for="txtMname">Middle Name</label>
          <input type="text" name="txtMname" value="<?php echo $mname?>" required>
        </div>
        <div class="col">
          <label for="txtLname">Last Name</label>
          <input type="text" name="txtLname" value="<?php echo $lname?>" required>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label for="txtAddress">Address</label>
          <input type="text" name="txtAddress" value="<?php echo $address?>" required>
        </div>
        <div class="col">
          <label for="txtContact">Contact No.</label>
          <input type="text" name="txtContact" value="<?php echo $contact?>" maxlength="11" required>
        </div>
        <div class="col">
          <label for="txtEmail">Email</label>
          <input type="email" name="txtEmail" value="<?php echo $email?>" required>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <label for="txtBirthday">Birthday</label>
          <input type="date" name="txtBirthday" value="<?php echo $birthday?>" required>
        </div>
        <div class="col">
          <label for="txtGender">Gender</label>
          <select name="txtGender" required>
            <option value="">-- Select Gender --</option>
            <option value="Male" <?php if($gender=="Male") echo "selected";?>>Male</option>
            <option value="Female" <?php if($gender=="Female") echo "selected";?>>Female</option>
          </select>
        </div>
        <div class="col">
          <label for="txtCivil">Civil Status</label>
          <select name="txtCivil" required>
            <option value="">-- Select Civil Status --</option>
            <option value="Single" <?php if($civil=="Single") echo "selected";?>>Single</option>
            <option value="Married" <?php if($civil=="Married") echo "selected";?>>Married</option>
            <option value="Widowed" <?php if($civil=="Widowed") echo "selected";?>>Widowed</option>
            <option value="Separated" <?php if($civil=="Separated") echo "selected";?>>Separated</option>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <br/>
          <input type="submit" name="btnSave" value="<?php echo $id ? 'UPDATE' : 'SAVE INFORMATION'?>">
        </div>
      </div>
    </form>

    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>First Name</th>
          <th>Middle Name</th>
          <th>Last Name</th>
          <th>Address</th>
          <th>Contact</th>
          <th>Email</th>
          <th>Birthday</th>
          <th>Gender</th>
          <th>Civil Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
  <?php
      $sql="SELECT * FROM pageone";
      if($rs=$conn->query($sql)){
          if($rs->num_rows>0){
            $cnt =1;
              while($row=$rs->fetch_assoc()){
                  echo '<tr>'
                      .'<td>'.$cnt.'</td>'
                      .'<td>'.$row['pds_fname'].'</td>'
                      .'<td>'.$row['pds_mname'].'</td>'
                      .'<td>'.$row['pds_lname'].'</td>'
                      .'<td>'.$row['pds_address'].'</td>'
                      .'<td>'.$row['pds_contact'].'</td>'
                      .'<td>'.$row['pds_email'].'</td>'
                      .'<td>'.$row['pds_birthday'].'</td>'
                      .'<td>'.$row['pds_gender'].'</td>'
                      .'<td>'.$row['pds_civilstatus'].'</td>'
                      .'<td>
                        <a class="btn btn-warning" href="Assignment_01.php?token='.$row['pds_id'].'">Edit</a>
                        <a class="btn btn-danger" href="javascript:void(0)" onclick="confirmDelete('.$row['pds_id'].')">Delete</a>
                      </td>'
                      .'</tr>';
                      $cnt++;
              }
          }else{
            echo '<tr><td colspan="11"><center>No Record(s) Found!</center></td></tr>';
          }
      }else{
        echo $conn->error;
      }
  ?>
      </tbody>
    </table>
  </fieldset>
</div>
</body>
</html>
