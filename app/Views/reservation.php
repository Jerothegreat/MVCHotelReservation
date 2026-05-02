<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<main class="bg-surface text-textlight font-crimson">
	<section class="relative h-[307px] flex flex-col items-center justify-center text-center px-6 overflow-hidden">
		<div class="absolute inset-0 z-0">
			<div class="w-full h-full bg-cover bg-center opacity-30 grayscale" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBaaEWF4eyxT3Xv2FTIGTgJwDLI8de4PDxSqu3ihp7nnasw1zzdEZapzmkSpLKGnU2uP-wDI-Hx4x8lDO0qyBLkwQ60BlC6BeMIIgJpgWq6mDgNF3tnKCTX3lGMcm4uPx0G9sNJ6NnuhAA_vCmSm_E8XK5ExTFgc0cvlsd_I_X1pBxNHpXDFG2R5flyjQGNWvQXYOnvwb38_RFg8-k-EfXaYW9SqVY8RJ9SmKok3Ebw-fbjwDT369ga7Xq_UxnnxIilMv0bT15XFRI');"></div>
			<div class="absolute inset-0 royal-hero-gradient"></div>
		</div>
		<div class="relative z-10" style="animation: riseIn 0.8s ease;">
			<h1 class="font-cinzeldec text-4xl md:text-5xl lg:text-6xl text-textgold tracking-[0.2em] mb-4">RESERVE A CHAMBER</h1>
			<p class="font-crimson italic text-lg md:text-xl text-textsoft max-w-2xl mx-auto">Complete the scroll below to secure your quarters.</p>
		</div>
	</section>

	<section class="max-w-5xl mx-auto px-6 py-12">
		<div class="mb-12 p-6 bg-[#151518] border border-[#c8922a]/40 rounded-sm relative overflow-hidden">
			<div class="absolute top-0 left-0 w-1 h-full bg-[#c8922a]"></div>
			<div class="pl-4">
				<h3 class="font-cinzel text-textgold text-sm tracking-widest mb-2">BY ROYAL DECREE</h3>
				<p class="font-crimson text-textlight leading-relaxed">
					Cash payments receive <span class="text-textgold font-bold">10% favour</span> for 3-5 nights, and <span class="text-textgold font-bold">15% favour</span> for 6 nights or more. Cheque adds 5%. Credit Card adds 10%.
				</p>
			</div>
		</div>

		<section id="reservation-form-section" class="bg-surface2 border border-[#c8922a]/20 shadow-2xl p-8 md:p-12" <?= $showBilling ? 'style="display:none;"' : '' ?>>
			<?php if (!empty($errors)) : ?>
				<div class="error-box mb-8" id="error-box">
					<?php foreach ($errors as $error) : ?>
						<div><?= esc($error) ?></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<form id="reservation-form" method="post" action="<?= base_url('reservation/submit') ?>" class="space-y-12">
                <?= csrf_field() ?>
				<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
					<div class="space-y-2">
						<label class="font-cinzel text-xs tracking-widest text-textsoft" for="customer_name">GUEST NAME</label>
						<input class="royal-input w-full px-4 py-3 font-crimson text-lg rounded-sm transition-all" id="customer_name" name="customer_name" placeholder="Enter full title and name" type="text" maxlength="90" autocomplete="name" required value="<?= esc($formData['customer_name']) ?>">
					</div>
					<div class="space-y-2">
						<label class="font-cinzel text-xs tracking-widest text-textsoft" for="contact_number">CONTACT NUMBER</label>
						<input class="royal-input w-full px-4 py-3 font-crimson text-lg rounded-sm transition-all" id="contact_number" name="contact_number" placeholder="+63 912 345 6789" type="text" maxlength="20" inputmode="tel" autocomplete="tel" pattern="[0-9+()\-\s]{7,20}" required value="<?= esc($formData['contact_number']) ?>">
					</div>
				</div>

				<div class="space-y-6">
					<div class="flex items-center gap-4">
						<div class="h-px flex-1 bg-[#c8922a]/20"></div>
						<h2 class="font-cinzel text-textgold tracking-[0.3em] text-sm px-4">DATES OF STAY</h2>
						<div class="h-px flex-1 bg-[#c8922a]/20"></div>
					</div>
					<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
						<div class="royal-date-card p-5 bg-[#151518] border border-[#c8922a]/15">
							<label class="font-cinzel text-xs tracking-widest text-textgold mb-2 block" for="check_in">CHECK-IN</label>
							<input class="royal-input w-full px-4 py-3 text-lg" type="date" id="check_in" name="check_in" min="<?= date('Y-m-d') ?>" required value="<?= esc($formData['check_in']) ?>">
							<p class="text-textsoft text-sm mt-2">Arrive any time after 2:00 PM.</p>
						</div>
						<div class="royal-date-card p-5 bg-[#151518] border border-[#c8922a]/15">
							<label class="font-cinzel text-xs tracking-widest text-textgold mb-2 block" for="check_out">CHECK-OUT</label>
							<input class="royal-input w-full px-4 py-3 text-lg" type="date" id="check_out" name="check_out" min="<?= date('Y-m-d') ?>" required value="<?= esc($formData['check_out']) ?>">
							<p class="text-textsoft text-sm mt-2">Departure before 12:00 PM.</p>
						</div>
					</div>
					<div class="royal-stay-chip bg-primary/10 border border-primary/20 text-primary p-2 text-center text-xs font-cinzel" id="stay-nights">Select dates to view total nights.</div>
				</div>

				<div class="grid grid-cols-1 lg:grid-cols-3 gap-12 pt-4">
					<div class="space-y-6">
						<h3 class="font-cinzel text-xs tracking-widest text-textgold border-b border-[#c8922a]/20 pb-2">CHAMBER TYPE</h3>
						<div class="space-y-4">
							<?php foreach (['Suite', 'De Luxe', 'Regular'] as $type): ?>
							<label class="flex items-center gap-3 cursor-pointer group">
								<input class="w-4 h-4 text-[#c8922a] bg-[#131316] border-[#c8922a]/40 focus:ring-offset-[#1e1e24] focus:ring-[#c8922a]" name="room_type" type="radio" value="<?= $type ?>" <?= $formData['room_type'] === $type ? 'checked' : '' ?>>
								<span class="font-crimson text-textlight group-hover:text-textgold transition-colors"><?= $type ?></span>
							</label>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="space-y-6">
						<h3 class="font-cinzel text-xs tracking-widest text-textgold border-b border-[#c8922a]/20 pb-2">CAPACITY</h3>
						<div class="space-y-4">
							<?php foreach (['Family', 'Double', 'Single'] as $capacity): ?>
							<label class="flex items-center gap-3 cursor-pointer group">
								<input class="w-4 h-4 text-[#c8922a] bg-[#131316] border-[#c8922a]/40 focus:ring-offset-[#1e1e24] focus:ring-[#c8922a]" name="room_capacity" type="radio" value="<?= $capacity ?>" <?= $formData['room_capacity'] === $capacity ? 'checked' : '' ?>>
								<span class="font-crimson text-textlight group-hover:text-textgold transition-colors"><?= $capacity ?></span>
							</label>
							<?php endforeach; ?>
						</div>
					</div>

					<div class="space-y-6">
						<h3 class="font-cinzel text-xs tracking-widest text-textgold border-b border-[#c8922a]/20 pb-2">PAYMENT METHOD</h3>
						<div class="space-y-4">
							<?php foreach (['Cash', 'Cheque', 'Credit Card'] as $method): ?>
							<label class="flex items-center gap-3 cursor-pointer group">
								<input class="w-4 h-4 text-[#c8922a] bg-[#131316] border-[#c8922a]/40 focus:ring-offset-[#1e1e24] focus:ring-[#c8922a]" name="payment_type" type="radio" value="<?= $method ?>" <?= $formData['payment_type'] === $method ? 'checked' : '' ?>>
								<span class="font-crimson text-textlight group-hover:text-textgold transition-colors"><?= $method ?></span>
							</label>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="royal-preview-card bg-[#1a1a1f] border border-dashed border-primary/30 p-8 mt-12" id="price-preview-card">
					<div class="border-b border-primary/10 pb-4 mb-6">
						<h3 class="font-cinzel text-primary text-sm tracking-[0.2em]">ESTIMATED BILL PREVIEW</h3>
						<p class="font-crimson italic text-textsoft text-sm">Final billed amount is confirmed after form submission.</p>
					</div>
					<div class="grid gap-4 mb-6">
						<div class="flex justify-between font-crimson text-textlight">
							<span>Rate / Night</span>
							<strong id="preview-rate">-</strong>
						</div>
						<div class="flex justify-between font-crimson text-textlight">
							<span>No. of Nights</span>
							<strong id="preview-nights">-</strong>
						</div>
						<div class="flex justify-between font-crimson text-textlight">
							<span>Sub-Total</span>
							<strong id="preview-subtotal">-</strong>
						</div>
						<div class="flex justify-between font-crimson text-textlight">
							<span id="preview-adjust-label">Adjustment</span>
							<strong id="preview-adjust-value">-</strong>
						</div>
					</div>
					<div class="flex justify-between border-t border-primary/30 pt-4 font-cinzel text-primary font-bold text-lg">
						<span>Estimated Total</span>
						<strong id="preview-total">-</strong>
					</div>
					<p class="font-crimson text-textsoft text-xs text-center mt-6" id="preview-helper">Select stay dates, room type, capacity, and payment method to generate estimate.</p>
				</div>

				<div class="flex flex-col md:flex-row gap-6 pt-12">
					<button class="flex-1 bg-[#c8922a] text-[#0d0d0f] font-cinzel font-bold py-4 tracking-widest hover:bg-[#e0a83a] transition-all transform active:scale-95" type="submit">
						CONFIRM RESERVATION
					</button>
					<button class="flex-1 border border-[#c8922a] text-[#c8922a] font-cinzel font-bold py-4 tracking-widest hover:bg-[#c8922a]/10 transition-all transform active:scale-95" type="button" onclick="clearEntry()">
						CLEAR THE SCROLL
					</button>
				</div>
			</form>
		</section>

		<section id="billing-section" class="bg-surface2 border border-[#c8922a]/20 shadow-2xl p-8 md:p-12" <?= $showBilling ? '' : 'style="display:none;"' ?>>
			<?php if ($billing !== null) : ?>
				<h2 class="font-cinzel text-textgold tracking-[0.2em] text-2xl mb-8 text-center">RESERVATION BILLING INFORMATION</h2>
				<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
					<div class="bg-[#151518] border border-[#c8922a]/30 p-5">
						<p><span class="text-textsoft">Customer Name:</span> <strong class="text-textlight"><?= esc($billing['customer_name']) ?></strong></p>
						<p><span class="text-textsoft">Contact Number:</span> <strong class="text-textlight"><?= esc($billing['contact_number']) ?></strong></p>
						<p><span class="text-textsoft">Date Reserved:</span> <strong class="text-textlight"><?= date('F j, Y', strtotime($billing['reserved_at'])) ?></strong></p>
						<p><span class="text-textsoft">Time:</span> <strong class="text-textlight"><?= date('h:i:s A', strtotime($billing['reserved_at'])) ?></strong></p>
					</div>
					<div class="bg-[#151518] border border-[#c8922a]/30 p-5">
						<p><span class="text-textsoft">Reservation From:</span> <strong class="text-textlight"><?= date('F j, Y', strtotime($billing['from_date'])) ?></strong></p>
						<p><span class="text-textsoft">Reservation To:</span> <strong class="text-textlight"><?= date('F j, Y', strtotime($billing['to_date'])) ?></strong></p>
						<p><span class="text-textsoft">Room Type:</span> <strong class="text-textlight"><?= esc($billing['room_type']) ?></strong></p>
						<p><span class="text-textsoft">Room Capacity:</span> <strong class="text-textlight"><?= esc($billing['room_capacity']) ?></strong></p>
						<p><span class="text-textsoft">Payment Type:</span> <strong class="text-textlight"><?= esc($billing['payment_type']) ?></strong></p>
					</div>
				</div>

				<div class="overflow-x-auto">
					<table class="w-full border border-[#c8922a]/25 text-left">
						<thead class="bg-[#151518]">
							<tr>
								<th class="px-4 py-3 font-cinzel tracking-widest text-textgold text-sm" colspan="2">BILLING STATEMENTS</th>
							</tr>
						</thead>
						<tbody>
							<tr class="border-t border-[#c8922a]/20">
								<td class="px-4 py-3">No. of Days</td>
								<td class="px-4 py-3"><?= $billing['days'] ?></td>
							</tr>
							<tr class="border-t border-[#c8922a]/20">
								<td class="px-4 py-3">Sub-Total</td>
								<td class="px-4 py-3"><?= number_format($billing['subtotal'], 2) ?></td>
							</tr>
							<tr class="border-t border-[#c8922a]/20">
								<td class="px-4 py-3"><?= esc($billing['adjust_label']) ?></td>
								<td class="px-4 py-3"><?= number_format($billing['adjust_value'], 2) ?></td>
							</tr>
						</tbody>
						<tfoot>
							<tr class="border-t border-[#c8922a]/30 bg-[#151518]">
								<th class="px-4 py-3 font-cinzel tracking-wider">Total Bill</th>
								<th class="px-4 py-3 font-cinzel tracking-wider"><?= number_format($billing['total_bill'], 2) ?></th>
							</tr>
						</tfoot>
					</table>
				</div>

				<div class="flex flex-col md:flex-row gap-6 pt-10">
					<a class="flex-1 text-center bg-[#c8922a] text-[#0d0d0f] font-cinzel font-bold py-4 tracking-widest hover:bg-[#e0a83a] transition-all" href="<?= base_url('/') ?>">HOME</a>
					<a class="flex-1 text-center border border-[#c8922a] text-[#c8922a] font-cinzel font-bold py-4 tracking-widest hover:bg-[#c8922a]/10 transition-all" href="<?= base_url('reservation') ?>">BACK</a>
				</div>
			<?php endif; ?>
		</section>
	</section>
</main>
<?= $this->endSection() ?>

<?= $this->section('footer_scripts') ?>
<script>
const ROOM_RATES = {
    'Single': { 'Regular': 100, 'De Luxe': 300, 'Suite': 500 },
    'Double': { 'Regular': 200, 'De Luxe': 500, 'Suite': 800 },
    'Family': { 'Regular': 500, 'De Luxe': 750, 'Suite': 1000 }
};

function toCurrency(value) {
	if (typeof value !== 'number' || !isFinite(value)) {
		return '-';
	}

	return value.toLocaleString('en-PH', {
		minimumFractionDigits: 2,
		maximumFractionDigits: 2
	});
}

function getSelectedValue(name) {
	var checked = document.querySelector('input[name="' + name + '"]:checked');
	return checked ? checked.value : '';
}

function getNightsCount() {
	var checkInInput = document.getElementById('check_in');
	var checkOutInput = document.getElementById('check_out');
	if (!checkInInput || !checkOutInput || !checkInInput.value || !checkOutInput.value) {
		return 0;
	}

	var checkInDate = new Date(checkInInput.value + 'T00:00:00');
	var checkOutDate = new Date(checkOutInput.value + 'T00:00:00');
	var diffMs = checkOutDate.getTime() - checkInDate.getTime();
	var nights = Math.round(diffMs / 86400000);
	return nights > 0 ? nights : 0;
}

function updatePricePreview() {
	var rateField = document.getElementById('preview-rate');
	var nightsField = document.getElementById('preview-nights');
	var subtotalField = document.getElementById('preview-subtotal');
	var adjustLabelField = document.getElementById('preview-adjust-label');
	var adjustValueField = document.getElementById('preview-adjust-value');
	var totalField = document.getElementById('preview-total');
	var helperField = document.getElementById('preview-helper');
	if (!rateField || !nightsField || !subtotalField || !adjustLabelField || !adjustValueField || !totalField || !helperField) {
		return;
	}

	var roomType = getSelectedValue('room_type');
	var roomCapacity = getSelectedValue('room_capacity');
	var paymentType = getSelectedValue('payment_type');
	var nights = getNightsCount();

	if (!roomType || !roomCapacity || !paymentType || nights < 1) {
		rateField.textContent = '-';
		nightsField.textContent = nights > 0 ? String(nights) : '-';
		subtotalField.textContent = '-';
		adjustLabelField.textContent = 'Adjustment';
		adjustValueField.textContent = '-';
		totalField.textContent = '-';
		helperField.textContent = 'Select stay dates, room type, capacity, and payment method to generate estimate.';
		return;
	}

	var ratePerDay = ROOM_RATES[roomCapacity] && ROOM_RATES[roomCapacity][roomType] ? Number(ROOM_RATES[roomCapacity][roomType]) : 0;
	if (ratePerDay <= 0) {
		helperField.textContent = 'Selected room combination has no rate configured yet.';
		rateField.textContent = '-';
		nightsField.textContent = String(nights);
		subtotalField.textContent = '-';
		adjustLabelField.textContent = 'Adjustment';
		adjustValueField.textContent = '-';
		totalField.textContent = '-';
		return;
	}

	var subtotal = ratePerDay * nights;
	var adjustLabel = 'Discount';
	var adjustValue = 0;
	var total = subtotal;

	if (paymentType === 'Cash') {
		if (nights >= 6) {
			adjustValue = subtotal * 0.15;
		} else if (nights >= 3) {
			adjustValue = subtotal * 0.10;
		}
		total = subtotal - adjustValue;
	} else if (paymentType === 'Cheque') {
		adjustLabel = 'Additional Charge';
		adjustValue = subtotal * 0.05;
		total = subtotal + adjustValue;
	} else if (paymentType === 'Credit Card') {
		adjustLabel = 'Additional Charge';
		adjustValue = subtotal * 0.10;
		total = subtotal + adjustValue;
	}

	rateField.textContent = toCurrency(ratePerDay);
	nightsField.textContent = String(nights);
	subtotalField.textContent = toCurrency(subtotal);
	adjustLabelField.textContent = adjustLabel;
	adjustValueField.textContent = toCurrency(adjustValue);
	totalField.textContent = toCurrency(total);
	helperField.textContent = paymentType === 'Cash' ? 'Cash discount is automatically estimated based on selected number of nights.' : 'Surcharge estimate applied based on selected payment method.';
}

function clearEntry() {
	var form = document.getElementById('reservation-form');
	if (!form) {
		return;
	}

	var textInputs = form.querySelectorAll('input[type="text"], input[type="date"]');
	textInputs.forEach(function(input) {
		input.value = '';
	});

	var radios = form.querySelectorAll('input[type="radio"]');
	radios.forEach(function(radio) {
		radio.checked = false;
	});

	var errorBox = document.getElementById('error-box');
	if (errorBox) {
		errorBox.style.display = 'none';
	}

	var stayNights = document.getElementById('stay-nights');
	if (stayNights) {
		stayNights.textContent = 'Select dates to view total nights.';
	}

	updatePricePreview();
}

function updateStayNights() {
	var checkInInput = document.getElementById('check_in');
	var checkOutInput = document.getElementById('check_out');
	var stayNights = document.getElementById('stay-nights');
	if (!checkInInput || !checkOutInput || !stayNights) {
		return;
	}

	if (checkInInput.value) {
		var checkInDate = new Date(checkInInput.value);
		var minCheckoutDate = new Date(checkInDate.getTime() + 86400000);
		var minYear = minCheckoutDate.getFullYear();
		var minMonth = String(minCheckoutDate.getMonth() + 1).padStart(2, '0');
		var minDay = String(minCheckoutDate.getDate()).padStart(2, '0');
		checkOutInput.min = minYear + '-' + minMonth + '-' + minDay;
	}

	if (!checkInInput.value || !checkOutInput.value) {
		stayNights.textContent = 'Select dates to view total nights.';
		return;
	}

	var checkInDate = new Date(checkInInput.value + 'T00:00:00');
	var checkOutDate = new Date(checkOutInput.value + 'T00:00:00');
	var diffMs = checkOutDate.getTime() - checkInDate.getTime();
	var nights = Math.round(diffMs / 86400000);
	if (nights > 0) {
		stayNights.textContent = nights + (nights === 1 ? ' night stay' : ' nights stay');
	} else {
		stayNights.textContent = 'Check-out must be after check-in.';
	}

	updatePricePreview();
}

document.addEventListener('DOMContentLoaded', function() {
	var form = document.getElementById('reservation-form');
	var checkInInput = document.getElementById('check_in');
	var checkOutInput = document.getElementById('check_out');

	if (!form || !checkInInput || !checkOutInput) {
		return;
	}

	updateStayNights();

	var pricingInputs = form.querySelectorAll('input[name="room_type"], input[name="room_capacity"], input[name="payment_type"]');
	pricingInputs.forEach(function(input) {
		input.addEventListener('change', function() {
			updatePricePreview();
		});
	});

	checkInInput.addEventListener('change', function() {
		updateStayNights();
	});

	checkOutInput.addEventListener('change', function() {
		updateStayNights();
	});

	updatePricePreview();
});
</script>
<?= $this->endSection() ?>
