
<h1>Our Available Drinks!</h1>


<?php if (empty($beverages)): ?>
    <p>SORRY! No drinks are current available.</p>
<?php else: ?>

    <table>
        <tr>
            <th>Name</th>
            <th>Size</th>
            <th>Price</th>
            <th>Availability</th>
        </tr>
        <?php foreach ($beverages as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['name']) ?></td>
                <td><?= htmlspecialchars($b['size']) ?></td>
                <td><?= htmlspecialchars($b['price']) ?></td>
                <td>
                    <?php if (htmlspecialchars($b['available']) === '1'): ?>
                    <p>Available</p>
                <?php else: ?>
                    <p>Sold Out</p>
                <?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
    </table>
    <?php endif; ?>


