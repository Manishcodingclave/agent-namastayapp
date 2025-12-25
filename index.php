<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2196f3">
    <link rel="manifest" href="/manifest.json">
    <title>Namastaysapp Booking Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at 10% 20%, #f0f6ff 0, #f0f6ff 35%, #e8eef8 65%, #dce5f6 100%);
            min-height: 100vh;
            color: #1f2a44;
        }
        .brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .booking-shell {
            max-width: 960px;
            margin: 2.5rem auto;
        }
        .card-elevated {
            border: none;
            box-shadow: 0 12px 30px rgba(0, 38, 94, 0.12);
            border-radius: 18px;
            overflow: hidden;
        }
        .hero {
            background: linear-gradient(135deg, #0d6efd, #461d74);
            color: #fff;
            padding: 1.25rem 1.5rem;
        }
        .flip-switch {
            display: flex;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.75rem;
            margin: 1.25rem 0;
            gap: 0.25rem;
            padding: 0.35rem;
        }
        .flip-switch .nav-link {
            flex: 1;
            border-radius: 0.6rem;
            color: #495057;
            font-weight: 600;
        }
        .flip-switch .nav-link.active {
            background-color: #0d6efd !important;
            color: #fff !important;
        }
        .form-label {
            font-weight: 600;
        }
        .sub-label {
            color: #6c757d;
            font-size: 0.95rem;
        }
        .badge-soft {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }
        .cta-btn {
            background: #461d74;
            color: #fff;
            border: none;
            padding: 0.75rem;
            font-weight: 700;
        }
        .cta-btn:hover {
            background: #3a165f;
            color: #fff;
        }
        .logo-bar {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 24px rgba(0, 38, 94, 0.08);
            padding: 0.9rem 1.1rem;
            margin-bottom: 1rem;
        }
        .logo-bar .row {
            flex-wrap: nowrap;
            gap: 0.75rem;
        }
        .logo-bar img {
            width: 72px;
            height: auto;
        }
        .logo-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: nowrap;
        }
        .agent-wrapper {
            position: relative;
        }
        .agent-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
            z-index: 10;
            display: none;
            max-height: 220px;
            overflow-y: auto;
        }
        .agent-suggestions .suggestion-option {
            width: 100%;
            text-align: left;
            border: none;
            background: transparent;
            padding: 0.65rem 0.75rem;
        }
        .agent-suggestions .suggestion-option:hover {
            background: #f0f4ff;
        }
        .agent-meta {
            font-size: 0.85rem;
            color: #6c757d;
        }
        @media (max-width: 576px) {
            .booking-shell {
                margin: 1rem;
            }
        }
        /* Remove number spinners */
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type="number"] { -moz-appearance: textfield; }
    </style>
</head>
<body>
<div class="booking-shell">
    <div class="logo-bar">
        <div class="row align-items-center justify-content-between flex-nowrap">
            <div class="col-auto">
                <img src="https://app.namastaysapp.com/images/Namstays_Logo.png" alt="Namstays Logo" width="90">
            </div>
            <div class="col-auto logo-actions">
                <button id="pwaInstallBtn" class="btn mb-0" style="background-color: #461d74 !important; color: #fff;">Install App</button>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton" style="background-color: #461d74 !important; color: #fff;" data-bs-toggle="dropdown" aria-expanded="false">
                        Hotels
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <li><a class="dropdown-item" href="index.php">PMS</a></li>
                        <li><a class="dropdown-item" href="hotel-sign-up.php">Sign Up</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="card card-elevated">
        <div class="hero d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <p class="text-uppercase mb-1 fw-semibold" id="hero-tab-label">Namastays - Stays</p>
                <p class="mb-0">Best prices on stays, packages, and cabs - built for speed.</p>
            </div>
            <span class="badge rounded-pill bg-light text-dark">Response in &lt; 48s</span>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs flip-switch" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-stays" data-bs-toggle="tab" data-bs-target="#pane-stays" type="button" role="tab" aria-controls="pane-stays" aria-selected="true">Stays</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-packages" data-bs-toggle="tab" data-bs-target="#pane-packages" type="button" role="tab" aria-controls="pane-packages" aria-selected="false">Packages</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-cabs" data-bs-toggle="tab" data-bs-target="#pane-cabs" type="button" role="tab" aria-controls="pane-cabs" aria-selected="false">Cabs</button>
                </li>
            </ul>

            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="pane-stays" role="tabpanel" aria-labelledby="tab-stays">
                    <form class="row g-3 needs-validation" novalidate>
                        <div class="col-12">
                            <h3 class="h5 mb-1">Namastays Stays Form</h3>
                            <p class="sub-label mb-3">Guaranteed value stays — tell us your dates and preferences.</p>
                        </div>
                        <div class="col-md-6">
                            <label for="stay-check-in" class="form-label">Check-In Date</label>
                            <input type="date" class="form-control" id="stay-check-in" required>
                        </div>
                        <div class="col-md-6">
                            <label for="stay-check-out" class="form-label">Check-Out Date</label>
                            <input type="date" class="form-control" id="stay-check-out" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Date Flexibility</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="stay-flex" id="stay-fixed" checked>
                                    <label class="form-check-label" for="stay-fixed">Mentioned dates only</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="stay-flex" id="stay-flexible">
                                    <label class="form-check-label" for="stay-flexible">Dates are flexible</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="stay-location" class="form-label">Location (preference)</label>
                            <input type="text" class="form-control" id="stay-location" placeholder="e.g., Manali, Goa, Rishikesh" required>
                            <small class="text-muted">Type your preferred destinations</small>
                        </div>
                        <div class="col-md-4">
                            <label for="stay-adults" class="form-label">Adults (12+)</label>
                            <input type="number" class="form-control" id="stay-adults" min="1" value="2" required>
                        </div>
                        <div class="col-md-4">
                            <label for="stay-kids" class="form-label">Kids (5-12)</label>
                            <input type="number" class="form-control" id="stay-kids" min="0" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label for="stay-rooms" class="form-label">Rooms</label>
                            <input type="number" class="form-control" id="stay-rooms" min="1" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Budget Preference</label>
                            <div class="row row-cols-1 row-cols-md-2 g-2">
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="stay-ultra" checked><label class="form-check-label" for="stay-ultra">Ultra budget (&lt;2000/room)</label></div></div>
                                <div class="col"><div classles="form-check"><input class="form-check-input" type="checkbox" id="stay-budget"><label class="form-check-label" for="stay-budget">Budget (2000-4000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="stay-standard"><label class="form-check-label" for="stay-standard">Standard (4000-7000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="stay-premium"><label class="form-check-label" for="stay-premium">Premium (7000-15000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="stay-luxury"><label class="form-check-label" for="stay-luxury">Luxury (15000+/room)</label></div></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="stay-expectation" class="form-label">Expectations</label>
                            <textarea class="form-control" id="stay-expectation" rows="3" placeholder="Honeymoon package, family reunion, pet-friendly, etc."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="stay-agent" class="form-label">Agent Full Name</label>
                            <div class="agent-wrapper">
                                <input type="text" class="form-control agent-name-input" id="stay-agent" placeholder="Start typing agent name..." data-whatsapp-target="#stay-mobile" autocomplete="off" required>
                                <div class="agent-suggestions"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="stay-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="stay-email" placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label for="stay-mobile" class="form-label">WhatsApp Number</label>
                            <input type="tel" class="form-control" id="stay-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-md-6">
                            <label for="stay-alt-mobile" class="form-label">Alternate Number</label>
                            <input type="tel" class="form-control" id="stay-alt-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn cta-btn w-100">Submit Stays Request</button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="pane-packages" role="tabpanel" aria-labelledby="tab-packages">
                    <form class="row g-3 needs-validation" novalidate>
                        <div class="col-12">
                            <h3 class="h5 mb-1">Namastays Packages Form</h3>
                            <p class="sub-label mb-3">Tailored trips crafted to your dates and budget.</p>
                        </div>
                        <div class="col-md-6">
                            <label for="pack-check-in" class="form-label">Check-In Date</label>
                            <input type="date" class="form-control" id="pack-check-in" required>
                        </div>
                        <div class="col-md-6">
                            <label for="pack-check-out" class="form-label">Check-Out Date</label>
                            <input type="date" class="form-control" id="pack-check-out" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Date Flexibility</label>
                            <div class="d-flex gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" name="pack-flex" id="pack-fixed" checked><label class="form-check-label" for="pack-fixed">Mentioned dates only</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="pack-flex" id="pack-flexible"><label class="form-check-label" for="pack-flexible">Dates are flexible</label></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="pack-location" class="form-label">Destination</label>
                            <input type="text" class="form-control" id="pack-location" placeholder="e.g., Bali, Andaman, Kashmir" required>
                            <small class="text-muted">Tell us where you’d like to go</small>
                        </div>
                        <div class="col-md-4">
                            <label for="pack-adults" class="form-label">Adults (12+)</label>
                            <input type="number" class="form-control" id="pack-adults" min="1" value="2" required>
                        </div>
                        <div class="col-md-4">
                            <label for="pack-kids" class="form-label">Kids (5-12)</label>
                            <input type="number" class="form-control" id="pack-kids" min="0" value="0" required>
                        </div>
                        <div class="col-md-4">
                            <label for="pack-rooms" class="form-label">Rooms</label>
                            <input type="number" class="form-control" id="pack-rooms" min="1" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Budget Preference</label>
                            <div class="row row-cols-1 row-cols-md-2 g-2">
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="pack-ultra"><label class="form-check-label" for="pack-ultra">Ultra budget (&lt;2000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="pack-budget" checked><label class="form-check-label" for="pack-budget">Budget (2000-4000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="pack-standard"><label class="form-check-label" for="pack-standard">Standard (4000-7000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="pack-premium"><label class="form-check-label" for="pack-premium">Premium (7000-15000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="pack-luxury"><label class="form-check-label" for="pack-luxury">Luxury (15000+/room)</label></div></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="pack-expectation" class="form-label">Expectations</label>
                            <textarea class="form-control" id="pack-expectation" rows="3" placeholder="Adventure, honeymoon, luxury, family reunion..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="pack-agent" class="form-label">Agent Full Name</label>
                            <div class="agent-wrapper">
                                <input type="text" class="form-control agent-name-input" id="pack-agent" placeholder="Start typing agent name..." data-whatsapp-target="#pack-mobile" autocomplete="off" required>
                                <div class="agent-suggestions"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="pack-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="pack-email" placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label for="pack-mobile" class="form-label">WhatsApp Number</label>
                            <input type="tel" class="form-control" id="pack-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-md-6">
                            <label for="pack-alt-mobile" class="form-label">Alternate Number</label>
                            <input type="tel" class="form-control" id="pack-alt-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn cta-btn w-100">Submit Packages Request</button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="pane-cabs" role="tabpanel" aria-labelledby="tab-cabs">
                    <form class="row g-3 needs-validation" novalidate>
                        <div class="col-12">
                            <h3 class="h5 mb-1">Namastays Cabs Form</h3>
                            <p class="sub-label mb-3">Reliable pickups, anywhere in India.</p>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-pickup" class="form-label">Pick Up Time</label>
                            <input type="time" class="form-control" id="cab-pickup" required>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-drop" class="form-label">Drop Time</label>
                            <input type="time" class="form-control" id="cab-drop" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Date Flexibility</label>
                            <div class="d-flex gap-3">
                                <div class="form-check"><input class="form-check-input" type="radio" name="cab-flex" id="cab-fixed" checked><label class="form-check-label" for="cab-fixed">Mentioned dates only</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="cab-flex" id="cab-flexible"><label class="form-check-label" for="cab-flexible">Dates are flexible</label></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-pick-location" class="form-label">Pick Up Location</label>
                            <input type="text" class="form-control" id="cab-pick-location" placeholder="City, airport, landmark" required>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-drop-location" class="form-label">Drop Location</label>
                            <input type="text" class="form-control" id="cab-drop-location" placeholder="Anywhere in India" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Budget Preference</label>
                            <div class="row row-cols-1 row-cols-md-2 g-2">
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="cab-ultra"><label class="form-check-label" for="cab-ultra">Ultra budget (&lt;2000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="cab-budget"><label class="form-check-label" for="cab-budget">Budget (2000-4000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="cab-standard"><label class="form-check-label" for="cab-standard">Standard (4000-7000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="cab-premium"><label class="form-check-label" for="cab-premium">Premium (7000-15000/room)</label></div></div>
                                <div class="col"><div class="form-check"><input class="form-check-input" type="checkbox" id="cab-luxury"><label class="form-check-label" for="cab-luxury">Luxury (15000+/room)</label></div></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="cab-expectation" class="form-label">Trip Notes</label>
                            <textarea class="form-control" id="cab-expectation" rows="3" placeholder="One-way, round trip, special requests..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-agent" class="form-label">Agent Full Name</label>
                            <div class="agent-wrapper">
                                <input type="text" class="form-control agent-name-input" id="cab-agent" placeholder="Start typing agent name..." data-whatsapp-target="#cab-mobile" autocomplete="off" required>
                                <div class="agent-suggestions"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="cab-email" placeholder="you@example.com">
                        </div>
                        <div class="col-md-6">
                            <label for="cab-mobile" class="form-label">WhatsApp Number</label>
                            <input type="tel" class="form-control" id="cab-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-md-6">
                            <label for="cab-alt-mobile" class="form-label">Alternate Number</label>
                            <input type="tel" class="form-control" id="cab-alt-mobile" pattern="\\d{10}" placeholder="10-digit number" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn cta-btn w-100">Submit Cabs Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script>
    // Update hero title when tabs change.
    const heroLabel = document.getElementById('hero-tab-label');
    const tabButtons = document.querySelectorAll('button[data-bs-toggle="tab"]');

    function setHeroLabel(text) {
        if (heroLabel) {
            heroLabel.textContent = 'Namastays - ' + text;
        }
    }

    const activeTab = document.querySelector('button[data-bs-toggle="tab"].active');
    if (activeTab) {
        setHeroLabel(activeTab.textContent.trim());
    }

    tabButtons.forEach((btn) => {
        btn.addEventListener('shown.bs.tab', (event) => {
            setHeroLabel(event.target.textContent.trim());
        });
    });

    // Agent suggestion box (static for now; swap with AJAX later).
    const agentDirectory = [
        { name: 'Aarav Singh', whatsapp: '9876543210' },
        { name: 'Ananya Patel', whatsapp: '9123456789' },
        { name: 'Rohan Mehta', whatsapp: '9012345678' },
        { name: 'Priya Sharma', whatsapp: '9090909090' },
        { name: 'Kabir Verma', whatsapp: '9988776655' },
    ];

    const filterAgents = (term) => {
        const needle = term.toLowerCase();
        return agentDirectory.filter((a) => a.name.toLowerCase().includes(needle));
    };

    $(function () {
        $('.agent-name-input').each(function () {
            const $input = $(this);
            const $box = $input.siblings('.agent-suggestions');
            const targetSelector = $input.data('whatsapp-target');

            const hideBox = () => $box.hide();

            $input.on('input', function () {
                const val = $input.val().trim();
                if (val.length < 1) {
                    hideBox();
                    return;
                }
                const matches = filterAgents(val);
                if (!matches.length) {
                    hideBox();
                    return;
                }

                const html = matches.map((agent) => `
                    <button type="button" class="suggestion-option" data-name="${agent.name}" data-phone="${agent.whatsapp}">
                        <strong>${agent.name}</strong>
                        <div class="agent-meta">WhatsApp: ${agent.whatsapp}</div>
                    </button>
                `).join('');

                $box.html(html).show();
            });

            $box.on('click', '.suggestion-option', function () {
                const name = $(this).data('name');
                const phone = $(this).data('phone');
                $input.val(name);
                if (targetSelector) {
                    $(targetSelector).val(phone);
                }
                hideBox();
            });

            $input.on('blur', () => setTimeout(hideBox, 120));
        });
    });
</script>
</body>
</html>

