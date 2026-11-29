<form method="POST" action="" id="logoutForm" class="d-none">
    <input type="hidden" name="auth_action" value="logout">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
</form>
