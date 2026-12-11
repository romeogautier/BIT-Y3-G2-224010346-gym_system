<?php ob_start(); ?>

<div class="nav-header">
    <h2><strong><?= htmlspecialchars($_SESSION['username']) ?></strong>'s Dashboard</h2>
    <p style="color: #666; margin-top: 5px;">Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>!</p>
</div>

<?php if(isset($success)): ?>
    <div class="alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="admin-form">
    <h3>Book a New Session</h3>
    <form method="POST">
        <div class="form-row">
            <!-- Trainer Selection -->
            <div class="form-col">
                <label>Select Trainer</label>
                <select name="trainer_id" id="trainerSelect" required>
                    <option value="" disabled selected>Choose a Trainer</option>
                    <?php foreach($trainers as $t): ?>
                        <option value="<?= $t['trainer_id'] ?>" data-rate="<?= $t['hourly_rate'] ?>">
                            <?= htmlspecialchars($t['full_name']) ?> (<?= htmlspecialchars($t['specialization']) ?>) / RWF <?= number_format($t['hourly_rate']) ?>/hr
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Date & Time -->
            <div class="form-col">
                <label>Date & Time</label>
                <input type="datetime-local" name="session_date" required placeholder="Choose date and Time">
            </div>
            
            <!-- Duration in HOURS -->
            <div class="form-col-small">
                <label>Duration (Hours)</label>
                <input type="number" name="duration" id="durationInput" value="1" required min="0.5" step="0.5">
            </div>

            <!-- Dynamic Price Display in RWF -->
            <div class="form-col-small">
                <label>Total Cost</label>
                <div id="totalCostDisplay" class="price-display">RWF 0</div>
            </div>
            
            <!-- Submit Button -->
            <div>
                <button type="submit" name="book" class="btn-approve" style="padding: 10px 20px; height: 42px;">
                    Book Session
                </button>
            </div>
        </div>
    </form>
</div>

<h3>My Booking History</h3>
<table>
    <thead>
        <tr>
            <th>Trainer</th>
            <th>Date & Time</th>
            <th>Duration</th>
            <th>Total Amount</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if(empty($bookings)): ?>
            <tr>
                <td colspan="5" style="text-align: center; padding: 30px; color: #777;">
                    You have no bookings yet. Book your first session above!
                </td>
            </tr>
        <?php else: ?>
            <?php foreach($bookings as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['trainer_name']) ?></strong></td>
                <td><?= date('M d, Y h:i A', strtotime($b['session_date'])) ?></td>
                <!-- Update history display to show Hours -->
                <td><?= $b['duration'] ?> hr(s)</td>
                <td>RWF <?= number_format($b['amount']) ?></td>
                <td class="status-<?= $b['status'] ?>">
                    <?= ucfirst($b['status']) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php 
$content = ob_get_clean(); 
require __DIR__ . '/layout.php'; 
?>