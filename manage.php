<?php
// Protect the page from unauthenticated users.
require_once __DIR__ . "/auth.php";

// Connect to the database.
require_once __DIR__ . "/settings.php";

// Safely escape values before displaying them in HTML.
function eoi_escape(mixed $value): string
{
    return htmlspecialchars(
        (string)($value ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// Valid recruitment statuses.
$allowed_statuses = ["New", "Current", "Final"];

// Whitelist of permitted sorting columns.
// SQL column names cannot be bound using prepared statement placeholders.
$sort_columns = [
    "eoi_number" => "eoi_number",
    "job_reference" => "job_reference",
    "first_name" => "first_name",
    "last_name" => "last_name",
    "status" => "status"
];

// Allowed sorting directions.
$allowed_sort_orders = ["ASC", "DESC"];

// Generate CSRF token for database modification forms.
if (
    !isset($_SESSION["csrf_token"]) ||
    !is_string($_SESSION["csrf_token"])
) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle POST requests.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = (
        isset($_POST["action"]) &&
        is_string($_POST["action"])
    ) ? $_POST["action"] : "";

    $submitted_token = (
        isset($_POST["csrf_token"]) &&
        is_string($_POST["csrf_token"])
    ) ? $_POST["csrf_token"] : "";

    $session_token = $_SESSION["csrf_token"];
    // Verify the CSRF token.
    if (
        !is_string($session_token) ||
        $submitted_token === "" ||
        !hash_equals($session_token, $submitted_token)
    ) {
        $_SESSION["flash_message"] =
            "Invalid request. Please try again.";

        $_SESSION["flash_type"] = "error";
    } else {
        // Function 4: Delete EOIs by job reference.
        if ($action === "delete_by_job_ref") {
            $delete_job_ref = (
                isset($_POST["delete_job_ref"]) &&
                is_string($_POST["delete_job_ref"])
            ) ? strtoupper(trim($_POST["delete_job_ref"])) : "";

            if (!preg_match("/^[A-Z0-9]{5}$/", $delete_job_ref)) {
                $_SESSION["flash_message"] =
                    "Please enter a valid 5-character job reference.";

                $_SESSION["flash_type"] = "error";
            } else {
                $delete_sql =
                    "DELETE FROM eoi WHERE job_reference = ?";
                $delete_stmt = mysqli_prepare($conn, $delete_sql);
                if ($delete_stmt) {
                    mysqli_stmt_bind_param(
                        $delete_stmt,
                        "s",
                        $delete_job_ref
                    );
                    if (mysqli_stmt_execute($delete_stmt)) {
                        $deleted_count =
                            mysqli_stmt_affected_rows($delete_stmt);
                        if ($deleted_count > 0) {
                            $_SESSION["flash_message"] =
                                "Successfully deleted " .
                                $deleted_count .
                                " EOI record(s) for job reference " .
                                $delete_job_ref . ".";

                            $_SESSION["flash_type"] = "success";
                        } else {
                            $_SESSION["flash_message"] =
                                "No EOI records were found for job reference " .
                                $delete_job_ref . ".";

                            $_SESSION["flash_type"] = "info";
                        }
                    } else {
                        error_log(
                            "EOI deletion failed: " .
                            mysqli_stmt_error($delete_stmt)
                        );
                        $_SESSION["flash_message"] =
                            "Unable to delete EOI records.";

                        $_SESSION["flash_type"] = "error";
                    }
                    mysqli_stmt_close($delete_stmt);
                } else {

                    error_log(
                        "Delete query preparation failed: " .
                        mysqli_error($conn)
                    );

                    $_SESSION["flash_message"] =
                        "Unable to prepare the deletion request.";

                    $_SESSION["flash_type"] = "error";
                }
            }
        // Function 5: Change an EOI's status.
        } elseif ($action === "update_status") {
            $eoi_id_input = (
                isset($_POST["eoi_number"]) &&
                is_string($_POST["eoi_number"])
            ) ? $_POST["eoi_number"] : "";
            $new_status = (
                isset($_POST["new_status"]) &&
                is_string($_POST["new_status"])
            ) ? $_POST["new_status"] : "";
            $eoi_id = filter_var(
                $eoi_id_input,
                FILTER_VALIDATE_INT
            );
            if (
                $eoi_id === false ||
                $eoi_id <= 0 ||
                !in_array($new_status, $allowed_statuses, true)
            ) {
                $_SESSION["flash_message"] =
                    "Invalid EOI number or recruitment status.";

                $_SESSION["flash_type"] = "error";
            } else {
                // Check whether the selected EOI exists.
                $check_sql =
                    "SELECT eoi_number FROM eoi WHERE eoi_number = ?";
                $check_stmt = mysqli_prepare($conn, $check_sql);
                if ($check_stmt) {
                    mysqli_stmt_bind_param(
                        $check_stmt,
                        "i",
                        $eoi_id
                    );
                    mysqli_stmt_execute($check_stmt);
                    $found_id = 0;
                    mysqli_stmt_bind_result(
                        $check_stmt,
                        $found_id
                    );
                    $eoi_exists = mysqli_stmt_fetch($check_stmt);
                    mysqli_stmt_close($check_stmt);
                    if ($eoi_exists !== true) {
                        $_SESSION["flash_message"] =
                            "The selected EOI record does not exist.";

                        $_SESSION["flash_type"] = "error";
                    } else {
                        // Update the selected EOI status.
                        $update_sql =
                            "UPDATE eoi
                             SET status = ?
                             WHERE eoi_number = ?";
                        $update_stmt = mysqli_prepare(
                            $conn,
                            $update_sql
                        );
                        if ($update_stmt) {
                            mysqli_stmt_bind_param(
                                $update_stmt,
                                "si",
                                $new_status,
                                $eoi_id
                            );
                            if (mysqli_stmt_execute($update_stmt)) {

                                $_SESSION["flash_message"] =
                                    "EOI #" . $eoi_id .
                                    " status has been updated to " .
                                    $new_status . ".";

                                $_SESSION["flash_type"] = "success";
                            } else {
                                error_log(
                                    "Status update failed: " .
                                    mysqli_stmt_error($update_stmt)
                                );
                                $_SESSION["flash_message"] =
                                    "Unable to update the EOI status.";

                                $_SESSION["flash_type"] = "error";
                            }
                            mysqli_stmt_close($update_stmt);
                        } else {
                            error_log(
                                "Update preparation failed: " .
                                mysqli_error($conn)
                            );
                            $_SESSION["flash_message"] =
                                "Unable to prepare the status update.";

                            $_SESSION["flash_type"] = "error";
                        }
                    }
                } else {
                    error_log(
                        "EOI check preparation failed: " .
                        mysqli_error($conn)
                    );
                    $_SESSION["flash_message"] =
                        "Unable to check the selected EOI.";

                    $_SESSION["flash_type"] = "error";
                }
            }
        } else {
            $_SESSION["flash_message"] = "Invalid action.";
            $_SESSION["flash_type"] = "error";
        }
    }
    mysqli_close($conn);

    // Prevent duplicate form submissions.
    header("Location: manage.php");
    exit();
}

// Retrieve flash messages.
$flash_message = (
    isset($_SESSION["flash_message"]) &&
    is_string($_SESSION["flash_message"])
) ? $_SESSION["flash_message"] : "";

$flash_type = (
    isset($_SESSION["flash_type"]) &&
    is_string($_SESSION["flash_type"])
) ? $_SESSION["flash_type"] : "";

unset($_SESSION["flash_message"]);
unset($_SESSION["flash_type"]);

// Get search values.
$job_ref = (
    isset($_GET["job_ref"]) &&
    is_string($_GET["job_ref"])
) ? strtoupper(trim($_GET["job_ref"])) : "";

$first_name = (
    isset($_GET["first_name"]) &&
    is_string($_GET["first_name"])
) ? trim($_GET["first_name"]) : "";

$last_name = (
    isset($_GET["last_name"]) &&
    is_string($_GET["last_name"])
) ? trim($_GET["last_name"]) : "";

// Get and validate sorting options.
$sort_by_input = (
    isset($_GET["sort_by"]) &&
    is_string($_GET["sort_by"])
) ? $_GET["sort_by"] : "eoi_number";

$sort_order_input = (
    isset($_GET["sort_order"]) &&
    is_string($_GET["sort_order"])
) ? strtoupper($_GET["sort_order"]) : "DESC";

// Use defaults if invalid sorting values are supplied.
$sort_by = array_key_exists($sort_by_input, $sort_columns)
    ? $sort_by_input
    : "eoi_number";

$sort_order = in_array(
    $sort_order_input,
    $allowed_sort_orders,
    true
) ? $sort_order_input : "DESC";

$errors = [];
$eoi_records = [];
$database_error = false;

// Validate job reference.
if (
    $job_ref !== "" &&
    !preg_match("/^[A-Z0-9]{5}$/", $job_ref)
) {
    $errors[] = "Please enter a valid 5-character job reference.";
}

// Validate first name.
if (strlen($first_name) > 20) {
    $errors[] = "First name must not exceed 20 characters.";
}

// Validate last name.
if (strlen($last_name) > 20) {
    $errors[] = "Last name must not exceed 20 characters.";
}

// Retrieve EOI records using a prepared statement.
if (empty($errors)) {

    // Sorting identifiers come only from the whitelist above.
    $order_column = $sort_columns[$sort_by];

    $sql = "SELECT
                eoi_number,
                job_reference,
                first_name,
                last_name,
                email,
                phone,
                status
            FROM eoi
            WHERE (? = '' OR job_reference = ?)
            AND (? = '' OR first_name LIKE ?)
            AND (? = '' OR last_name LIKE ?)
            ORDER BY $order_column $sort_order";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        $first_name_pattern = "%" . $first_name . "%";
        $last_name_pattern = "%" . $last_name . "%";

        mysqli_stmt_bind_param(
            $stmt,
            "ssssss",
            $job_ref,
            $job_ref,
            $first_name,
            $first_name_pattern,
            $last_name,
            $last_name_pattern
        );
        if (mysqli_stmt_execute($stmt)) {

            // Variables for retrieving database results.
            $eoi_number = 0;
            $result_job_reference = "";
            $result_first_name = "";
            $result_last_name = "";
            $email = "";
            $phone = "";
            $status = "";

            mysqli_stmt_bind_result(
                $stmt,
                $eoi_number,
                $result_job_reference,
                $result_first_name,
                $result_last_name,
                $email,
                $phone,
                $status
            );
            while (mysqli_stmt_fetch($stmt)) {

                $eoi_records[] = [
                    "eoi_number" => $eoi_number,
                    "job_reference" => $result_job_reference,
                    "first_name" => $result_first_name,
                    "last_name" => $result_last_name,
                    "email" => $email,
                    "phone" => $phone,
                    "status" => $status
                ];
            }
        } else {
            error_log(
                "EOI query failed: " . mysqli_stmt_error($stmt)
            );

            $database_error = true;
        }
        mysqli_stmt_close($stmt);
    } else {
        error_log(
            "EOI query preparation failed: " . mysqli_error($conn)
        );

        $database_error = true;
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="BrightPath HR Manager EOI Management System.">

    <title>EOI Management | BrightPath</title>

    <link rel="stylesheet" href="styles/styles.css?v=4">
</head>

<?php include __DIR__ . "/header.inc"; ?>
<main id="main" class="apply-main">
    <section class="apply-panel" aria-labelledby="manage-heading">
        <h2 id="manage-heading">EOI Management</h2>
        <!-- Display manager information and logout link. -->
        <div class="manager-actions">
            <p>
                Logged in as:
                <strong>
                    <?php
                    echo eoi_escape($_SESSION["username"] ?? "Manager");
                    ?>
                </strong>
            </p>
            <a href="logout.php" class="reset-btn">Log Out</a>
        </div>
        <p class="apply-intro">
            Review and search submitted Expressions of Interest.
        </p>
    
        <!-- Search and sorting form. -->
        <form method="GET" action="manage.php" class="apply-form">
            <div class="form-field">
                <label for="job_ref">Job Reference:</label>
                <input
                    type="text"
                    id="job_ref"
                    name="job_ref"
                    value="<?php echo eoi_escape($job_ref); ?>"
                    maxlength="5"
                >
            </div>
            <div class="form-field">
                <label for="first_name">First Name:</label>

                <input
                    type="text"
                    id="first_name"
                    name="first_name"
                    value="<?php echo eoi_escape($first_name); ?>"
                    maxlength="20"
                >
            </div>
            <div class="form-field">
                <label for="last_name">Last Name:</label>

                <input
                    type="text"
                    id="last_name"
                    name="last_name"
                    value="<?php echo eoi_escape($last_name); ?>"
                    maxlength="20"
                >
            </div>
            <!-- Function 6: Choose a sorting field. -->
            <div class="form-field">
                <label for="sort_by">Sort By:</label>
                <select id="sort_by" name="sort_by">
                    <option value="eoi_number"
                        <?php echo ($sort_by === "eoi_number") ? "selected" : ""; ?>>
                        EOI Number
                    </option>
                    <option value="job_reference"
                        <?php echo ($sort_by === "job_reference") ? "selected" : ""; ?>>
                        Job Reference
                    </option>
                    <option value="first_name"
                        <?php echo ($sort_by === "first_name") ? "selected" : ""; ?>>
                        First Name
                    </option>
                    <option value="last_name"
                        <?php echo ($sort_by === "last_name") ? "selected" : ""; ?>>
                        Last Name
                    </option>
                    <option value="status"
                        <?php echo ($sort_by === "status") ? "selected" : ""; ?>>
                        Status
                    </option>
                </select>
            </div>

            <!-- Choose ascending or descending order. -->
            <div class="form-field">
                <label for="sort_order">Sort Order:</label>
                <select id="sort_order" name="sort_order">
                    <option value="ASC"
                        <?php echo ($sort_order === "ASC") ? "selected" : ""; ?>>
                        Ascending
                    </option>
                    <option value="DESC"
                        <?php echo ($sort_order === "DESC") ? "selected" : ""; ?>>
                        Descending
                    </option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit">Search / Sort</button>
                <a href="manage.php" class="reset-btn">
                    Show All EOIs
                </a>
            </div>
        </form>

        <!-- Delete EOIs by job reference. -->
        <h3>Delete EOIs by Job Reference</h3>
        <form
            method="POST"
            action="manage.php"
            class="apply-form"
        >
            <input
                type="hidden"
                name="action"
                value="delete_by_job_ref"
            >
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo eoi_escape($_SESSION["csrf_token"]); ?>"
            >
            <div class="form-field form-field--full">

                <label for="delete_job_ref">
                    Job Reference to Delete:
                </label>
                <input
                    type="text"
                    id="delete_job_ref"
                    name="delete_job_ref"
                    pattern="[A-Za-z0-9]{5}"
                    maxlength="5"
                    required
                >
                <span class="field-hint">
                    Every EOI for this reference is deleted permanently.
                </span>
            </div>
            <div class="form-actions">

                <button type="submit">
                    Delete All Matching EOIs
                </button>
            </div>
        </form>

        <!-- Display operation messages. -->
        <?php if ($flash_message !== ""): ?>
            <p role="status">
                <?php echo eoi_escape($flash_message); ?>
            </p>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div role="alert">

                <?php foreach ($errors as $error): ?>
                    <p><?php echo eoi_escape($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php elseif ($database_error): ?>
            <p role="alert">
                Unable to retrieve EOI records. Please try again later.
            </p>
        <?php elseif (!empty($eoi_records)): ?>
            <h3>Submitted Expressions of Interest</h3>
            <!-- The eight-column table scrolls inside this box on small screens. -->
            <div class="table-wrap">
            <table class="eoi-table">
                <thead>
                    <tr>
                        <th scope="col">EOI Number</th>
                        <th scope="col">Job Reference</th>
                        <th scope="col">First Name</th>
                        <th scope="col">Last Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Current Status</th>
                        <th scope="col">Change Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($eoi_records as $row): ?>
                        <tr>
                            <td>
                                <?php echo eoi_escape($row["eoi_number"] ?? ""); ?>
                            </td>
                            <td>
                                <?php echo eoi_escape($row["job_reference"] ?? ""); ?>
                            </td>
                            <td>
                                <?php echo eoi_escape($row["first_name"] ?? ""); ?>
                            </td>
                            <td>
                                <?php echo eoi_escape($row["last_name"] ?? ""); ?>
                            </td>
                            <td>
                                <?php echo eoi_escape($row["email"] ?? ""); ?>
                            </td>
                            <td>
                                <?php echo eoi_escape($row["phone"] ?? ""); ?>
                            </td>
                            <td>
                                <strong>
                                    <?php echo eoi_escape($row["status"] ?? ""); ?>
                                </strong>
                            </td>
                            <!-- Update status form. -->
                            <td>
                                <form method="POST" action="manage.php">
                                    <input
                                        type="hidden"
                                        name="action"
                                        value="update_status"
                                    >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?php echo eoi_escape($_SESSION["csrf_token"]); ?>"
                                    >
                                    <input
                                        type="hidden"
                                        name="eoi_number"
                                        value="<?php echo eoi_escape($row["eoi_number"] ?? ""); ?>"
                                    >
                                    <select name="new_status" required>
                                        <?php foreach ($allowed_statuses as $option): ?>
                                            <option
                                                value="<?php echo eoi_escape($option); ?>"
                                                <?php echo ($row["status"] === $option) ? "selected" : ""; ?>
                                            >
                                                <?php echo eoi_escape($option); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <p>
                Total EOI records found:
                <strong><?php echo count($eoi_records); ?></strong>
            </p>
        <?php else: ?>

            <p>No matching EOI records found.</p>

        <?php endif; ?>
    </section>
</main>
<?php include __DIR__ . "/footer.inc"; ?>