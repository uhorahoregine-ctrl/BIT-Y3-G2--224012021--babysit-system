<!-- pages/register.php -->
<?php use App\Support\Flash; use App\Support\Security; $role = Flash::old('role', 'parent'); ?>
<section class="box narrow">
    <h2>Register</h2>
    <form action="index.php?route=register" method="POST" class="form-col">
        <input type="hidden" name="csrf_token" value="<?php echo Security::e(Security::csrfToken()); ?>">
        <label>Username
            <input type="text" name="username" required value="<?php echo Security::e(Flash::old('username')); ?>">
        </label>
        <label>Email
            <input type="email" name="email" required value="<?php echo Security::e(Flash::old('email')); ?>">
        </label>
        <label>Password
            <input type="password" name="password" required minlength="6">
        </label>
        <label>Role
            <select name="role">
                <option value="parent" <?php echo $role === 'parent' ? 'selected' : ''; ?>>Parent</option>
                <option value="sitter" <?php echo $role === 'sitter' ? 'selected' : ''; ?>>Sitter</option>
            </select>
        </label>
        <button type="submit" class="btn-green">Register</button>
    </form>
</section>