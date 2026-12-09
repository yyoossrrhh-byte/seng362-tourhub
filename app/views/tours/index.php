<?php $title = 'Local tours - TourHub'; ?>
<section>
    <h2>Explore local tours</h2>
    <p>Browse guided tours around the Kingdom and book the one you like.</p>
    <div class="grid">
        <?php foreach ($tours as $t): ?>
            <article class="tour-card">
                <h3><?= e($t['name']) ?></h3>
                <p class="city"><?= e($t['city']) ?> - <?= (int) $t['duration_hours'] ?> hours</p>
                <p><?= e($t['description']) ?></p>
                <p class="price"><?= number_format((float) $t['price'], 2) ?> SAR / person</p>
                <a class="button" href="index.php?r=bookings/new&tour_id=<?= (int) $t['id'] ?>">Book this tour</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
