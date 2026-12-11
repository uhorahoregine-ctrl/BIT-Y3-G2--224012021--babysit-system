<!-- pages/dashboard.php -->
<?php use App\Support\Security; $csrf = Security::csrfToken(); ?>

<section class="box">
    <div class="top-row">
        <h2>Babysitters</h2>
        <button type="button" id="open-add-sitter-btn" class="btn-green">+ Add Babysitter</button>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Phone</th><th>Rate</th><th>Exp</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($sitters)): ?>
                <tr><td colspan="7">No babysitters found.</td></tr>
            <?php else: ?>
                <?php foreach ($sitters as $s): ?>
                    <tr>
                        <td>#<?php echo (int)$s['sitter_id']; ?></td>
                        <td><?php echo Security::e($s['full_name']); ?></td>
                        <td><?php echo Security::e($s['phone']); ?></td>
                        <td>$<?php echo number_format((float)$s['hourly_rate'], 2); ?></td>
                        <td><?php echo (int)$s['experience_years']; ?> yrs</td>
                        <td><?php echo (int)$s['is_available'] === 1 ? 'Available' : 'Unavailable'; ?></td>
                        <td class="act-cell">
                            <button
                                type="button"
                                class="edit-link edit-sitter-btn"
                                data-id="<?php echo (int)$s['sitter_id']; ?>"
                                data-name="<?php echo Security::e($s['full_name']); ?>"
                                data-phone="<?php echo Security::e($s['phone']); ?>"
                                data-rate="<?php echo Security::e((string)$s['hourly_rate']); ?>"
                                data-exp="<?php echo (int)$s['experience_years']; ?>"
                                data-available="<?php echo (int)$s['is_available']; ?>"
                            >Edit</button>
                            <form action="index.php?route=dashboard" method="POST" class="inline-form ask-delete">
                                <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
                                <input type="hidden" name="action" value="delete_sitter">
                                <input type="hidden" name="sitter_id" value="<?php echo (int)$s['sitter_id']; ?>">
                                <button type="submit" class="btn-red" data-confirm="Delete this babysitter? Blocked if booked by a parent.">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<!-- Modal for Adding & Editing Babysitter -->
<div id="sitter-modal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="sitter-modal-title">
        <div class="modal-head">
            <h2 id="sitter-modal-title">Add Babysitter</h2>
            <button type="button" id="close-sitter-modal" class="modal-close-btn" aria-label="Close modal">&times;</button>
        </div>

        <form action="index.php?route=dashboard" method="POST" class="form-grid" id="sitter-modal-form">
            <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
            <input type="hidden" name="action" id="sitter-form-action" value="add_sitter">
            <input type="hidden" name="sitter_id" id="sitter-form-id" value="">

            <label>Full Name 
                <input type="text" name="full_name" id="sitter-full-name" required>
            </label>

            <label>Phone 
                <input type="text" name="phone" id="sitter-phone" required>
            </label>

            <label>Hourly Rate ($) 
                <input type="number" step="0.01" min="0.01" name="hourly_rate" id="sitter-rate" required>
            </label>

            <label>Experience (Years) 
                <input type="number" min="0" name="experience_years" id="sitter-exp" value="1" required>
            </label>

            <label class="chk-row span-all">
                <input type="checkbox" name="is_available" id="sitter-available" value="1" checked>
                Available for booking
            </label>

            <div class="span-all">
                <button type="submit" id="sitter-submit-btn" class="btn-green">Add</button>
                <button type="button" id="cancel-sitter-modal" class="btn-gray">Cancel</button>
            </div>
        </form>
    </div>
</div>

<section class="box">
    <h2>Bookings</h2>
    <table class="tbl">
        <thead>
            <tr>
                <th>ID</th><th>Parent</th><th>Babysitter</th><th>Start</th><th>End</th><th>Total</th><th>Status</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($bookings)): ?>
                <tr><td colspan="8">No bookings found.</td></tr>
            <?php else: ?>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td>#<?php echo (int)$b['booking_id']; ?></td>
                        <td><?php echo Security::e($b['parent_name']); ?></td>
                        <td><?php echo Security::e($b['sitter_name']); ?></td>
                        <td><?php echo Security::e($b['start_time']); ?></td>
                        <td><?php echo Security::e($b['end_time']); ?></td>
                        <td>$<?php echo number_format((float)$b['total'], 2); ?></td>
                        <td>
                            <form action="index.php?route=dashboard" method="POST" class="inline-form">
                                <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="booking_id" value="<?php echo (int)$b['booking_id']; ?>">
                                <select name="status">
                                    <?php foreach (['Pending', 'Confirmed', 'Paid', 'Cancelled'] as $st): ?>
                                        <option value="<?php echo $st; ?>" <?php echo $b['status'] === $st ? 'selected' : ''; ?>><?php echo $st; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn-green btn-sm">Save</button>
                            </form>
                        </td>
                        <td>
                            <form action="index.php?route=dashboard" method="POST" class="inline-form ask-delete">
                                <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
                                <input type="hidden" name="action" value="delete_booking">
                                <input type="hidden" name="booking_id" value="<?php echo (int)$b['booking_id']; ?>">
                                <button type="submit" class="btn-red" data-confirm="Delete this booking?">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<section class="box">
    <div class="top-row">
        <h2>Parents</h2>
        <form action="index.php?route=dashboard" method="POST" class="inline-form ask-delete">
            <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
            <input type="hidden" name="action" value="delete_all_parents">
            <button type="submit" class="btn-red" data-confirm="Delete ALL parents and their bookings?">Delete All</button>
        </form>
    </div>
    <table class="tbl">
        <thead>
            <tr>
                <th>ID</th><th>User ID</th><th>Full Name</th><th>Phone</th><th>Address</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($parents)): ?>
                <tr><td colspan="6">No parents found.</td></tr>
            <?php else: ?>
                <?php foreach ($parents as $p): ?>
                    <tr>
                        <td>#<?php echo (int)$p['parent_id']; ?></td>
                        <td>#<?php echo (int)$p['user_id']; ?></td>
                        <td><?php echo Security::e($p['full_name']); ?></td>
                        <td><?php echo Security::e($p['phone']); ?></td>
                        <td><?php echo Security::e($p['address']); ?></td>
                        <td>
                            <form action="index.php?route=dashboard" method="POST" class="inline-form ask-delete">
                                <input type="hidden" name="csrf_token" value="<?php echo Security::e($csrf); ?>">
                                <input type="hidden" name="action" value="delete_parent">
                                <input type="hidden" name="parent_id" value="<?php echo (int)$p['parent_id']; ?>">
                                <button type="submit" class="btn-red" data-confirm="Delete this parent?">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>