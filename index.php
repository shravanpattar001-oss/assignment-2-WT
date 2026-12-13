<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#090711">
    <title>Student Registration | Nova Campus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
<div class="ambient ambient-one" aria-hidden="true"></div>
<div class="ambient ambient-two" aria-hidden="true"></div>
<main class="page-shell">
    <header class="site-header">
        <span class="brand-space" aria-hidden="true"></span>
        <span class="secure-note"><span class="status-dot"></span> STUDENT PORTAL</span>
    </header>

    <section class="registration-card" aria-labelledby="page-title">
        <div class="card-glow" aria-hidden="true"></div>
        <div class="card-topline" aria-hidden="true"><span></span></div>
        <div class="card-content">
            <div class="eyebrow"><span class="eyebrow-line"></span> YOUR NEXT CHAPTER STARTS HERE</div>
            <h1 id="page-title">Student <span>registration</span></h1>
            <p class="intro">Create your campus profile. Fill in your details to get started.</p>

            <form action="process.php" method="POST" id="regForm">
                <div class="form-section-title"><span>01</span><h2>Personal information</h2><i></i></div>
                <div class="form-grid">
                    <div class="field field-wide">
                        <label for="name">Student name</label>
                        <input type="text" name="name" id="name" placeholder="Enter your full name" autocomplete="name" required>
                    </div>
                    <div class="field">
                        <label for="usn">University seat number <span class="optional">(USN)</span></label>
                        <input type="text" name="usn" id="usn" placeholder="e.g. 1XX22CS001" required>
                    </div>
                    <div class="field">
                        <label for="dob">Date of birth</label>
                        <input type="date" name="dob" id="dob" required>
                    </div>
                    <fieldset class="field field-wide gender-field">
                        <legend>Gender</legend>
                        <div class="choice-row">
                            <label class="choice"><input type="radio" name="gender" value="Male" required><span>Male</span></label>
                            <label class="choice"><input type="radio" name="gender" value="Female"><span>Female</span></label>
                            <label class="choice"><input type="radio" name="gender" value="Prefer not to say"><span>Prefer not to say</span></label>
                        </div>
                    </fieldset>
                </div>

                <div class="form-section-title section-spaced"><span>02</span><h2>Contact details</h2><i></i></div>
                <div class="form-grid">
                    <div class="field">
                        <label for="email">Email address</label>
                        <input type="email" name="email" id="email" placeholder="you@example.com" autocomplete="email" required>
                    </div>
                    <div class="field">
                        <label for="mobile">Mobile number</label>
                        <input type="tel" name="mobile" id="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" autocomplete="tel" required>
                    </div>
                    <div class="field field-wide">
                        <label for="address">Address</label>
                        <textarea name="address" id="address" rows="3" placeholder="Your current residential address" autocomplete="street-address" required></textarea>
                    </div>
                </div>

                <div class="form-section-title section-spaced"><span>03</span><h2>Academic details</h2><i></i></div>
                <div class="form-grid">
                    <div class="field">
                        <label for="course">Course</label>
                        <select name="course" id="course" required>
                            <option value="">Choose your course</option>
                            <option value="CSE">Computer Science (CSE)</option>
                            <option value="AIML">AI &amp; Machine Learning</option>
                            <option value="ECE">Electronics (ECE)</option>
                            <option value="ISE">Information Science (ISE)</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="semester">Semester</label>
                        <select name="semester" id="semester" required>
                            <option value="">Choose semester</option>
                            <option value="1st">1st Semester</option><option value="2nd">2nd Semester</option>
                            <option value="3rd">3rd Semester</option><option value="4th">4th Semester</option>
                            <option value="5th">5th Semester</option><option value="6th">6th Semester</option>
                            <option value="7th">7th Semester</option><option value="8th">8th Semester</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="reset-button">Clear form</button>
                    <button type="submit" class="submit-button"><span>Complete registration</span><span class="arrow" aria-hidden="true">→</span></button>
                </div>
                <p class="privacy-note"><span aria-hidden="true">✦</span> Your information is used only for student registration.</p>
            </form>
        </div>
    </section>
    <footer class="site-footer"><span>© 2026 Nova Campus</span><span>LEARN · GROW · GO BEYOND</span></footer>
</main>
</body>
</html>
