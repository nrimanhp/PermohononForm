<?php
session_start();

function connectDatabase()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = mysqli_connect("localhost", "root", "", "restaurantjob");
    mysqli_set_charset($conn, "utf8mb4");

    return $conn;
}

$flashMessage = isset($_SESSION['flash_message']) ? $_SESSION['flash_message'] : null;
unset($_SESSION['flash_message']);

$applicants = array();
$applicantListError = false;

try {
    $conn = connectDatabase();
    $result = mysqli_query($conn, 'SELECT name, `position` FROM applications ORDER BY name ASC');

    while ($applicant = mysqli_fetch_assoc($result)) {
        $applicants[] = $applicant;
    }

    mysqli_free_result($result);
    mysqli_close($conn);
} catch (mysqli_sql_exception $exception) {
    error_log('Database error while loading applicants: ' . $exception->getMessage());
    $applicantListError = true;
}
?>
<!DOCTYPE html>
<html lang="en">    
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Job Application</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">
        
    </head>

    <body>
        <main class="container py-5">
            <nav class="nav nav-pills justify-content-center gap-2 mb-4" aria-label="Page sections">
                <a class="nav-link" href="#sessions">Sessions</a>
                <a class="nav-link" href="#cookies">Cookies</a>
                <a class="nav-link" href="#mysql">MySQL</a>
            </nav>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-7">
                    <section class="application-card">
                        <header class="application-header">
                            <div class="eyebrow">Join our team</div>
                            <h1>Job Application</h1>
                            <p>Tell us a little about yourself and the role you are interested in.</p>
                        </header>

                        <form class="application-form" action="proses.php" method="post">
                            <?php if (is_array($flashMessage) && isset($flashMessage['type'], $flashMessage['text'])): ?>
                                <?php $alertType = in_array($flashMessage['type'], array('success', 'danger'), true) ? $flashMessage['type'] : 'danger'; ?>
                                <div class="alert alert-<?php echo $alertType; ?>" role="alert">
                                    <?php echo htmlspecialchars($flashMessage['text'], ENT_QUOTES, 'UTF-8'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="you@example.com" required>
                            </div>
                            <div class="row">
                                <div class="col-sm-5 mb-3">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" name="age" id="age" class="form-control" placeholder="Your age" required>
                                </div>
                                <div class="col-sm-7 mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select name="gender" id="gender" class="form-select" required>
                                        <option value="">Select your gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="position" class="form-label">Position</label>
                                <select name="position" id="position" class="form-select" required>
                                    <option value="">Select a position</option>
                                    <option value="chef">Chef</option>
                                    <option value="Waiter">Waiter</option>
                                    <option value="manager">Manager</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address 1</label>
                                <input type="text" name="address" id="address" class="form-control" placeholder="Enter your current address" required>
                            </div>
                            <div class="mb-4">
                                <label for="address2" class="form-label">Address 2</label>
                                <input type="text" name="address2" id="address2" class="form-control" placeholder="Enter your second address" required>
                            </div>
                            <button type="submit" class="btn btn-submit btn-primary w-100">Submit application</button>
                        </form>
                    </section>

                    <section id="sessions" class="card p-3 p-md-4 mt-4">
                        <h2 class="h4">Sessions</h2>
                        <p class="mb-0">Submission feedback is stored in a PHP session and shown once after the form redirects back here.</p>
                    </section>

                    <section id="cookies" class="card p-3 p-md-4 mt-3">
                        <h2 class="h4">Cookies</h2>
                        <p class="mb-0">PHP uses a session cookie to keep the session across requests. No separate cookie stores applicant details.</p>
                    </section>

                    <section id="mysql" class="card p-3 p-md-4 mt-3">
                        <h2 class="h4">Applicants in MySQL</h2>
                        <p class="text-muted">Names and positions are visible to anyone visiting this page.</p>

                        <?php if ($applicantListError): ?>
                            <div class="alert alert-danger mb-0" role="alert">The applicant list is currently unavailable.</div>
                        <?php elseif (count($applicants) === 0): ?>
                            <p class="mb-0">No applicants yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Name</th>
                                            <th scope="col">Position</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($applicants as $applicant): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($applicant['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo htmlspecialchars($applicant['position'], ENT_QUOTES, 'UTF-8'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </section>
                </div>
            </div>
        </main>
    </body>
</html>
