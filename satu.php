<!-- index.html -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catatan Medis Pasien Rawat Jalan</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>CATATAN MEDIS PASIEN RAWAT JALAN</h1>
    </div>

    <div class="content">

        <form>

            <div class="top-section">

                <!-- INFORMASI PASIEN -->
                <div class="card">

                    <h3>Informasi Pasien</h3>

                    <div class="info-item">
                        <label class="label">No. RM</label>
                        <input type="text" placeholder="Masukkan nomor RM">
                    </div>

                    <div class="info-item">
                        <label class="label">Nama Pasien</label>
                        <input type="text" placeholder="Masukkan nama pasien">
                    </div>

                    <div class="info-item">
                        <label class="label">Tanggal Lahir</label>
                        <input type="date">
                    </div>

                    <div class="info-item">
                        <label class="label">Jenis Kelamin</label>

                        <select>
                            <option>Pilih Jenis Kelamin</option>
                            <option>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>

                    <div class="info-item">
                        <label class="label">Alamat Pasien</label>
                        <textarea rows="3" placeholder="Masukkan alamat pasien"></textarea>
                    </div>

                    <div class="info-item">
                        <label class="label">Temuan Askep</label>
                        <textarea rows="3" placeholder="Masukkan temuan askep"></textarea>
                    </div>

                </div>

                <!-- INFORMASI ALERGI -->
                <div class="card">

                    <h3>Informasi Alergi</h3>

                    <div class="info-item">
                        <label class="label">No. Berkas</label>
                        <input type="text" value="IBRMI/BMRSKI/W2022">
                    </div>

                    <div class="info-item">
                        <label class="label">Alergi Debu</label>
                        <select>
                            <option>Tidak</option>
                            <option>Ya</option>
                        </select>
                    </div>

                    <div class="info-item">
                        <label class="label">Alergi Makanan</label>
                        <select>
                            <option>Tidak</option>
                            <option>Ya</option>
                        </select>
                    </div>

                    <div class="info-item">
                        <label class="label">Alergi Lainnya</label>
                        <textarea rows="3" placeholder="Tuliskan alergi lainnya"></textarea>
                    </div>

                </div>

            </div>

            <!-- ASESMEN -->
            <div class="section">

                <div class="section-title">
                    Asesmen Pasien
                </div>

                <div class="box">
                    <p>
                        Disiapkan oleh Poliklinik DE-UP melalui asesmen pasien.
                    </p>
                </div>

                <table>

                    <thead>

                        <tr>
                            <th>Tekanan Darah</th>
                            <th>Nadi</th>
                            <th>Pernapasan</th>
                            <th>Suhu</th>
                            <th>Berat Badan</th>
                            <th>Tinggi Badan</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>
                                <input type="text" placeholder="120/80">
                            </td>

                            <td>
                                <input type="text" placeholder="80">
                            </td>

                            <td>
                                <input type="text" placeholder="20">
                            </td>

                            <td>
                                <input type="text" placeholder="36.5°C">
                            </td>

                            <td>
                                <input type="text" placeholder="60 Kg">
                            </td>

                            <td>
                                <input type="text" placeholder="170 Cm">
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- KELUHAN -->
            <div class="section">

                <div class="section-title">
                    Keluhan Pasien
                </div>

                <div class="box">

                    <label class="label">Keluhan Utama</label>
                    <textarea rows="4" placeholder="Masukkan keluhan utama"></textarea>

                    <br><br>

                    <label class="label">Keluhan Tambahan</label>
                    <textarea rows="4" placeholder="Masukkan keluhan tambahan"></textarea>

                </div>

            </div>

            <!-- RIWAYAT -->
            <div class="section">

                <div class="section-title">
                    Riwayat Penyakit
                </div>

                <div class="box">

                    <label class="label">Riwayat Penyakit Dahulu</label>
                    <textarea rows="4"></textarea>

                    <br><br>

                    <label class="label">Riwayat Kehamilan</label>
                    <textarea rows="4"></textarea>

                </div>

            </div>

            <!-- PEMERIKSAAN -->
            <div class="section">

                <div class="section-title">
                    Pemeriksaan Penunjang
                </div>

                <div class="box">

                    <textarea rows="5" placeholder="Masukkan hasil pemeriksaan"></textarea>

                </div>

            </div>

            <!-- DIAGNOSIS -->
            <div class="section">

                <div class="section-title">
                    Diagnosis
                </div>

                <div class="box">

                    <label class="label">Diagnosis Kerja</label>
                    <textarea rows="4"></textarea>

                    <br><br>

                    <label class="label">Diagnosis Tambahan</label>
                    <textarea rows="4"></textarea>

                </div>

            </div>

            <!-- TINDAKAN -->
            <div class="section">

                <div class="section-title">
                    Tindakan Medis
                </div>

                <div class="box">

                    <label class="label">Tindakan Medis</label>
                    <textarea rows="4"></textarea>

                    <br><br>

                    <label class="label">Terapi</label>
                    <textarea rows="4"></textarea>

                </div>

            </div>

            <!-- MONITORING -->
            <div class="section">

                <div class="section-title">
                    Monitoring & Edukasi
                </div>

                <div class="box">

                    <textarea rows="5" placeholder="Masukkan monitoring dan edukasi pasien"></textarea>

                </div>

            </div>

            <!-- RENCANA -->
            <div class="section">

                <div class="section-title">
                    Rencana Lanjutan
                </div>

                <div class="box">

                    <label>
                        <input type="checkbox">
                        Kontrol PBK I
                    </label>

                    <br><br>

                    <label>
                        <input type="checkbox">
                        Kontrol RS Ceria
                    </label>

                    <br><br>

                    <label>
                        <input type="checkbox">
                        Rawat Inap
                    </label>

                    <br><br>

                    <label>
                        <input type="checkbox">
                        Rujuk
                    </label>

                </div>

            </div>

            <!-- TANDA TANGAN -->
            <div class="footer">

                <div class="signature">

                    <strong>
                        Dokter Penanggung Jawab Pelayanan
                    </strong>

                    <div class="signature-space"></div>

                    <input type="text" placeholder="Nama Dokter">

                </div>

            </div>

            <!-- BUTTON -->
            <div class="button-area">

                <button type="submit" class="btn-simpan">
                    Simpan Data
                </button>

                <button type="reset" class="btn-reset">
                    Reset
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>