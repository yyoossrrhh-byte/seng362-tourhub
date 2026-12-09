<?php $title = 'Log in - ClinicCare'; ?>
<section class="card narrow">
    <h2>Log in</h2>
    <?php foreach ($errors as $err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endforeach; ?>
    <form method="post" action="index.php?r=login" class="js-validate">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Log in</button>
    </form>
    <p>New here? <a href="index.php?r=register">Create an account</a></p>
</section>
