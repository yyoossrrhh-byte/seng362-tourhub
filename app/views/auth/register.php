<?php $title = 'Register - ClinicCare'; ?>
<section class="card narrow">
    <h2>Create an account</h2>
    <?php foreach ($errors as $err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endforeach; ?>
    <form method="post" action="index.php?r=register" class="js-validate">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password (at least 6 characters)</label>
        <input type="password" id="password" name="password" minlength="6" required>

        <button type="submit">Register</button>
    </form>
    <p>Already registered? <a href="index.php?r=login">Log in</a></p>
</section>
