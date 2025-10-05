<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f6f9;
      margin: 0;
      padding: 0;
    }
    header {
      background: #017143;
      color: white;
      padding: 20px;
      text-align: center;
      border-bottom: 5px solid #e60000;
    }
    header h2 { margin: 5px 0; }
    .container {
      width: 80%;
      margin: 20px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    h3 {
      background: #00a859;
      color: white;
      padding: 8px;
      border-radius: 5px;
      margin-top: 20px;
    }
    .form-group {
      display: flex;
      flex-wrap: wrap;
      margin-bottom: 15px;
    }
    .form-group label {
      width: 200px;
      font-weight: bold;
      padding: 5px 0;
    }
    .form-group input, 
    .form-group select {
      flex: 1;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      background: #017143;
      color: white;
      border: none;
      padding: 12px 20px;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background: #025c35;
    }
  </style>
</head>
<body>

<header>
  <h2>Government of the People’s Republic of Bangladesh</h2>
  <h3>Directorate of Primary Education</h3>
  <p>Application Form for Office Assistant Cum Computer Typist</p>
</header>

<div class="container">
  <form action="submit.php" method="post">

    
    <h3>Basic Information</h3>
    <div class="form-group">
      <label>Applicant's Name:</label>
      <input type="text" name="applicant_name" required>
    </div>
    <div class="form-group">
      <label>Father's Name:</label>
      <input type="text" name="father_name" required>
    </div>
    <div class="form-group">
      <label>Mother's Name:</label>
      <input type="text" name="mother_name" required>
    </div>
    <div class="form-group">
      <label>Date of Birth:</label>
      <input type="date" name="dob" required>
    </div>
    <div class="form-group">
      <label>Nationality:</label>
      <input type="text" value="Bangladeshi" readonly>
    </div>
    <div class="form-group">
      <label>Religion:</label>
      <select name="religion">
        <option>Islam</option>
        <option>Hinduism</option>
        <option>Christianity</option>
        <option>Buddhism</option>
      </select>
    </div>
    <div class="form-group">
      <label>Gender:</label>
      <select name="gender">
        <option>Select</option>
        <option>Male</option>
        <option>Female</option>
        <option>Other</option>
      </select>
    </div>
    <div class="form-group">
      <label>Mobile Number:</label>
      <input type="text" name="mobile" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" required>

    </div>
    <div class="form-group">
      <label>Email:</label>
      <input type="email" name="email">
    </div>

    <h3>Address</h3>
    <div class="form-group">
      <label>Present Address:</label>
      <input type="text" name="present_address" placeholder="Village/House/Upazila">
    </div>
    <div class="form-group">
      <label>Permanent Address:</label>
      <input type="text" name="permanent_address" placeholder="Village/House/Upazila">
    </div>

    <h3>SSC/Equivalent Level</h3>
    <div class="form-group">
      <label>Examination:</label>
      <select>
        <option>SSC</option>
        <option>Dakhil</option>
        <option>Vocational</option>
      </select>
    </div>
    <div class="form-group">
      <label>Board:</label>
      <select>
        <option>Dhaka</option>
        <option>Chattogram</option>
        <option>Rajshahi</option>
        <option>Barisal</option>
      </select>
    </div>
    <div class="form-group">
      <label>Result:</label>
      <input type="text" placeholder="GPA 5.00">
    </div>
    <div class="form-group">
      <label>Passing Year:</label>
      <input type="number" placeholder="2018">
    </div>

    <h3>HSC/Equivalent Level</h3>
    <div class="form-group">
      <label>Examination:</label>
      <select>
        <option>HSC</option>
        <option>Alim</option>
        <option>Vocational</option>
      </select>
    </div>
    <div class="form-group">
      <label>Board:</label>
      <select>
        <option>Dhaka</option>
        <option>Chattogram</option>
        <option>Rajshahi</option>
        <option>Barisal</option>
      </select>
    </div>
    <div class="form-group">
      <label>Result:</label>
      <input type="text" placeholder="GPA 5.00">
    </div>
    <div class="form-group">
      <label>Passing Year:</label>
      <input type="number" placeholder="2020">
    </div>

    <div class="form-group">
      <button type="submit" class="btn">Submit Application</button>
    </div>

  </form>
</div>

</body>
</html>