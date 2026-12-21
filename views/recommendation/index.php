<?php
$profilesList = is_array($profiles ?? null) ? $profiles : [];
$weightsMap = [];
foreach ($profilesList as $p) {
    $weightsMap[(string)$p['id']] = [
        'nama' => (string)$p['nama'],
        'weights' => array_map(function ($w) {
            return [
                'kode' => (string)($w['criteria_kode'] ?? ''),
                'nama' => (string)($w['criteria_nama'] ?? ''),
                'sifat' => (string)($w['criteria_sifat'] ?? ''),
                'bobot' => (float)($w['bobot'] ?? 0),
            ];
        }, is_array($p['weights'] ?? null) ? $p['weights'] : []),
    ];
}
$weightsJson = json_encode($weightsMap, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<div class="container">
    <div class="rec-page-header">
        <h1>Cari Rekomendasi Handphone</h1>
        <p>Temukan smartphone terbaik sesuai anggaran dan profil kebutuhanmu dengan metode SAW.</p>
    </div>

    <form action="<?php echo url('rekomendasi/proses'); ?>" method="POST" id="rekomendasiForm" class="rec-split-layout" novalidate>
        <?php echo csrfField(); ?>
        <input type="hidden" name="budget" id="budgetRaw" value="">

        <!-- Kolom Kiri: Dua Kartu Terpisah -->
        <div class="rec-left-col">
            <!-- Kartu Anggaran Maksimal -->
            <section class="rec-panel-card">
                <div class="rec-panel-head">
                    <span class="rec-panel-icon"><i class="fas fa-wallet"></i></span>
                    <h2>Anggaran Maksimal</h2>
                </div>

                <div class="budget-input-group" id="budgetGroup">
                    <span class="budget-prefix">Rp</span>
                    <input
                        type="text"
                        id="budgetDisplay"
                        class="budget-input-field"
                        placeholder="5.000.000"
                        inputmode="numeric"
                        autocomplete="off"
                        aria-describedby="budgetHelp budgetError"
                        required
                    >
                </div>

                <p class="budget-help" id="budgetHelp">Maksimal anggaran yang kamu siapkan (minimal Rp 1.000.000).</p>
                <p class="budget-error" id="budgetError" role="alert" hidden></p>

                <div class="budget-chips" aria-label="Pilih cepat anggaran">
                    <button type="button" class="budget-chip" data-budget="2000000">Rp 2 Jt</button>
                    <button type="button" class="budget-chip" data-budget="3000000">Rp 3 Jt</button>
                    <button type="button" class="budget-chip" data-budget="5000000">Rp 5 Jt</button>
                    <button type="button" class="budget-chip" data-budget="8000000">Rp 8 Jt</button>
                    <button type="button" class="budget-chip" data-budget="10000000">Rp 10 Jt</button>
                </div>
            </section>

            <!-- Kartu Profil Kebutuhan -->
            <section class="rec-panel-card">
                <div class="rec-panel-head">
                    <span class="rec-panel-icon"><i class="fas fa-sliders"></i></span>
                    <h2>Profil Kebutuhan</h2>
                </div>

                <div class="profile-grid-split">
                    <?php foreach ($profilesList as $profile): ?>
                    <?php
                    $icon = 'mobile-screen-button';
                    if (stripos($profile['nama'], 'gaming') !== false) {
                        $icon = 'gamepad';
                    } elseif (stripos($profile['nama'], 'photo') !== false || stripos($profile['nama'], 'kamera') !== false) {
                        $icon = 'camera';
                    } elseif (stripos($profile['nama'], 'daily') !== false || stripos($profile['nama'], 'harian') !== false) {
                        $icon = 'list-check';
                    }
                    ?>
                    <label class="profile-tile">
                        <input
                            type="radio"
                            name="profile_id"
                            value="<?php echo (int)$profile['id']; ?>"
                            data-profile-name="<?php echo htmlspecialchars($profile['nama'], ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <div class="profile-tile-inner">
                            <span class="profile-tile-check" aria-hidden="true">
                                <i class="fas fa-check"></i>
                            </span>
                            <div class="profile-tile-icon">
                                <i class="fas fa-<?php echo $icon; ?>"></i>
                            </div>
                            <h3><?php echo htmlspecialchars($profile['nama'], ENT_QUOTES, 'UTF-8'); ?></h3>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <p class="profile-selected-desc" id="profileDesc">Pilih salah satu profil untuk melihat prioritas bobot kriteria SAW di ringkasan.</p>
                <p class="budget-error" id="profileError" role="alert" hidden></p>
            </section>
        </div>

        <!-- Kolom Kanan: Sidebar Ringkasan Live -->
        <aside class="rec-right-col">
            <div class="rec-summary-card">
                <div class="rec-panel-head">
                    <span class="rec-panel-icon"><i class="fas fa-list-check"></i></span>
                    <h2>Ringkasan Pilihan</h2>
                </div>

                <div class="summary-meta-list">
                    <div class="summary-meta-row">
                        <span class="summary-meta-label"><i class="fas fa-wallet"></i> Anggaran</span>
                        <span class="summary-meta-value" id="summaryBudget">Belum diisi</span>
                    </div>
                    <div class="summary-meta-row">
                        <span class="summary-meta-label"><i class="fas fa-user-check"></i> Profil</span>
                        <span class="summary-meta-value" id="summaryProfile">Belum dipilih</span>
                    </div>
                </div>

                <div class="summary-weights-box">
                    <div class="summary-weights-title">
                        <span>Estimasi Bobot SAW</span>
                        <i class="fas fa-circle-info" title="Bobot diambil langsung dari database sesuai profil terpilih."></i>
                    </div>
                    <div class="weights-bar-list" id="weightsBarList">
                        <div class="weights-empty">Pilih profil di samping untuk melihat distribusi bobot kriteria.</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg summary-submit-btn">
                    <span>Hitung Rekomendasi</span>
                    <i class="fas fa-chevron-right"></i>
                </button>
                <a href="<?php echo url(); ?>" class="summary-cancel-link">Batal</a>
            </div>
        </aside>
    </form>
</div>

<script>
(function () {
    const profileWeights = <?php echo $weightsJson ?: '{}'; ?>;
    const profileDescriptions = {
<?php foreach ($profilesList as $idx => $p): ?>
        <?php echo json_encode((string)$p['id']); ?>: <?php echo json_encode((string)$p['deskripsi'], JSON_UNESCAPED_UNICODE); ?><?php echo ($idx < count($profilesList) - 1) ? ',' : ''; ?>

<?php endforeach; ?>
    };

    const form = document.getElementById('rekomendasiForm');
    const budgetDisplay = document.getElementById('budgetDisplay');
    const budgetRaw = document.getElementById('budgetRaw');
    const budgetGroup = document.getElementById('budgetGroup');
    const budgetError = document.getElementById('budgetError');
    const profileError = document.getElementById('profileError');
    const profileDesc = document.getElementById('profileDesc');
    const summaryBudget = document.getElementById('summaryBudget');
    const summaryProfile = document.getElementById('summaryProfile');
    const weightsBarList = document.getElementById('weightsBarList');
    const chips = document.querySelectorAll('.budget-chip');
    const radios = document.querySelectorAll('input[name="profile_id"]');

    function formatDigits(digits) {
        if (!digits) return '';
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function syncBudgetFromValue(rawDigits) {
        const clean = String(rawDigits || '').replace(/\D/g, '').replace(/^0+(?=\d)/, '');
        budgetRaw.value = clean;
        budgetDisplay.value = formatDigits(clean);

        if (clean && parseInt(clean, 10) > 0) {
            summaryBudget.textContent = 'Rp ' + formatDigits(clean);
            summaryBudget.classList.add('is-set');
        } else {
            summaryBudget.textContent = 'Belum diisi';
            summaryBudget.classList.remove('is-set');
        }

        chips.forEach(function (chip) {
            chip.classList.toggle('active', chip.dataset.budget === clean);
        });

        if (clean && parseInt(clean, 10) >= 1000000) {
            budgetError.hidden = true;
            budgetGroup.classList.remove('has-error');
        }
    }

    // Live auto-thousand dot formatting with cursor position preserved
    budgetDisplay.addEventListener('input', function () {
        const start = budgetDisplay.selectionStart || 0;
        const digitsBeforeCursor = budgetDisplay.value.slice(0, start).replace(/\D/g, '').length;
        const rawDigits = budgetDisplay.value.replace(/\D/g, '');
        syncBudgetFromValue(rawDigits);

        // Restore caret position right after the same count of digits
        const formatted = budgetDisplay.value;
        let newPos = 0;
        let seen = 0;
        while (newPos < formatted.length && seen < digitsBeforeCursor) {
            if (/\d/.test(formatted[newPos])) seen++;
            newPos++;
        }
        try {
            budgetDisplay.setSelectionRange(newPos, newPos);
        } catch (e) {}
    });

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            syncBudgetFromValue(chip.dataset.budget);
            budgetDisplay.focus();
        });
    });

    function renderWeights(profileId) {
        const entry = profileWeights[String(profileId)];
        if (!entry || !Array.isArray(entry.weights) || entry.weights.length === 0) {
            weightsBarList.innerHTML = '<div class="weights-empty">Bobot kriteria belum tersedia untuk profil ini.</div>';
            return;
        }
        const maxWeight = Math.max.apply(null, entry.weights.map(function (w) { return w.bobot || 0; }).concat([0.4]));
        const html = entry.weights.map(function (w) {
            const pct = Math.min(100, Math.round(((w.bobot || 0) / maxWeight) * 100));
            const label = document.createElement('span');
            label.textContent = w.nama || w.kode;
            return (
                '<div class="weight-bar-item">' +
                    '<div class="weight-bar-top">' +
                        '<span>' + label.innerHTML + '</span>' +
                        '<span class="weight-bar-num">' + Number(w.bobot || 0).toFixed(2) + '</span>' +
                    '</div>' +
                    '<div class="weight-bar-track">' +
                        '<div class="weight-bar-fill" style="width:' + pct + '%;"></div>' +
                    '</div>' +
                '</div>'
            );
        }).join('');
        weightsBarList.innerHTML = html;
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            if (!radio.checked) return;
            summaryProfile.textContent = radio.dataset.profileName || 'Dipilih';
            summaryProfile.classList.add('is-set');
            profileDesc.textContent = profileDescriptions[String(radio.value)] || '';
            profileError.hidden = true;
            renderWeights(radio.value);
        });
    });

    // Clean validation before submitting hidden raw budget
    form.addEventListener('submit', function (e) {
        let valid = true;
        const val = parseInt(budgetRaw.value, 10);
        if (!val || isNaN(val) || val < 1000000) {
            budgetError.textContent = 'Masukkan anggaran minimal Rp 1.000.000.';
            budgetError.hidden = false;
            budgetGroup.classList.add('has-error');
            if (valid) budgetDisplay.focus();
            valid = false;
        }
        const checkedRadio = form.querySelector('input[name="profile_id"]:checked');
        if (!checkedRadio) {
            profileError.textContent = 'Pilih salah satu profil kebutuhan terlebih dahulu.';
            profileError.hidden = false;
            valid = false;
        }
        if (!valid) {
            e.preventDefault();
        }
    });

    // Pre-select default state cleanly if browser restores form
    if (budgetDisplay.value) {
        syncBudgetFromValue(budgetDisplay.value);
    }
    const existingChecked = form.querySelector('input[name="profile_id"]:checked');
    if (existingChecked) {
        summaryProfile.textContent = existingChecked.dataset.profileName || 'Dipilih';
        summaryProfile.classList.add('is-set');
        profileDesc.textContent = profileDescriptions[String(existingChecked.value)] || '';
        renderWeights(existingChecked.value);
    }
})();
</script>
