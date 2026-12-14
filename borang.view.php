<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Job Application</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-7">
            <form action="proses.php" method="post" novalidate>
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <h1 class="h2 mb-0">Job Application</h1>
                    <div class="d-flex gap-2 ms-auto">
                        <button class="btn btn-outline-primary" type="submit" name="load_source" value="session">Session</button>
                        <button class="btn btn-outline-primary" type="submit" name="load_source" value="cookies">Cookies</button>
                        <button class="btn btn-outline-primary" type="submit" name="load_source" value="mysql">MySQL</button>
                    </div>
                </div>

                <?php if (is_array($message) && isset($message['type'], $message['text'])): ?>
                    <?php $alertType = in_array($message['type'], array('success', 'danger', 'info'), true) ? $message['type'] : 'danger'; ?>
                    <div class="alert alert-<?php echo escapeHtml($alertType); ?>" role="alert">
                        <?php echo escapeHtml($message['text']); ?>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" maxlength="255" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'name')); ?>">
                    <?php echo fieldError($errors, 'name'); ?>
                </div>

                <div class="mb-3">
                    <label for="ic" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                    <input type="text" name="ic" id="ic" maxlength="12" inputmode="numeric" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'ic')); ?>">
                    <?php echo fieldError($errors, 'ic'); ?>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" maxlength="254" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'email')); ?>">
                    <?php echo fieldError($errors, 'email'); ?>
                </div>

                <div class="row">
                    <div class="col-sm-5 mb-3">
                        <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                        <input type="number" name="age" id="age" min="0" max="255" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'age')); ?>">
                        <?php echo fieldError($errors, 'age'); ?>
                    </div>
                    <div class="col-sm-7 mb-3">
                        <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                        <select name="gender" id="gender" class="form-select">
                            <option value="">Select your gender</option>
                            <option value="male" <?php echo valueFor($formData, 'gender') === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo valueFor($formData, 'gender') === 'female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                        <?php echo fieldError($errors, 'gender'); ?>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                    <select name="position" id="position" class="form-select">
                        <option value="">Select a position</option>
                        <option value="chef" <?php echo valueFor($formData, 'position') === 'chef' ? 'selected' : ''; ?>>Chef</option>
                        <option value="Waiter" <?php echo valueFor($formData, 'position') === 'Waiter' ? 'selected' : ''; ?>>Waiter</option>
                        <option value="manager" <?php echo valueFor($formData, 'position') === 'manager' ? 'selected' : ''; ?>>Manager</option>
                    </select>
                    <?php echo fieldError($errors, 'position'); ?>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address 1 <span class="text-danger">*</span></label>
                    <input type="text" name="address" id="address" maxlength="255" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'address')); ?>">
                    <?php echo fieldError($errors, 'address'); ?>
                </div>

                <div class="mb-4">
                    <label for="address2" class="form-label">Address 2 <span class="text-danger">*</span></label>
                    <input type="text" name="address2" id="address2" maxlength="255" class="form-control" value="<?php echo escapeHtml(valueFor($formData, 'address2')); ?>">
                    <?php echo fieldError($errors, 'address2'); ?>
                </div>

                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
