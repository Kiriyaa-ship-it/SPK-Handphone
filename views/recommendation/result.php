<div class="container">
    <div class="result-header mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-poll"></i> Hasil Rekomendasi</h1>
                <p>Berikut adalah handphone terbaik berdasarkan profil <strong><?php echo htmlspecialchars($metadata['profile_nama']); ?></strong> dengan budget <strong><?php echo formatRupiah($budget); ?></strong>.</p>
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
    
    <!-- Top 5 / Default List -->
    <div class="recommendation-list" id="topResultsList">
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

    <?php if (count($all_results) > 5): ?>
    <!-- All Results List (Hidden by default) -->
    <div class="recommendation-list mt-3" id="allResultsList" style="display: none;">
        <?php foreach ($all_results as $index => $hp): ?>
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

    <div class="text-center mt-4 mb-4">
        <button type="button" id="toggleResultsBtn" class="btn btn-primary" onclick="toggleAllResults()">
            <i class="fas fa-list"></i> Lihat Semua Hasil (<?php echo count($all_results); ?> HP)
        </button>
    </div>

    <script>
    function toggleAllResults() {
        var topList = document.getElementById('topResultsList');
        var allList = document.getElementById('allResultsList');
        var btn = document.getElementById('toggleResultsBtn');
        if (allList.style.display === 'none') {
            allList.style.display = 'flex';
            topList.style.display = 'none';
            btn.innerHTML = '<i class="fas fa-compress"></i> Tampilkan Top 5 Saja';
        } else {
            allList.style.display = 'none';
            topList.style.display = 'flex';
            btn.innerHTML = '<i class="fas fa-list"></i> Lihat Semua Hasil (<?php echo count($all_results); ?> HP)';
        }
    }
    </script>
    <?php endif; ?>
    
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
                                <?php foreach ($all_results as $hp): ?>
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
                                <?php foreach ($all_results as $hp): ?>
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
                                <?php foreach ($all_results as $hp): ?>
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
