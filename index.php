<!DOCTYPE html>
<html>
<head>
  <title>CV Maker Personal Info</title>
</head>
<body>
  <h2>Step 1: Personal Information</h2>
  <h2>Create your Cv easily</h2>
  <form action="db.php" method="post">

<label for="Name">Full Name</label>
<input type="text" name="name" id="id" placeholder="Enter your name" required><br>

<br>
<label for="Phone Number">Phone Number</label>
<input type="number" name="phone" id="no" placeholder="Enter your Phone" required><br>

<br>
<label for="Email">Email </label>
<input type="email" name="email" id="id" placeholder="Enter your mail" required><br>

<br>
<label for="">LinkedIn</label >
<input type="text" name="LinkedIn" id="id" placeholder="Paste LinkedIn profile URL" required>
<br>

<h2>Step 2: Education </h2>
<label for="degree">Degree</label>
<select name="Degree" id="degree" required>
    <option value="">Select Your Degree</option>
        <option value="Metriculation">Metric</option>
        <option value="intermediate">intermediate</option>
        <option value="Bachelors">Bachelors</option>
        <option value="Masters">Masters</option>
        <option value="Phd">Phd</option>
</select><br>

<br>
<label for="institute">Institute</label >
<input type="text" name="institute" id="id" placeholder="Enter your institution here" required>
<br>

<br>
<label for="year">Year</label >
<input type="text" name="year" id="id" placeholder="Enter your passing year here" required>
<br>



<h2>Step 3: Skills</h2>


<label for="skills">Skills</label >
<input type="text" name="skills" id="id" placeholder="Enter your skills (comma seperated)" required>
<br>

<h2>Step 3: Hobbies and Certification</h2>


<label for="Hobbies">Hobbies</label >
<input type="text" name="Hobbies" id="id" placeholder="Enter your Hobbies" required><br>

<br>
<label for="">Certifications</label >
<input type="text" name="Certification" id="id" placeholder="Enter your certificates (comma seperated)" required>
<br>

<br>
<br>
<button>Submit</button>

 
  </form>
</body>
</html>