<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application from</title>
    <style>
        body{
            font-family: arial;
            margin: 5px;
            padding: 6px;
            width: 300px;
        }
    </style>

</head>
<body>
    <h2>Job Application From</h2>
    <form  action=" save.php" method="POST" enctype="multipart/form-data">
        <h3>Basic Infromation</h3>
    <label for="">ID</label>
    <input type="text" name="id" class="id" required><br><br>

    <label for="">Name:</label>
    <input type="url" name="name" id="name" placeholder="Enter your Father name"><br><br>

        <label for="">আবেদনকারীর নাম (বাংলায়):</label>
    <input type="url" name="name_bn" id="name_bn" placeholder="আবেদনকারীর নাম (বাংলায়)"><br><br>

    <label for="">Father's Name:</label>
    <input type="text" name="father_name" id="father_name" placeholder="Enter your Father name"><br><br>

    <label for="">পিতার নাম (বাংলায়):</label>
    <input type="text" name="father_bn" id="father_bn" placeholder="পিতার নাম (বাংলায়"><br><br>

    <label for="">Mother's Name:</label>
    <input type="text" name="mother_name" id="mother name" placeholder="Enter your Mother Name"><br><br>

    <label for="">মাতার নাম (বাংলায়):</label>
    <input type="text" name="mother_bn" id="mother name" placeholder="মাতার নাম (বাংলায়)"><br><br>

    <label for="">Date of Birth:</label>
    <input type="date" name="birthday" id="bairthday" required><br><br>

    <label for="">Nationality:</label>
    <input type="text" name="nationality" id="nationality" required><br><br>

    <label for="">Nid:</label>
    <input type="text" name="nid" id="nid" required><br><br>

    <label for="">Religion:</label>
    <input type="text" name="religion" id="religion" required><br><br>

    <label for="">Gender:</label>
    <select name="gender" id="gender" required>
        <option value="">--Seclet--</option>
        <option value="mail">Mail</option>
        <option value="femail">Femail</option>
    </select><br><br>

    <label for="">Passport ID:</label>
    <input type="text" name="passoprt_id" id="passoprt_id" required><br><br>

    <label for="">Maritat Satutas:</label>
    <select name="" id="maritat_satutas">
        <option value="">--Seclet--</option>
        <option value="">Unmarit</option>
        <option value="">Marite</option>
    </select><br><br>

    <label for="">Mobile:</label>
    <input type="text" name="mobile" id="mobile" required><br><br>

    <h3>Address</h3>
    Present Address: <br> <br>
    <textarea name="Parmanent-address" id=""></textarea><br>
      Parmanet Address: <br> <br>
    <textarea name="parmanent-address" id=""></textarea><br>

    <h3>Eiducationon </h3>
    SSC: Bord: <input type="text" name="ssc_bord"><br>
     SSC Roll: <input type="text" name="ssc_roll"><br>
      SSC Result <input type="text" name="ssc_result"><br>
       SSC Grup <input type="text" name="ssc_grup"><br>
        SSC Year <input type="text" name="ssc_year"><br><br>
    
    Diploma Bord: <input type="text" name="diploma_bord">
    Diploma Roll: <input type="text" name="diploma_roll"> 
    Diploma Result: <input type="text" name="diploma_result"> 
    Diploma Grup: <input type="text" name="diploma_grup"> 
    Diploma Year: <input type="text" name="diploma_year">    


<button type="submit"> submit</button>

</form>
</body>
</html>