<?php $title = 'My bookings - TourHub'; ?>
<section class="card">
    <div class="row between">
        <h2>My bookings</h2>
        <a class="button" href="index.php?r=bookings/new">+ New booking</a>
    </div>
    <?php if (isset($_GET['saved'])): ?>
        <p class="success">Booking saved.</p>
    <?php endif; ?>
    <?php if (!$bookings): ?>
        <p>You have no bookings yet. <a href="index.php">Browse the tours</a>.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>Date</th><th>Tour</th><th>City</th><th>People</th><th>Total</th><th>Notes</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= e($b['tour_date']) ?></td>
                <td><?= e($b['tour_name']) ?></td>
                <td><?= e($b['city']) ?></td>
                <td><?= (int) $b['people'] ?></td>
                <td><?= number_format((float) $b['price'] * (int) $b['people'], 2) ?> SAR</td>
                <td><?= e($b['notes']) ?></td>
                <td class="actions">
                    <a href="index.php?r=bookings/edit&id=<?= (int) $b['id'] ?>">Edit</a>
                    <form method="post" action="index.php?r=bookings/delete"
                          onsubmit="return confirm('Cancel this booking?');">
                        <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
                        <button type="submit" class="link danger">Cancel</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
