<div class="form-grid">
<div class="form-group full"><label>Judul *</label><input class="form-control" name="judul" maxlength="180" value="<?= e($news['judul']??'') ?>" required></div>
<div class="form-group full"><label>Ringkasan *</label><textarea class="form-control" name="ringkasan" maxlength="300" required><?= e($news['ringkasan']??'') ?></textarea></div>
<div class="form-group"><label>Jenis</label><select class="form-control" name="tipe"><option value="berita" <?= (($news['tipe']??'')==='berita')?'selected':'' ?>>Berita</option><option value="pengumuman" <?= (($news['tipe']??'')==='pengumuman')?'selected':'' ?>>Pengumuman</option></select></div>
<div class="form-group"><label>Status</label><select class="form-control" name="status"><option value="draft" <?= (($news['status']??'draft')==='draft')?'selected':'' ?>>Draft</option><option value="terbit" <?= (($news['status']??'')==='terbit')?'selected':'' ?>>Terbit</option></select></div>
<div class="form-group full"><label>Isi lengkap *</label><textarea class="form-control" name="isi" rows="9" required><?= e($news['isi']??'') ?></textarea></div>
<div class="form-group full"><label>Gambar JPG/PNG/WEBP (maks. 3 MB)</label><input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></div>
</div>
