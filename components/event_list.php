<table class="table table-hover shadow-sm align-middle"
    style="font-size: 0.95rem; border-radius: 8px; overflow: hidden;">

    <thead class="table-dark">
        <tr>
            <th style="width: 150px;">Fecha</th>
            <th>Ciudad & Lugar</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)) : ?>
            <tr style="height: 50px;">
                <!-- Fecha -->
                <td class="fw-semibold">
                    <?= date("d/m/Y", strtotime($row['fecha'])) ?>
                </td>

                <!-- Ciudad + Venue -->
                <td>
                    <span class="fw-bold"><?= htmlspecialchars($row['ciudad']) ?></span><br>
                    <span class="text-muted" style="font-size: 0.85rem;">
                        <?= htmlspecialchars($row['lugar']) ?>
                    </span>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>