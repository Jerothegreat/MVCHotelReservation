<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Helper to build filter queries
$buildQuery = function($overrides = []) use ($listState) {
    $params = array_merge($listState, $overrides);
    return http_build_query($params);
};

$rangeStart = $totalReservations > 0 ? (($listState['page'] - 1) * $listState['per_page']) + 1 : 0;
$rangeEnd = min($totalReservations, $listState['page'] * $listState['per_page']);
?>

<main>
    <section class="royal-hero admin-hero">
        <div class="royal-hero-overlay"></div>
        <div class="royal-container royal-hero-content">
            <p class="royal-kicker">OPERATIONS DESK</p>
            <h1>Royal Admin Panel</h1>
            <p class="royal-tagline">Manage reservations with precision and grace.</p>
            <p class="admin-summary">
                <?= (int)$totalReservations; ?> active records
                <?php if ($editReservation !== null) : ?>
                    | Editing reservation #<?= (int)$editReservation['id']; ?>
                <?php else : ?>
                    | Browse mode
                <?php endif; ?>
            </p>
        </div>
    </section>

    <section class="royal-section admin-main-section">
        <div class="royal-container admin-layout">
            <?php if (session()->has('message')) : ?>
                <div class="success-box">
                    <div><?= session('message') ?></div>
                </div>
            <?php endif; ?>

            <?php if (session()->has('errors')) : ?>
                <div class="error-box">
                    <?php foreach (session('errors') as $error) : ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($editReservation !== null) : ?>
                <section class="form-card admin-form-card">
                    <div class="royal-heading-wrap admin-heading-wrap">
                        <h2 class="royal-heading">Edit Reservation #<?= (int)$editReservation['id']; ?></h2>
                        <p class="royal-subhead">Adjust guest details and billing inputs.</p>
                    </div>

                    <form method="post" action="<?= base_url('admin/update/' . $editReservation['id']) ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="search" value="<?= esc($listState['search']); ?>">
                        <input type="hidden" name="payment_type_filter" value="<?= esc($listState['payment_type']); ?>">
                        <input type="hidden" name="room_type_filter" value="<?= esc($listState['room_type']); ?>">
                        <input type="hidden" name="from_date_filter" value="<?= esc($listState['from_date']); ?>">
                        <input type="hidden" name="to_date_filter" value="<?= esc($listState['to_date']); ?>">
                        <input type="hidden" name="page" value="<?= (int)$listState['page']; ?>">
                        <input type="hidden" name="per_page" value="<?= (int)$listState['per_page']; ?>">

                        <div class="grid-2">
                            <div class="field-row">
                                <label for="customer_name">Customer Name</label>
                                <input type="text" id="customer_name" name="customer_name" value="<?= esc($editReservation['customer_name']); ?>">
                            </div>
                            <div class="field-row">
                                <label for="contact_number">Contact Number</label>
                                <input type="text" id="contact_number" name="contact_number" value="<?= esc($editReservation['contact_number']); ?>">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="field-row">
                                <label for="from_date">From Date</label>
                                <input type="date" id="from_date" name="from_date" value="<?= esc($editReservation['from_date']); ?>">
                            </div>
                            <div class="field-row">
                                <label for="to_date">To Date</label>
                                <input type="date" id="to_date" name="to_date" value="<?= esc($editReservation['to_date']); ?>">
                            </div>
                        </div>

                        <div class="choices admin-choices">
                            <fieldset class="choice-block admin-choice-block">
                                <legend>Room Type</legend>
                                <?php foreach ($roomTypeOptions as $option) : ?>
                                    <label class="choice-item">
                                        <input type="radio" name="room_type" value="<?= esc($option); ?>" <?= (string)$editReservation['room_type'] === $option ? 'checked' : ''; ?>>
                                        <?= esc($option); ?>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>

                            <fieldset class="choice-block admin-choice-block">
                                <legend>Room Capacity</legend>
                                <?php foreach ($capacityOptions as $option) : ?>
                                    <label class="choice-item">
                                        <input type="radio" name="room_capacity" value="<?= esc($option); ?>" <?= (string)$editReservation['room_capacity'] === $option ? 'checked' : ''; ?>>
                                        <?= esc($option); ?>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>

                            <fieldset class="choice-block admin-choice-block">
                                <legend>Payment Type</legend>
                                <?php foreach ($paymentOptions as $option) : ?>
                                    <label class="choice-item">
                                        <input type="radio" name="payment_type" value="<?= esc($option); ?>" <?= (string)$editReservation['payment_type'] === $option ? 'checked' : ''; ?>>
                                        <?= esc($option); ?>
                                    </label>
                                <?php endforeach; ?>
                            </fieldset>
                        </div>

                        <div class="actions admin-actions">
                            <button type="submit">Update Reservation</button>
                            <a class="btn admin-cancel" href="<?= base_url('admin?' . $buildQuery()); ?>">Cancel</a>
                        </div>
                    </form>
                </section>
            <?php endif; ?>

            <section class="page-card admin-table-section admin-table-card">
                <div class="royal-heading-wrap admin-heading-wrap">
                    <h2 class="royal-heading">Reservation Records</h2>
                    <p class="royal-subhead">Complete booking ledger for all guests.</p>
                </div>

                <form class="admin-table-toolbar" method="get" action="<?= base_url('admin') ?>">
                    <div class="admin-toolbar-main">
                        <div class="admin-search-block">
                            <label for="admin_search">Search Guest</label>
                            <input
                                type="text"
                                id="admin_search"
                                name="search"
                                value="<?= esc($listState['search']); ?>"
                                placeholder="Name, contact number, or ID"
                            >
                        </div>

                        <div class="admin-filter-grid">
                            <div class="admin-filter-item">
                                <label for="admin_payment_filter">Payment</label>
                                <select id="admin_payment_filter" name="payment_type">
                                    <option value="">All Payments</option>
                                    <?php foreach ($paymentOptions as $option) : ?>
                                        <option value="<?= esc($option); ?>" <?= $listState['payment_type'] === $option ? 'selected' : ''; ?>>
                                            <?= esc($option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="admin-filter-item">
                                <label for="admin_room_filter">Room Type</label>
                                <select id="admin_room_filter" name="room_type">
                                    <option value="">All Rooms</option>
                                    <?php foreach ($roomTypeOptions as $option) : ?>
                                        <option value="<?= esc($option); ?>" <?= $listState['room_type'] === $option ? 'selected' : ''; ?>>
                                            <?= esc($option); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="admin-filter-item">
                                <label for="admin_from_filter">From Date</label>
                                <input type="date" id="admin_from_filter" name="from_date" value="<?= esc($listState['from_date']); ?>">
                            </div>

                            <div class="admin-filter-item">
                                <label for="admin_to_filter">To Date</label>
                                <input type="date" id="admin_to_filter" name="to_date" value="<?= esc($listState['to_date']); ?>">
                            </div>

                            <div class="admin-filter-item">
                                <label for="admin_per_page">Rows</label>
                                <select id="admin_per_page" name="per_page">
                                    <?php foreach ($perPageOptions as $option) : ?>
                                        <option value="<?= (int)$option; ?>" <?= $listState['per_page'] === $option ? 'selected' : ''; ?>>
                                            <?= (int)$option; ?> / page
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="admin-toolbar-actions">
                        <button type="submit">Apply Filters</button>
                        <a class="btn admin-clear-filters" href="<?= base_url('admin?page=1&per_page=' . (int)$listState['per_page']); ?>">Clear</a>
                        <p class="admin-result-meta">
                            Showing <?= (int)$rangeStart; ?>-<?= (int)$rangeEnd; ?> of <?= (int)$totalReservations; ?>
                            <?php if ($hasActiveFilters) : ?>
                                <span class="admin-filter-chip">Filtered</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <input type="hidden" name="page" value="1">
                </form>

                <?php if (empty($reservations)) : ?>
                    <div class="page-card admin-empty-state">
                        <p>
                            <?php if ($hasActiveFilters) : ?>
                                No reservations matched your filters. Try widening your search criteria.
                            <?php else : ?>
                                No reservations found. New records will appear here after a booking is completed.
                            <?php endif; ?>
                        </p>
                    </div>
                <?php else : ?>
                    <div class="royal-table-wrap admin-table-wrap">
                        <table class="royal-table admin-table">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Stay</th>
                                <th>Room</th>
                                <th>Payment</th>
                                <th>Billing</th>
                                <th>Reserved At</th>
                                <th class="admin-sticky-action">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($reservations as $reservation) : ?>
                                <tr>
                                    <td><?= (int)$reservation['id']; ?></td>
                                    <td>
                                        <strong class="admin-guest-name"><?= esc((string)$reservation['customer_name']); ?></strong>
                                        <span class="admin-guest-contact"><?= esc((string)$reservation['contact_number']); ?></span>
                                    </td>
                                    <td>
                                        <span class="admin-stay-date"><?= esc((string)$reservation['from_date']); ?></span>
                                        <span class="admin-stay-date"><?= esc((string)$reservation['to_date']); ?></span>
                                        <span class="admin-days-chip"><?= (int)$reservation['no_of_days']; ?> day(s)</span>
                                    </td>
                                    <td>
                                        <span class="admin-room-type"><?= esc((string)$reservation['room_type']); ?></span>
                                        <span class="admin-room-capacity"><?= esc((string)$reservation['room_capacity']); ?></span>
                                    </td>
                                    <td><span class="admin-payment-pill"><?= esc((string)$reservation['payment_type']); ?></span></td>
                                    <td class="admin-billing-cell">
                                        <div class="admin-money-row"><span>Sub</span><strong><?= number_format((float)$reservation['subtotal'], 2); ?></strong></div>
                                        <div class="admin-money-row"><span><?= esc((string)$reservation['adjust_label']); ?></span><strong><?= number_format((float)$reservation['adjust_value'], 2); ?></strong></div>
                                        <div class="admin-money-row total"><span>Total</span><strong><?= number_format((float)$reservation['total_bill'], 2); ?></strong></div>
                                    </td>
                                    <td><?= esc((string)$reservation['reserved_at']); ?></td>
                                    <td class="admin-sticky-action">
                                        <div class="admin-row-actions">
                                            <a class="btn admin-edit-link" href="<?= base_url('admin?edit=' . (int)$reservation['id'] . '&' . $buildQuery()); ?>">Edit</a>
                                            <form method="post" action="<?= base_url('admin/delete/' . (int)$reservation['id']) ?>" onsubmit="return confirm('Delete this reservation?');">
                                                <?= csrf_field() ?>
                                                <button type="submit">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="admin-mobile-cards">
                        <?php foreach ($reservations as $reservation) : ?>
                            <article class="admin-reservation-card">
                                <div class="admin-card-top">
                                    <p class="admin-card-id">Reservation #<?= (int)$reservation['id']; ?></p>
                                    <span class="admin-payment-pill"><?= esc((string)$reservation['payment_type']); ?></span>
                                </div>

                                <p class="admin-card-guest"><?= esc((string)$reservation['customer_name']); ?></p>
                                <p class="admin-card-contact"><?= esc((string)$reservation['contact_number']); ?></p>

                                <div class="admin-card-grid">
                                    <p><span>Stay</span><strong><?= esc((string)$reservation['from_date']); ?> to <?= esc((string)$reservation['to_date']); ?></strong></p>
                                    <p><span>Duration</span><strong><?= (int)$reservation['no_of_days']; ?> day(s)</strong></p>
                                    <p><span>Room</span><strong><?= esc((string)$reservation['room_type']); ?> / <?= esc((string)$reservation['room_capacity']); ?></strong></p>
                                    <p><span>Total Bill</span><strong><?= number_format((float)$reservation['total_bill'], 2); ?></strong></p>
                                    <p><span>Reserved At</span><strong><?= esc((string)$reservation['reserved_at']); ?></strong></p>
                                </div>

                                <div class="admin-card-billing">
                                    <div><span>Subtotal</span><strong><?= number_format((float)$reservation['subtotal'], 2); ?></strong></div>
                                    <div><span><?= esc((string)$reservation['adjust_label']); ?></span><strong><?= number_format((float)$reservation['adjust_value'], 2); ?></strong></div>
                                </div>

                                <div class="admin-row-actions admin-card-actions">
                                    <a class="btn admin-edit-link" href="<?= base_url('admin?edit=' . (int)$reservation['id'] . '&' . $buildQuery()); ?>">Edit</a>
                                    <form method="post" action="<?= base_url('admin/delete/' . (int)$reservation['id']) ?>">
                                        <?= csrf_field() ?>
                                        <button type="submit">Delete</button>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($pager) : ?>
                        <nav class="admin-pagination" aria-label="Reservation pages">
                            <?= $pager->links('default', 'default_full') ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </div>
    </section>
</main>
<?= $this->endSection() ?>
