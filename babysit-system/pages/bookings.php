<!-- pages/bookings.php -->
<?php use App\Support\Flash; use App\Support\Security; ?>
<section class="box">
    <h2>Search Babysitters</h2>
    <div class="search-row">
        <input type="text" id="sitter-search" placeholder="Search by name or starting letter...">
        <button type="button" id="confirm-search" class="btn-green">Confirm Search</button>
        <button type="button" id="reset-search" class="btn-gray">Reset</button>
    </div>

    <table class="tbl">
        <thead>
            <tr>
                <th>ID</th><th>Babysitter</th><th>Rate/Hr</th><th>Experience</th><th>Phone</th><th>Action</th>
            </tr>
        </thead>
        <tbody id="sitters-tbody">
            <?php foreach ($sitters as $s): ?>
                <tr>
                    <td>#<?php echo (int)$s['sitter_id']; ?></td>
                    <td><?php echo Security::e($s['full_name']); ?></td>
                    <td>$<?php echo number_format((float)$s['hourly_rate'], 2); ?></td>
                    <td><?php echo (int)$s['experience_years']; ?> yrs</td>
                    <td><?php echo Security::e($s['phone']); ?></td>
                    <td>
                        <button
                            type="button"
                            class="btn-green btn-sm select-sitter"
                            data-id="<?php echo (int)$s['sitter_id']; ?>"
                            data-name="<?php echo Security::e($s['full_name']); ?>"
                            data-rate="<?php echo Security::e((string)$s['hourly_rate']); ?>"
                        >Select</button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="box">
    <h2>New Booking</h2>
    <form action="index.php?route=bookings" method="POST" class="form-grid" id="booking-form">
        <input type="hidden" name="csrf_token" value="<?php echo Security::e(Security::csrfToken()); ?>">
        <label>Babysitter *
            <select name="sitter_id" id="sitter-select" required>
                <option value="">-- Choose Babysitter --</option>
                <?php foreach ($sitters as $s): ?>
                    <option
                        value="<?php echo (int)$s['sitter_id']; ?>"
                        data-rate="<?php echo Security::e((string)$s['hourly_rate']); ?>"
                        <?php echo Flash::old('sitter_id') === (string)$s['sitter_id'] ? 'selected' : ''; ?>
                    >
                        <?php echo Security::e($s['full_name']); ?> ($<?php echo number_format((float)$s['hourly_rate'], 2); ?>/hr)
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Start Time *
            <input type="datetime-local" name="start_time" id="start-time" required value="<?php echo Security::e(Flash::old('start_time')); ?>">
        </label>
        <label>End Time *
            <input type="datetime-local" name="end_time" id="end-time" required value="<?php echo Security::e(Flash::old('end_time')); ?>">
        </label>
        <div class="span-all">
            <button type="submit" class="btn-green">Confirm Booking</button>
        </div>
    </form>
    <div id="booking-summary" class="summary">No babysitter selected yet.</div>
</section>

<section class="box">
    <h2>My Bookings</h2>
    <table class="tbl">
        <thead>
            <tr>
                <th>ID</th><th>Babysitter</th><th>Start</th><th>End</th><th>Total</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($myBookings)): ?>
                <tr><td colspan="6">No bookings yet.</td></tr>
            <?php else: ?>
                <?php foreach ($myBookings as $b): ?>
                    <tr>
                        <td>#<?php echo (int)$b['booking_id']; ?></td>
                        <td><?php echo Security::e($b['sitter_name']); ?></td>
                        <td><?php echo Security::e($b['start_time']); ?></td>
                        <td><?php echo Security::e($b['end_time']); ?></td>
                        <td>$<?php echo number_format((float)$b['total'], 2); ?></td>
                        <td><?php echo Security::e($b['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>