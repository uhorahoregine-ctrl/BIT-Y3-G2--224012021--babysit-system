<!-- pages/login.php -->
<?php use App\Support\Flash; use App\Support\Security; ?>
<section class="box narrow">
    <h2>Login</h2>
    <form action="index.php?route=login" method="POST" class="form-col">
        <input type="hidden" name="csrf_token" value="<?php echo Security::e(Security::csrfToken()); ?>">
        <label>Email
            <input type="email" name="email" required value="<?php echo Security::e(Flash::old('email')); ?>">
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit" class="btn-green">Login</button>
    </form>
</section>