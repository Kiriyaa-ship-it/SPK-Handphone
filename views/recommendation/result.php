<div class="container">
    <div class="result-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-poll"></i> Hasil Rekomendasi</h1>
                <p>Berikut adalah 5 handphone terbaik berdasarkan profil <strong><?php echo htmlspecialchars($metadata['profile_nama']); ?></strong> dengan budget <strong><?php echo formatRupiah($budget); ?></strong>.</p>
            </div>
            <a href="<?php echo url('rekomendasi'); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Cari Ulang
            </a>
        </div>
    </div>

    <?php if (empty($results)): ?>
    <div class="card text-center">
        <div class="card-body">
            <i class="fas fa-search-minus fa-3x mb-3 text-warning"></i>
            <h3>Tidak Ada Hasil</h3>
            <p>Maaf, tidak ada handphone yang sesuai dengan budget Anda. Silakan coba naikkan anggaran Anda.</p>
            <a href="<?php echo url('rekomendasi'); ?>" class="btn btn-primary mt-3">Cari Ulang</a>
        </div>
    </div>
    <?php else: ?>
    
    <div class="recommendation-list">
        <?php foreach ($results as $index => $hp): ?>
        <div class="card hp-card <?php echo $index === 0 ? 'top-recommendation' : ''; ?>">
            <?php if ($index === 0): ?>
            <div class="top-badge">
                <i class="fas fa-crown"></i> REKOMENDASI TERBAIK
            </div>
            <?php endif; ?>
            
            <div class="hp-card-body">
                <div class="hp-rank">
                    #<?php echo $hp['rank']; ?>
                </div>
                
                <div class="hp-image">
                    <?php 
                    $imagePath = !empty($hp['gambar']) 
                        ? asset('images/handphones/' . $hp['gambar']) 
                        : asset('images/placeholder.svg');
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($hp['handphone_nama']); ?>">
                </div>
                
                <div class="hp-info">
                    <div class="hp-main">
                        <h2 class="hp-name"><?php echo htmlspecialchars($hp['handphone_nama']); ?></h2>
                        <span class="badge badge-primary mb-2"><?php echo htmlspecialchars($hp['handphone_merk']); ?></span>
                        <div class="hp-price"><?php echo formatRupiah($hp['handphone_harga']); ?></div>
                    </div>
                    
                    <div class="hp-specs">
                        <div class="spec-item">
                            <i class="fas fa-microchip"></i>
                            <span>Chipset (Skala: <?php echo $hp['raw_values']['C2']; ?>/5)</span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-memory"></i>
                            <span>RAM: <?php echo $hp['ram_gb']; ?> GB</span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-hdd"></i>
                            <span>Storage: <?php echo $hp['storage_gb']; ?> GB</span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-camera"></i>
                            <span>Kamera (Skala: <?php echo $hp['raw_values']['C5']; ?>/5)</span>
                        </div>
                    </div>
                </div>
                
                <div class="hp-score">
                    <div class="score-label">Skor Akhir SAW</div>
                    <div class="score-value"><?php echo number_format($hp['final_score'], 4); ?></div>
                    <div class="score-bar-container">
                        <div class="score-bar" style="width: <?php echo ($hp['final_score'] * 100); ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="card mt-4">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> Catatan Perhitungan</h3>
        </div>
        <div class="card-body">
            <p>Peringkat ini dihitung menggunakan metode <strong>Simple Additive Weighting (SAW)</strong> dengan bobot kriteria sebagai berikut:</p>
            <div class="table-responsive mt-2">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                            <th>Sifat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>C1 - Harga</td>
                            <td><?php echo number_format(($metadata['weights']['C1'] ?? 0) * 100, 0); ?>%</td>
                            <td>Cost (Semakin kecil semakin baik)</td>
                        </tr>
                        <tr>
                            <td>C2 - Chipset</td>
                            <td><?php echo number_format(($metadata['weights']['C2'] ?? 0) * 100, 0); ?>%</td>
                            <td>Benefit (Semakin besar semakin baik)</td>
                        </tr>
                        <tr>
                            <td>C3 - RAM</td>
                            <td><?php echo number_format(($metadata['weights']['C3'] ?? 0) * 100, 0); ?>%</td>
                            <td>Benefit (Semakin besar semakin baik)</td>
                        </tr>
                        <tr>
                            <td>C4 - Storage</td>
                            <td><?php echo number_format(($metadata['weights']['C4'] ?? 0) * 100, 0); ?>%</td>
                            <td>Benefit (Semakin besar semakin baik)</td>
                        </tr>
                        <tr>
                            <td>C5 - Kamera</td>
                            <td><?php echo number_format(($metadata['weights']['C5'] ?? 0) * 100, 0); ?>%</td>
                            <td>Benefit (Semakin besar semakin baik)</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <details class="saw-details mt-4">
                <summary class="saw-summary">
                    <i class="fas fa-calculator"></i> Lihat Transparansi Perhitungan SAW (Matriks X, R, dan Skor Terbobot)
                </summary>
                <div class="saw-details-body">
                    <?php if (!empty($metadata['normalization_references'])): $normRef = $metadata['normalization_references']; ?>
                    <p class="saw-ref-note">
                        <strong>Nilai Acuan Normalisasi</strong> (dari <?php echo (int) $metadata['filtered_alternatives']; ?> alternatif yang lolos filter budget):
                        min(C1) = <?php echo formatRupiah($normRef['min_C1']); ?>,
                        max(C2) = <?php echo $normRef['max_C2']; ?>,
                        max(C3) = <?php echo $normRef['max_C3']; ?>,
                        max(C4) = <?php echo $normRef['max_C4']; ?>,
                        max(C5) = <?php echo $normRef['max_C5']; ?>.
                    </p>
                    <?php endif; ?>

                    <h4 class="saw-subtitle">1. Matriks Keputusan (X)</h4>
                    <div class="table-responsive">
                        <table class="table table-sm saw-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Handphone</th>
                                    <th>C1 (Harga)</th>
                                    <th>C2 (Chipset)</th>
                                    <th>C3 (Skala RAM)</th>
                                    <th>C4 (Skala Storage)</th>
                                    <th>C5 (Kamera)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $hp): ?>
                                <tr>
                                    <td>#<?php echo (int) $hp['rank']; ?></td>
                                    <td><?php echo htmlspecialchars($hp['handphone_nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo formatRupiah($hp['raw_values']['C1']); ?></td>
                                    <td><?php echo htmlspecialchars((string) $hp['raw_values']['C2'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars((string) $hp['raw_values']['C3'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo (int) $hp['ram_gb']; ?> GB)</td>
                                    <td><?php echo htmlspecialchars((string) $hp['raw_values']['C4'], ENT_QUOTES, 'UTF-8'); ?> (<?php echo (int) $hp['storage_gb']; ?> GB)</td>
                                    <td><?php echo htmlspecialchars((string) $hp['raw_values']['C5'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="saw-subtitle mt-3">2. Matriks Ternormalisasi (R)</h4>
                    <div class="table-responsive">
                        <table class="table table-sm saw-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Handphone</th>
                                    <th>r<sub>C1</sub></th>
                                    <th>r<sub>C2</sub></th>
                                    <th>r<sub>C3</sub></th>
                                    <th>r<sub>C4</sub></th>
                                    <th>r<sub>C5</sub></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $hp): ?>
                                <tr>
                                    <td>#<?php echo (int) $hp['rank']; ?></td>
                                    <td><?php echo htmlspecialchars($hp['handphone_nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo number_format($hp['normalized_values']['r_C1'], 4); ?></td>
                                    <td><?php echo number_format($hp['normalized_values']['r_C2'], 4); ?></td>
                                    <td><?php echo number_format($hp['normalized_values']['r_C3'], 4); ?></td>
                                    <td><?php echo number_format($hp['normalized_values']['r_C4'], 4); ?></td>
                                    <td><?php echo number_format($hp['normalized_values']['r_C5'], 4); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="saw-subtitle mt-3">3. Skor Terbobot (w<sub>j</sub> &times; r<sub>ij</sub>) &amp; Skor Akhir (V<sub>i</sub>)</h4>
                    <div class="table-responsive">
                        <table class="table table-sm saw-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Handphone</th>
                                    <th>C1</th>
                                    <th>C2</th>
                                    <th>C3</th>
                                    <th>C4</th>
                                    <th>C5</th>
                                    <th>Skor Akhir (V<sub>i</sub>)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $hp): ?>
                                <tr>
                                    <td>#<?php echo (int) $hp['rank']; ?></td>
                                    <td><?php echo htmlspecialchars($hp['handphone_nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo number_format($hp['weighted_scores']['C1'], 4); ?></td>
                                    <td><?php echo number_format($hp['weighted_scores']['C2'], 4); ?></td>
                                    <td><?php echo number_format($hp['weighted_scores']['C3'], 4); ?></td>
                                    <td><?php echo number_format($hp['weighted_scores']['C4'], 4); ?></td>
                                    <td><?php echo number_format($hp['weighted_scores']['C5'], 4); ?></td>
                                    <td><strong><?php echo number_format($hp['final_score'], 4); ?></strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </details>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.result-header h1 {
    color: #e5e7eb;
    text-shadow: 0 0 14px rgba(0, 212, 255, 0.35);
}

.result-header h1 i {
    color: #00d4ff;
    filter: drop-shadow(0 0 8px rgba(0, 212, 255, 0.6));
}

.result-header p {
    color: #94a3b8;
    margin-top: 0.35rem;
}

.result-header strong {
    color: #00d4ff;
}

.result-header .d-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.card {
    background: linear-gradient(135deg, rgba(5, 11, 20, 0.94) 0%, rgba(13, 27, 42, 0.92) 100%);
    border: 1px solid rgba(0, 212, 255, 0.3);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.7), 0 0 24px rgba(0, 212, 255, 0.1);
}

.card:hover {
    transform: none;
    border-color: rgba(0, 212, 255, 0.45);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.75), 0 0 28px rgba(0, 212, 255, 0.18);
}

.card-header {
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(30, 64, 175, 0.15) 60%, rgba(220, 20, 60, 0.08) 100%);
    border-bottom: 1px solid rgba(0, 212, 255, 0.3);
}

.card-title {
    color: #e5e7eb;
}

.card-title i {
    color: #00d4ff;
    filter: drop-shadow(0 0 6px rgba(0, 212, 255, 0.6));
}

.card-body p {
    color: #94a3b8;
}

.card-body strong {
    color: #e5e7eb;
}

.hp-card {
    position: relative;
    overflow: hidden;
    margin-bottom: var(--spacing-md);
    background: linear-gradient(135deg, rgba(13, 27, 42, 0.94) 0%, rgba(5, 11, 20, 0.96) 100%);
    border: 1px solid rgba(0, 212, 255, 0.25);
    border-left: 5px solid rgba(0, 212, 255, 0.45);
    transition: all 0.25s ease;
}

.hp-card:hover {
    transform: translateY(-3px);
    border-color: rgba(0, 212, 255, 0.6);
    border-left-color: #00d4ff;
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.8), 0 0 28px rgba(0, 212, 255, 0.28);
}

.top-recommendation {
    border: 1px solid rgba(0, 212, 255, 0.65);
    border-left: 5px solid #00d4ff;
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.1) 0%, rgba(13, 27, 42, 0.96) 45%, rgba(5, 11, 20, 0.98) 100%);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.82), 0 0 35px rgba(0, 212, 255, 0.28), inset 0 0 24px rgba(0, 212, 255, 0.06);
}

.top-badge {
    background: linear-gradient(135deg, #00d4ff 0%, #1e40af 65%, #dc143c 100%);
    color: #ffffff;
    padding: 5px 20px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    position: absolute;
    top: 0;
    right: 0;
    border-bottom-left-radius: var(--radius-md);
    box-shadow: 0 0 18px rgba(0, 212, 255, 0.5);
}

.hp-card-body {
    display: flex;
    align-items: center;
    gap: var(--spacing-lg);
    padding: var(--spacing-md);
}

.hp-rank {
    font-size: 2.5rem;
    font-weight: 900;
    color: rgba(148, 163, 184, 0.45);
    min-width: 80px;
    text-align: center;
}

.top-recommendation .hp-rank {
    color: #00d4ff;
    opacity: 0.95;
    text-shadow: 0 0 18px rgba(0, 212, 255, 0.7);
}

.hp-image {
    width: 120px;
    height: 120px;
    flex-shrink: 0;
}

.hp-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: var(--radius-md);
    background: #050b14;
    border: 1px solid rgba(0, 212, 255, 0.35);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
}

.hp-info {
    flex: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--spacing-md);
}

.hp-name {
    font-size: 1.45rem;
    color: #e5e7eb;
    margin-bottom: 0.25rem;
}

.hp-price {
    font-size: 1.25rem;
    font-weight: 700;
    color: #00d4ff;
    text-shadow: 0 0 10px rgba(0, 212, 255, 0.35);
}

.hp-specs {
    display: grid;
    grid-template-columns: 1fr;
    gap: 6px;
}

.spec-item {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.875rem;
    color: #cbd5e1;
}

.spec-item i {
    width: 20px;
    color: #00d4ff;
    filter: drop-shadow(0 0 4px rgba(0, 212, 255, 0.5));
}

.hp-score {
    min-width: 155px;
    text-align: center;
}

.score-label {
    font-size: 0.75rem;
    color: #94a3b8;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.6px;
}

.score-value {
    font-size: 2rem;
    font-weight: 800;
    color: #00d4ff;
    text-shadow: 0 0 16px rgba(0, 212, 255, 0.55);
}

.score-bar-container {
    height: 8px;
    background-color: #050b14;
    border: 1px solid rgba(0, 212, 255, 0.3);
    border-radius: 4px;
    margin-top: 6px;
    overflow: hidden;
}

.score-bar {
    height: 100%;
    background: linear-gradient(90deg, #1e40af, #00d4ff);
    border-radius: 4px;
    box-shadow: 0 0 12px rgba(0, 212, 255, 0.65);
}

.table {
    width: 100%;
    border-collapse: collapse;
    color: #e5e7eb;
    background: rgba(5, 11, 20, 0.65);
    border: 1px solid rgba(0, 212, 255, 0.25);
    border-radius: var(--radius-md);
    overflow: hidden;
}

.table thead {
    background: linear-gradient(135deg, rgba(0, 212, 255, 0.14) 0%, rgba(30, 64, 175, 0.22) 100%);
}

.table th {
    padding: 0.65rem 0.85rem;
    color: #00d4ff;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
    border-bottom: 1px solid rgba(0, 212, 255, 0.3);
    white-space: nowrap;
}

.table td {
    padding: 0.6rem 0.85rem;
    color: #e5e7eb;
    font-size: 0.875rem;
    border-bottom: 1px solid rgba(0, 212, 255, 0.14);
}

.table tbody tr:hover {
    background: rgba(0, 212, 255, 0.06);
}

.table tbody tr:last-child td {
    border-bottom: none;
}

.saw-details {
    margin-top: 1.5rem;
    background: rgba(5, 11, 20, 0.65);
    border: 1px solid rgba(0, 212, 255, 0.35);
    border-radius: var(--radius-md);
    padding: 0.85rem 1rem;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}

.saw-details[open] {
    border-color: #00d4ff;
    box-shadow: 0 0 22px rgba(0, 212, 255, 0.18);
}

.saw-summary {
    cursor: pointer;
    font-weight: 600;
    color: #00d4ff;
    user-select: none;
    list-style: none;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.saw-summary::-webkit-details-marker {
    display: none;
}

.saw-summary:hover {
    text-shadow: 0 0 10px rgba(0, 212, 255, 0.6);
}

.saw-summary::after {
    content: '\f078';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    margin-left: auto;
    font-size: 0.8rem;
    transition: transform 0.25s ease;
}

.saw-details[open] .saw-summary::after {
    transform: rotate(180deg);
}

.saw-details-body {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(0, 212, 255, 0.2);
}

.saw-ref-note {
    font-size: 0.875rem;
    color: #94a3b8;
    background: rgba(13, 27, 42, 0.85);
    border-left: 3px solid #00d4ff;
    padding: 0.65rem 0.9rem;
    border-radius: 4px;
    margin-bottom: 1rem;
}

.saw-ref-note strong {
    color: #00d4ff;
}

.saw-subtitle {
    font-size: 0.95rem;
    color: #e5e7eb;
    margin: 0.75rem 0 0.5rem;
}

.saw-table {
    width: 100%;
    font-size: 0.85rem;
    border-collapse: collapse;
}

.saw-table th,
.saw-table td {
    padding: 0.5rem 0.75rem;
    border-bottom: 1px solid rgba(0, 212, 255, 0.14);
    text-align: left;
    white-space: nowrap;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

@media (max-width: 768px) {
    .hp-card-body {
        flex-direction: column;
        text-align: center;
    }
    .hp-info {
        grid-template-columns: 1fr;
    }
    .hp-rank {
        min-width: auto;
    }
    .hp-image {
        width: 150px;
        height: 150px;
        margin: 0 auto;
    }
    .spec-item {
        justify-content: center;
    }
}
</style>
