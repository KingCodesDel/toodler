<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Form</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #4b0082;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 600px;
      margin: 40px auto;
      background: white;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow:0 50px 50px rgba(0,0,0,.3);
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 25px;
    }
    label {
      display: block;
      margin: 15px 0 6px;
      font-weight: 600;
      color: #444;
    }
    input, select {
      width: 100%;
      padding: 12px;
      border: 1.5px solid #ddd;
      border-radius: 8px;
      font-size: 16px;
      box-sizing: border-box;
    }
    input:focus, select:focus {
      border-color: #4b0082;
      outline: none;
    }
    .gender {
      display: flex;
      gap: 20px;
      margin: 10px 0;
    }
    button {
      width: 100%;
      padding: 14px;
      background: #4b0082;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 18px;
      font-weight: bold;
      margin-top: 25px;
      cursor: pointer;
    }
    button:hover {
      background: blue;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Hospital Appointment</h2>
    
    <form action="connect.php" method="POST">
      
      <label>Your Name</label>
      <input type="text" name="name" required placeholder="John Doe">	

      <label>Email Address</label>
      <input type="email" name="email" required placeholder="johndoe15@gmail.com">

      <label>Date of Birth</label>
      <input type="date" name="dob" required>

      <label>Your Gender</label>
      <div class="gender">
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Female"> Female</label>
        <label><input type="radio" name="gender" value="Other"> Other</label>
      </div>

      <label>Last Appointment</label>
      <input type="date" name="last_appointment" required>

      <label>Next Date of Appointment</label>
      <input type="date" name="next_appointment" required>

      <label>Time and Date of Appointment</label>
      <input type="datetime-local" name="appointment_datetime" required>

      <button type="submit" name="submit">Submit Appointment</button>
      
    </form>
  </div>

</body>
</html>