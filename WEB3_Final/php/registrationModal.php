<div class="modal fade modal-lg" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="registrationModalLabel">Create an EduSource Jamaica Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <input type="hidden" name="auth_action" value="register">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="mb-3">
                        <label for="firstNameLabel" class="form-label">First Name</label>
                        <input type="text" class="form-control" name="firstNameLabel" id="firstNameLabel" required maxlength="100" autocomplete="given-name">
                    </div>
                    <div class="mb-3">
                        <label for="lastNameLabel" class="form-label">Last Name</label>
                        <input type="text" class="form-control" name="lastNameLabel" id="lastNameLabel" required maxlength="100" autocomplete="family-name">
                    </div>
                    <div class="mb-3">
                        <label for="emailAddLabel" class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="emailAddLabel" id="emailAddLabel" required maxlength="190" autocomplete="email">
                    </div>
                    <div class="mb-3">
                        <label for="passwordMainLabel" class="form-label">Password (minimum 8 characters)</label>
                        <input type="password" class="form-control" name="passwordMainLabel" id="passwordMainLabel" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="mb-3">
                        <label for="passwordConLabel" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="passwordConLabel" id="passwordConLabel" required minlength="8" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>