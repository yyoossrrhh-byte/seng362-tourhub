<?php
$title = ($booking && isset($booking['id'])) ? 'Edit booking - TourHub' : 'Book a tour - TourHub';
$action = ($booking && isset($booking['id'])) ? 'index.php?r=bookings/edit&id=' . (int) $booking['id'] : 'index.php?r=bookings/new';
$preselect = (int) ($_GET['tour_id'] ?? 0);
?>
<section class="card narrow">
    <h2><?= ($booking && isset($booking['id'])) ? 'Edit booking' : 'Book a tour' ?></h2>
    <?php foreach ($errors as $err): ?>
        <p class="error"><?= e($err) ?></p>
    <?php endforeach; ?>
    <form method="post" action="<?= e($action) ?>" class="js-validate" id="booking-form">
        <label for="tour_id">Tour</label>
        <select id="tour_id" name="tour_id" required>
            <option value="">-- choose a tour --</option>
            <?php foreach ($tours as $t): ?>
                <?php $selected = (int) ($booking['tour_id'] ?? $preselect) === (int) $t['id']; ?>
                <option value="<?= (int) $t['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                    <?= e($t['name']) ?> (<?= e($t['city']) ?>, <?= number_format((float) $t['price'], 2) ?> SAR)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="tour_date">Date</label>
        <input type="date" id="tour_date" name="tour_date"
               value="<?= e($booking['tour_date'] ?? '') ?>" required>

        <label for="people">Number of people (1-10)</label>
        <input type="number" id="people" name="people" min="1" max="10"
               value="<?= e((string) ($booking['people'] ?? 1)) ?>" required>

        <label for="notes">Notes (optional)</label>
        <input type="text" id="notes" name="notes" maxlength="255"
               value="<?= e($booking['notes'] ?? '') ?>">

        <button type="submit">Save booking</button>
    </form>
</section>
