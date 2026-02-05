# Panduan Halaman "Lihat Kurikulum"

## Fitur yang Telah Ditambahkan

Halaman "Lihat Kurikulum" untuk website sekolah telah selesai dibuat dengan struktur lengkap:

### 1. **Halaman Detail Kurikulum** (`resources/views/education-level-detail.blade.php`)
Tampilan modern dan clean yang menampilkan:
- ✅ Judul jenjang (SD/SMP/SMA)
- ✅ Deskripsi singkat kurikulum
- ✅ Daftar mata pelajaran (otomatis berdasarkan jenjang)
- ✅ Fokus pembelajaran (dengan icon ✓)
- ✅ Metode pembelajaran (dengan icon →)
- ✅ Kompetensi lulusan (dengan penomoran)
- ✅ Tombol "Download Kurikulum"
- ✅ Breadcrumb navigasi
- ✅ CTA section untuk pendaftaran

### 2. **Form Filament Admin Panel** (`app/Filament/Resources/EducationLevelResource.php`)
Form lengkap dengan section terorganisir:
- **Informasi Dasar**: Jenjang, deskripsi, gambar, urutan
- **Mata Pelajaran**: Auto-populated berdasarkan jenjang (SD/SMP/SMA)
- **Fokus Pembelajaran**: Input multiple (satu per baris)
- **Metode Pembelajaran**: Input multiple (satu per baris)
- **Kompetensi Lulusan**: Input multiple (satu per baris)
- **File Kurikulum**: Upload PDF

### 3. **Model EducationLevel** (`app/Models/EducationLevel.php`)
Fillable attributes yang diperbarui:
```php
protected $fillable = [
    'name',
    'description',
    'image',
    'curriculum',
    'subjects',
    'learning_focus',
    'learning_method',
    'graduate_competencies',
    'curriculum_file',
    'order',
];
```

### 4. **Database**
Kolom yang ditambahkan:
- `subjects` (JSON) - Daftar mata pelajaran
- `learning_focus` (LONGTEXT) - Fokus pembelajaran
- `learning_method` (LONGTEXT) - Metode pembelajaran
- `graduate_competencies` (LONGTEXT) - Kompetensi lulusan
- `curriculum_file` (VARCHAR) - File kurikulum PDF

## Cara Menggunakan

### 1. Akses Admin Filament
1. Masuk ke panel admin Filament
2. Pilih menu "Jenjang Pendidikan"
3. Klik "Edit" pada jenjang yang ingin diubah

### 2. Isi Informasi
- **Pilih Jenjang**: SD, SMP, atau SMA
- **Deskripsi Kurikulum**: Jelaskan kurikulum
- **Gambar**: Upload gambar (opsional)
- **Mata Pelajaran**: Akan otomatis populate berdasarkan jenjang
- **Fokus Pembelajaran**: Masukkan satu per baris
  ```
  Membangun karakter peserta didik
  Mengembangkan kemampuan berpikir logis
  Meningkatkan kreativitas
  ```
- **Metode Pembelajaran**: Masukkan satu per baris
  ```
  Pembelajaran Berbasis Proyek
  Pembelajaran Kolaboratif
  Permainan Edukatif
  ```
- **Kompetensi Lulusan**: Masukkan satu per baris
  ```
  Menguasai literasi dasar
  Memiliki keterampilan 4C
  Mampu berkontribusi pada masyarakat
  ```
- **File Kurikulum**: Upload PDF (opsional)

### 3. Lihat di Frontend
Kunjungi URL: `/education-level/{id}`
Contoh: `/education-level/1`

## Mata Pelajaran Otomatis (Backend)

Mata pelajaran ditentukan otomatis berdasarkan jenjang:

**SD (Sekolah Dasar)**:
- Bahasa Indonesia
- Matematika
- IPA
- IPS
- PPKn
- Seni Budaya
- PJOK

**SMP (Sekolah Menengah Pertama)**:
- Bahasa Indonesia
- Matematika
- IPA
- IPS
- Bahasa Inggris
- PPKn

**SMA (Sekolah Menengah Atas)**:
- Bahasa Indonesia
- Matematika
- Bahasa Inggris
- Fisika
- Kimia
- Biologi
- Ekonomi

Mata pelajaran dapat dimodifikasi di file: `app/Filament/Resources/EducationLevelResource.php` (variable `$subjectsByLevel`)

## Fitur Tampilan Frontend

### Hero Section
- Gambar jenjang (atau default 🎓)
- Judul dan deskripsi kurikulum
- Tombol download PDF

### Mata Pelajaran
- Grid layout dengan 4 kolom (responsive)
- Icon untuk setiap mata pelajaran
- Hover effect untuk interaktivitas

### Fokus Pembelajaran
- List dengan icon ✓ (hijau)
- Hover animation

### Metode Pembelajaran
- List dengan icon → (ungu)
- Hover animation

### Kompetensi Lulusan
- Grid 2 kolom
- Numbered list dengan background color
- Card style dengan border

### CTA Section
- Gradient background
- Tombol "Hubungi Kami"

## Styling

Menggunakan **Tailwind CSS** dengan:
- Modern gradient backgrounds
- Hover effects dan transitions
- Responsive design (mobile-first)
- Accessible color contrasts
- Consistent spacing dan typography

## Route

Route sudah tersedia di `routes/web.php`:
```php
Route::get('/education-level/{educationLevel}', [HomeController::class, 'showEducationLevel'])->name('education-level.show');
```

## Tips & Trik

1. **Membuat Link**: Gunakan route helper
   ```blade
   <a href="{{ route('education-level.show', $educationLevel) }}">Lihat Kurikulum</a>
   ```

2. **Modifikasi Warna**: Edit Tailwind classes di blade file
3. **Tambah Mata Pelajaran**: Edit di `EducationLevelResource.php` variable `$subjectsByLevel`
4. **Download File**: File disimpan di `storage/curriculum-files/`

---

**Status**: ✅ Siap Production
**Last Updated**: 29 Januari 2026
