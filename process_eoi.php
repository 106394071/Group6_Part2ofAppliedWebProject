<?php
/* ============================================================
   process_eoi.php - save an Expression of Interest
   COS10026 Web Technology Project, Group 6 (Part 2, task CS26-24)

   apply.php posts the form to this file. The file does five things:

     1. Reject any request that is not a POST, so the page cannot be
        opened directly in the browser (the brief asks for this).
     2. Clean every value: trim, strip slashes, escape HTML.
     3. Check every value on the server, because HTML validation was
        switched off with novalidate on the form.
     4. Create the eoi table if it does not exist yet.
     5. Insert the row with a prepared statement, then show the
        generated EOI number to the applicant.
   ============================================================ */

include_once __DIR__ . "/settings.php";


/* ---------- Small helpers ---------------------------------- */

// Clean one submitted value.
function clean($value)
{
    $value = trim($value);          // remove spaces at both ends
    $value = stripslashes($value);  // remove backslashes
    return htmlspecialchars($value); // escape HTML characters
}

// Read one field from the form safely (missing or array values become "").
function field($name)
{
    $value = $_POST[$name] ?? "";
    if (!is_string($value)) {
        return "";
    }
    return clean($value);
}

// Print a complete result page (same header, navigation and footer as the site).
function show_page($heading, $content)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $heading; ?> | BrightPath</title>
        <link rel="stylesheet" href="styles/styles.css?v=4">
    </head>
    <?php include __DIR__ . "/header.inc"; ?>

    <main id="main">
        <section class="apply-panel">
            <h2><?php echo $heading; ?></h2>
            <?php echo $content; ?>
        </section>
    </main>

    <?php include __DIR__ . "/footer.inc"; ?>
    <?php
}


/* ---------- 1. Only POST is allowed ------------------------ */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: apply.php");
    exit();
}


/* ---------- 2. Read and clean the form values -------------- */
$job_reference  = field("job_reference");
$first_name     = field("first_name");
$last_name      = field("last_name");
$date_of_birth  = field("date_of_birth");
$gender         = field("gender");
$street_address = field("street_address");
$suburb_town    = field("suburb_town");
$state          = field("state");
$postcode       = field("postcode");
$email          = field("email");
$phone          = field("phone");
$other_skills   = field("other_skills");

// The skill list is a checkbox group, so it arrives as an array.
// array_intersect keeps only the three real options, which also
// stops anybody sending made-up values to us.
$skill_options = ["Web Development", "UI/UX Design", "Accessibility and Inclusive Design"];
$skills = $_POST["skills"] ?? [];
if (!is_array($skills)) {
    $skills = [];
}
$skills = array_intersect($skills, $skill_options);
$skills_text = implode(", ", $skills);


/* ---------- 3. Validate everything on the server ----------- */
$errors = [];

// Reference number: exactly 5 letters or numbers.
if (!preg_match("/^[A-Za-z0-9]{5}$/", $job_reference)) {
    $errors[] = "Job reference number must be exactly 5 letters or numbers.";
}

// First and last name: 1 to 20 letters.
if (!preg_match("/^[A-Za-z]{1,20}$/", $first_name)) {
    $errors[] = "First name must be 1 to 20 letters.";
}
if (!preg_match("/^[A-Za-z]{1,20}$/", $last_name)) {
    $errors[] = "Last name must be 1 to 20 letters.";
}

// Date of birth: must be a real date in DD/MM/YYYY format.
$dob = DateTime::createFromFormat("d/m/Y", $date_of_birth);
$dob_is_valid = ($dob !== false && $dob->format("d/m/Y") === $date_of_birth);
if (!$dob_is_valid) {
    $errors[] = "Date of birth must be a real date in DD/MM/YYYY format.";
}

// Gender: one of the four radio buttons.
if (!in_array($gender, ["Female", "Male", "Other", "Prefer not to say"], true)) {
    $errors[] = "Please choose a gender option.";
}

// Address details.
if ($street_address === "" || mb_strlen($street_address) > 40) {
    $errors[] = "Street address is required and cannot be longer than 40 characters.";
}
if ($suburb_town === "" || mb_strlen($suburb_town) > 40) {
    $errors[] = "Suburb or town is required and cannot be longer than 40 characters.";
}
if (!in_array($state, ["VIC", "NSW", "QLD", "NT", "WA", "SA", "TAS", "ACT"], true)) {
    $errors[] = "Please choose an Australian state or territory.";
}
if (!preg_match("/^[0-9]{4}$/", $postcode)) {
    $errors[] = "Postcode must be exactly 4 digits.";
}

// Contact details.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (!preg_match("/^[0-9]{8,12}$/", $phone)) {
    $errors[] = "Phone number must be 8 to 12 digits, without spaces.";
}

// At least one skill must be chosen.
if (count($skills) === 0) {
    $errors[] = "Please choose at least one skill from the skill list.";
}


/* ---------- 3b. Stop here if anything was wrong ------------ */
if (count($errors) > 0) {
    $content = "<p>Your application was not saved because of the following problems:</p><ul>";
    foreach ($errors as $error) {
        $content .= "<li>" . $error . "</li>";
    }
    $content .= "</ul>";
    $content .= "<p><a class=\"apply-btn\" href=\"apply.php\">Back to the application form</a></p>";

    show_page("Application not submitted", $content);
    mysqli_close($conn);
    exit();
}


/* ---------- 4. Create the eoi table if it is missing ------- */
$create_sql = "CREATE TABLE IF NOT EXISTS eoi (
    eoi_number      INT          NOT NULL AUTO_INCREMENT,
    job_reference   CHAR(5)      NOT NULL,
    first_name      VARCHAR(20)  NOT NULL,
    last_name       VARCHAR(20)  NOT NULL,
    date_of_birth   DATE         NOT NULL,
    gender          VARCHAR(20)  NOT NULL,
    street_address  VARCHAR(40)  NOT NULL,
    suburb_town     VARCHAR(40)  NOT NULL,
    state           VARCHAR(3)   NOT NULL,
    postcode        VARCHAR(4)   NOT NULL,
    email           VARCHAR(255) NOT NULL,
    phone           VARCHAR(12)  NOT NULL,
    skills          TEXT         NOT NULL,
    other_skills    TEXT,
    status          ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
    PRIMARY KEY (eoi_number)
)";
mysqli_query($conn, $create_sql);


/* ---------- 5. Insert the application ---------------------- */
// The date goes into the database as YYYY-MM-DD, the format MySQL uses.
$date_for_sql = $dob->format("Y-m-d");

$insert_sql = "INSERT INTO eoi
    (job_reference, first_name, last_name, date_of_birth, gender,
     street_address, suburb_town, state, postcode, email, phone,
     skills, other_skills, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New')";

$statement = mysqli_prepare($conn, $insert_sql);
$saved = false;

if ($statement) {
    // 13 placeholders above, so 13 letters in the type string.
    mysqli_stmt_bind_param(
        $statement,
        "sssssssssssss",
        $job_reference,
        $first_name,
        $last_name,
        $date_for_sql,
        $gender,
        $street_address,
        $suburb_town,
        $state,
        $postcode,
        $email,
        $phone,
        $skills_text,
        $other_skills
    );
    $saved = mysqli_stmt_execute($statement);
    mysqli_stmt_close($statement);
}


/* ---------- 6. Show the result ----------------------------- */
if ($saved) {
    // The auto-generated primary key is the EOI number.
    $eoi_number = mysqli_insert_id($conn);

    $content  = "<p>Thank you, " . $first_name . " " . $last_name . ". Your Expression of Interest has been saved.</p>";
    $content .= "<p>Your EOI number is <strong style=\"font-size: 1.4rem;\">" . $eoi_number . "</strong></p>";
    $content .= "<p>Please quote this number if you contact us about your application for job reference <strong>"
        . $job_reference . "</strong>. We will reply to " . $email . " within five business days.</p>";
    $content .= "<p><a class=\"apply-btn\" href=\"jobs.php\">View other vacancies</a></p>";

    show_page("Application received", $content);
} else {
    $content  = "<p>Sorry, we could not save your application because of a database problem. Please try again.</p>";
    $content .= "<p><a class=\"apply-btn\" href=\"apply.php\">Back to the application form</a></p>";

    show_page("Application not submitted", $content);
}

mysqli_close($conn);
