<?php

namespace Database\Seeders;

use App\Models\{Category, Ecosystem, Material, Quiz, Simulation};
use Illuminate\Database\Seeder;

/** Materi (10) dan kuis (3 @ 5 pertanyaan). Ekosistem ada di EcosystemSeeder, simulasi di SimulationSeeder. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::pluck('id', 'slug');
        $eco = Ecosystem::pluck('id', 'slug');
        $fc = Simulation::where('slug', 'food-chain')->value('id');
        $eb = Simulation::where('slug', 'ecosystem-balance')->value('id');
        $first = fn (string $slug) => Simulation::where('ecosystem_id', $eco[$slug])->orderBy('sort_order')->value('id');

        $mk = function (string $catSlug, ?string $ecoSlug, ?int $sim, string $title, string $slug, int $order, string $md) use ($cat, $eco) {
            return Material::create([
                'category_id' => $cat[$catSlug], 'ecosystem_id' => $ecoSlug ? $eco[$ecoSlug] : null,
                'simulation_id' => $sim, 'title' => $title, 'slug' => $slug, 'content' => $md,
                'sort_order' => $order, 'is_active' => true,
            ]);
        };
        $E = 'ecosystems-biodiversity';

        $m1 = $mk($E, 'hutan-hujan-tropis', $eb, 'Struktur dan Peran Hutan Hujan', 'struktur-dan-peran-hutan-hujan', 1, <<<'MD'
Hutan hujan tropis tersusun atas beberapa **lapisan vegetasi**, dan setiap lapisan memiliki penghuni serta kondisi cahaya yang berbeda.

1. **Emergent** – pohon tertinggi (hingga 60 m) yang menjulang di atas kanopi. Penghuninya antara lain elang dan kelelawar besar.
2. **Kanopi** – atap hijau rapat setinggi 30–45 m. Di sinilah sebagian besar buah, bunga, dan hewan hutan berada.
3. **Understory** – lapisan teduh berisi pohon muda, semak, dan tumbuhan yang menyesuaikan diri dengan cahaya sedikit.
4. **Lantai hutan** – gelap, lembap, dan dipenuhi serasah. Jamur dan bakteri mengurai daun gugur dengan sangat cepat.

## Mengapa hutan hujan penting?
- **Penyimpan karbon.** Pohon menyerap karbon dioksida dan menyimpannya di batang, akar, dan tanah.
- **Pengatur air.** Hutan menahan air hujan, mengisi air tanah, dan melepas uap air yang membentuk awan.
- **Rumah keanekaragaman hayati.** Banyak jenis hanya ditemukan di satu hutan saja sehingga kehilangan hutan berarti kehilangan spesies selamanya.
- **Sumber penghidupan.** Obat-obatan, pangan, dan hasil hutan bukan kayu dimanfaatkan masyarakat sekitar.

## Siklus hara tertutup
Tanah hutan hujan sebenarnya miskin hara. Kesuburan hutan berasal dari daun dan ranting yang cepat terurai lalu langsung diserap kembali oleh akar dangkal. Karena itu, setelah hutan ditebang atau dibakar, tanah cepat menjadi tidak subur.

> Coba simulasi di bawah: apa yang terjadi bila suhu dan air jauh dari kondisi ideal hutan hujan? Bandingkan dengan 10 simulasi lain di halaman ekosistem.
MD);
        $m2 = $mk($E, 'gurun', $first('gurun'), 'Bertahan Hidup di Gurun', 'bertahan-hidup-di-gurun', 1, <<<'MD'
Gurun bukan berarti tanpa kehidupan. Makhluk hidup di sana memiliki **adaptasi** yang luar biasa untuk menghemat air dan menghindari panas.

## Adaptasi tumbuhan
- **Kaktus** menyimpan air di batang tebal dan memiliki duri sebagai pengganti daun agar penguapan sangat kecil.
- **Akar menyebar luas** di dekat permukaan untuk menangkap hujan sesaat, atau menembus sangat dalam untuk mencapai air tanah.
- **Tumbuhan efemeral** menyelesaikan siklus hidupnya hanya dalam beberapa pekan setelah hujan, lalu bertahan sebagai biji.

## Adaptasi hewan
- **Unta** menyimpan lemak di punuk dan dapat kehilangan banyak air tubuh tanpa jatuh sakit.
- **Rubah fennec** memiliki telinga besar untuk melepas panas.
- Banyak hewan **aktif pada malam hari** (nokturnal) dan bersembunyi di liang pada siang hari.

## Ingat
Gurun bisa terbentuk di wilayah panas maupun dingin; yang menentukan adalah **kekurangan air**, bukan suhu. Gurun juga dapat meluas ketika lahan di sekitarnya rusak akibat penggembalaan berlebih dan penebangan. Proses ini disebut **desertifikasi**.
MD);
        $m3 = $mk($E, 'tundra', $first('tundra'), 'Kehidupan di Tundra', 'kehidupan-di-tundra', 1, <<<'MD'
Tundra berada di dekat kutub dan di puncak gunung yang tinggi. **Permafrost** — tanah beku sepanjang tahun — membuat akar pohon sulit menembus tanah, sehingga tumbuhan di sini rendah dan rapat ke permukaan.

## Bertahan di musim yang singkat
Musim panas tundra hanya berlangsung sekitar dua bulan, tetapi siang hari sangat panjang. Tumbuhan memanfaatkannya dengan tumbuh dan berbunga secepat mungkin. Hewan menyesuaikan diri dengan bulu tebal, lapisan lemak, atau bermigrasi saat musim dingin.

## Rantai makanan yang sederhana
Lemming menjadi pakan bagi rubah arktik, burung hantu, dan banyak pemangsa lain. Karena rantai makanannya pendek, perubahan kecil pada satu jenis dapat memengaruhi seluruh ekosistem.

## Ancaman pemanasan global
Pemanasan global mencairkan permafrost dan melepaskan gas **metana** serta karbon dioksida yang tersimpan selama ribuan tahun. Pelepasan ini mempercepat pemanasan sehingga tundra menjadi bagian penting dari pembahasan perubahan iklim.
MD);
        $m4 = $mk($E, 'terumbu-karang', $first('terumbu-karang'), 'Terumbu Karang dan Keanekaragaman Laut', 'terumbu-karang-dan-keanekaragaman-laut', 1, <<<'MD'
Karang adalah hewan kecil (polip) yang hidup bersimbiosis dengan **alga zooxanthellae**. Alga memberi makanan dan warna; karang memberi tempat berlindung. Ribuan polip yang menyatu membentuk koloni, dan koloni-koloni itu membangun terumbu selama ribuan tahun.

## Mengapa terumbu begitu kaya?
Struktur terumbu yang penuh celah menyediakan tempat bersembunyi, berburu, dan berkembang biak. Itulah sebabnya perairan kecil dapat dihuni ribuan jenis ikan, moluska, dan krustasea.

## Ancaman utama
- **Pemutihan karang.** Saat air terlalu hangat, karang mengeluarkan alga simbionnya dan tampak memutih. Pemutihan yang lama dapat mematikan karang.
- **Pengasaman laut.** Karbon dioksida yang larut membuat air lebih asam sehingga karang sulit membentuk kerangka kapur.
- **Penangkapan merusak.** Bom dan racun ikan menghancurkan terumbu yang butuh puluhan tahun untuk pulih.
- **Sedimen dan limbah.** Air keruh menghalangi cahaya yang dibutuhkan alga.

Terumbu karang juga melindungi pantai dari gelombang dan menjadi sumber pangan serta wisata bagi jutaan orang.
MD);
        $m10 = $mk($E, 'hutan-bakau', $first('hutan-bakau'), 'Hutan Bakau: Penjaga Pesisir', 'hutan-bakau-penjaga-pesisir', 1, <<<'MD'
Hutan bakau (mangrove) tumbuh di zona pasang surut pesisir tropis. Pohonnya harus menghadapi tiga tantangan sekaligus: **air asin**, **lumpur minim oksigen**, dan **genangan pasang surut**.

## Adaptasi pohon bakau
- **Akar napas dan akar tunjang** memungkinkan pohon mendapat udara dan berdiri kokoh di lumpur lunak.
- **Kelenjar garam** pada daun mengeluarkan kelebihan garam.
- **Buah vivipar**: biji berkecambah saat masih di pohon, lalu jatuh dan menancap di lumpur sebagai bibit siap tumbuh.

## Peran bagi manusia dan alam
Akar bakau meredam gelombang dan menahan abrasi, menjebak lumpur sehingga membangun daratan, serta menjadi tempat pembesaran ikan dan udang. Bakau juga menyimpan karbon dalam jumlah sangat besar di tanahnya.

## Ancaman
Alih fungsi menjadi tambak dan permukiman, pencemaran minyak, serta sampah plastik adalah penyebab utama hilangnya bakau. Penanaman kembali berhasil bila jenis dan lokasi tanamnya sesuai dengan kondisi pasang surut.
MD);
        $m5 = $mk($E, null, $fc, 'Rantai Makanan dan Aliran Energi', 'rantai-makanan-dan-aliran-energi', 1, <<<'MD'
**Rantai makanan** menunjukkan siapa memakan siapa dan ke mana energi mengalir.

`Produsen (tumbuhan) → Herbivora → Predator`

- **Produsen** membuat makanan sendiri lewat fotosintesis dan menjadi dasar semua rantai makanan.
- **Herbivora** (konsumen tingkat 1) memakan tumbuhan.
- **Predator** (konsumen tingkat 2 dan seterusnya) memakan herbivora atau hewan lain.
- **Pengurai** seperti jamur dan bakteri mengembalikan hara ke tanah.

## Aturan 10%
Hanya sekitar **10%** energi berpindah ke tingkat berikutnya; sisanya hilang sebagai panas atau dipakai untuk hidup. Karena itu jumlah predator selalu jauh lebih sedikit daripada herbivora, dan herbivora lebih sedikit daripada tumbuhan.

## Jaring makanan
Di alam, satu hewan memakan beberapa jenis makanan sehingga rantai-rantai saling terhubung menjadi **jaring makanan**. Jaring yang kaya membuat ekosistem lebih tahan terhadap perubahan.

## Coba sendiri
Ubah populasi awal pada simulator. Apa yang terjadi bila predator terlalu banyak, atau produsen tumbuh terlalu lambat?
MD);
        $m6 = $mk('climate-atmosphere', null, null, 'Efek Rumah Kaca dan Perubahan Iklim', 'efek-rumah-kaca-dan-perubahan-iklim', 1, <<<'MD'
**Efek rumah kaca** adalah proses alami ketika gas tertentu di atmosfer menahan sebagian panas matahari sehingga bumi cukup hangat untuk kehidupan. Tanpa proses ini suhu rata-rata bumi akan sekitar −18 °C.

## Dari alami menjadi berlebihan
Aktivitas manusia — membakar batu bara, minyak, dan gas, menebang hutan, serta pertanian tertentu — menambah gas seperti **karbon dioksida (CO₂)**, **metana (CH₄)**, dan dinitrogen oksida. Panas yang tertahan meningkat dan suhu rata-rata bumi naik.

## Dampak yang sudah terlihat
- Es kutub dan gletser mencair sehingga permukaan laut naik.
- Cuaca ekstrem seperti gelombang panas, banjir, dan kekeringan lebih sering.
- Ekosistem terganggu: terumbu karang memutih dan hutan lebih mudah terbakar.

## Apa yang bisa dilakukan?
Beralih ke energi terbarukan, menghemat listrik, menjaga hutan dan bakau, serta memilih transportasi rendah emisi. Tindakan kecil yang dilakukan banyak orang memberikan dampak besar.
MD);
        $m7 = $mk('water-oceans', null, null, 'Siklus Air', 'siklus-air', 1, <<<'MD'
Air bumi terus berputar dalam **siklus air** yang digerakkan oleh energi matahari dan gravitasi.

1. **Evaporasi** – air di laut, sungai, dan tanah menguap karena panas matahari; tumbuhan melepas uap lewat daun (transpirasi).
2. **Kondensasi** – uap naik, mendingin, lalu berubah menjadi tetes air yang membentuk awan.
3. **Presipitasi** – air jatuh sebagai hujan, salju, atau es.
4. **Infiltrasi dan aliran** – sebagian meresap menjadi air tanah, sebagian mengalir ke sungai dan kembali ke laut.

## Peran hutan dan lahan basah
Hutan dan bakau menahan air hujan sehingga air meresap perlahan. Ketika hutan hilang, air mengalir cepat ke sungai dan menyebabkan banjir saat hujan, lalu kekeringan saat kemarau.

## Air adalah sumber daya terbatas
Hanya sekitar 3% air bumi adalah air tawar, dan sebagian besar tersimpan sebagai es. Menjaga kebersihan sungai dan menghemat air berarti menjaga kehidupan.
MD);
        $m8 = $mk('natural-resources-energy', null, null, 'Energi Terbarukan', 'energi-terbarukan', 1, <<<'MD'
**Energi terbarukan** berasal dari sumber yang terus diperbarui secara alami, berbeda dengan batu bara, minyak, dan gas yang butuh jutaan tahun untuk terbentuk.

- **Surya** – panel fotovoltaik mengubah cahaya matahari menjadi listrik. Indonesia memiliki sinar matahari melimpah sepanjang tahun.
- **Angin** – turbin memutar generator di daerah berangin kuat.
- **Air** – bendungan atau aliran sungai (PLTA/mikrohidro) memutar turbin.
- **Panas bumi** – uap dari dalam bumi menghasilkan listrik; Indonesia memiliki cadangan panas bumi terbesar kedua di dunia.
- **Biomassa** – limbah pertanian dan sampah organik diolah menjadi bahan bakar.

## Mengapa penting?
Energi terbarukan menghasilkan emisi karbon jauh lebih rendah sehingga memperlambat perubahan iklim, serta mengurangi ketergantungan pada bahan bakar impor. Tantangannya adalah penyimpanan energi, biaya awal, dan kesesuaian dengan kondisi tiap daerah.
MD);
        $m9 = $mk('environmental-challenges-solutions', null, null, 'Pencemaran dan Sampah Plastik', 'pencemaran-dan-sampah-plastik', 1, <<<'MD'
Plastik sulit terurai dan dapat bertahan ratusan tahun. Di laut, plastik terpecah menjadi **mikroplastik** yang dimakan biota laut dan akhirnya dapat masuk ke rantai makanan manusia.

## Jalur sampah menuju laut
Sampah yang dibuang sembarangan terbawa saluran air ke sungai, lalu ke pantai dan laut. Sebagian tersangkut di akar bakau dan terumbu karang sehingga merusak habitatnya.

## Langkah nyata (5R)
**Refuse** (tolak barang sekali pakai), **Reduce** (kurangi), **Reuse** (pakai ulang), **Recycle** (daur ulang), dan **Rot** (kompos sampah organik).

## Mulai dari hal kecil
Membawa tas belanja dan botol minum sendiri, memilah sampah di rumah, dan ikut bersih-bersih pantai adalah tindakan nyata. Dampaknya besar bila dilakukan bersama-sama dan terus-menerus.
MD);

        // ---------- 3 Kuis @ 5 pertanyaan ----------
        $quizzes = [
            [$m1, 'Kuis Hutan Hujan Tropis', [
                ['Lapisan hutan hujan tempat sebagian besar hewan hidup adalah…', 'Lantai hutan', 'Kanopi', 'Emergent', 'Tanah beku', 'B', 'Kanopi adalah atap hijau rapat yang menyediakan makanan dan tempat berlindung bagi sebagian besar hewan.'],
                ['Hutan hujan tropis umumnya berada di wilayah…', 'Kutub', 'Khatulistiwa', 'Gurun', 'Pegunungan es', 'B', 'Hutan hujan tumbuh di sekitar khatulistiwa yang hangat dan lembap sepanjang tahun.'],
                ['Peran hutan hujan bagi iklim adalah…', 'Melepas semua karbon', 'Menyimpan karbon', 'Menghentikan hujan', 'Menambah es kutub', 'B', 'Pohon menyerap CO₂ dan menyimpannya pada batang dan daun.'],
                ['Rentang suhu ideal preset Hutan Hujan pada simulator adalah…', '−20 sampai 5 °C', '30 sampai 45 °C', '24 sampai 30 °C', '0 sampai 10 °C', 'C', 'Pada simulator, suhu ideal hutan hujan adalah 24–30 °C.'],
                ['Mengapa tanah hutan hujan relatif miskin hara?', 'Tidak ada pengurai', 'Hara cepat terserap kembali oleh tumbuhan', 'Terlalu dingin', 'Tidak pernah hujan', 'B', 'Daun yang gugur cepat terurai dan haranya segera diserap lagi oleh akar.'],
            ]],
            [$m5, 'Kuis Rantai Makanan', [
                ['Makhluk hidup yang membuat makanan sendiri disebut…', 'Konsumen', 'Pengurai', 'Produsen', 'Predator', 'C', 'Produsen, misalnya tumbuhan, membuat makanan melalui fotosintesis.'],
                ['Dalam rantai makanan, herbivora berperan sebagai…', 'Pemakan tumbuhan', 'Pemakan daging', 'Pembuat makanan', 'Pengurai', 'A', 'Herbivora memakan tumbuhan (produsen).'],
                ['Kira-kira berapa persen energi yang berpindah ke tingkat berikutnya?', '90%', '50%', '10%', '1%', 'C', 'Sebagian besar energi hilang sebagai panas; sekitar 10% berpindah ke tingkat berikutnya.'],
                ['Jika predator hilang, populasi herbivora cenderung…', 'Turun drastis', 'Meningkat lalu dapat menghabiskan tumbuhan', 'Tidak berubah', 'Menjadi nol', 'B', 'Tanpa pengendali, herbivora bertambah dan dapat menghabiskan produsen.'],
                ['Jumlah predator biasanya lebih sedikit daripada herbivora karena…', 'Energi makin berkurang di tiap tingkat', 'Predator tidak makan', 'Herbivora lebih besar', 'Predator tidak berkembang biak', 'A', 'Energi menyusut di setiap tingkat sehingga hanya mendukung populasi predator yang lebih kecil.'],
            ]],
            [$m6, 'Kuis Efek Rumah Kaca', [
                ['Gas berikut yang termasuk gas rumah kaca adalah…', 'Oksigen (O₂)', 'Nitrogen (N₂)', 'Karbon dioksida (CO₂)', 'Argon', 'C', 'CO₂ menahan panas di atmosfer; O₂ dan N₂ bukan gas rumah kaca utama.'],
                ['Efek rumah kaca alami bagi bumi bersifat…', 'Selalu merugikan', 'Diperlukan agar bumi hangat', 'Tidak ada', 'Hanya terjadi di kutub', 'B', 'Tanpa efek rumah kaca alami, bumi akan terlalu dingin untuk kehidupan.'],
                ['Aktivitas yang menambah gas rumah kaca adalah…', 'Menanam pohon', 'Membakar bahan bakar fosil', 'Memakai tenaga surya', 'Menghemat listrik', 'B', 'Pembakaran bahan bakar fosil melepaskan CO₂ dalam jumlah besar.'],
                ['Salah satu dampak pemanasan global adalah…', 'Permukaan laut naik', 'Es kutub bertambah', 'Cuaca makin stabil', 'Hujan berhenti', 'A', 'Es mencair dan air laut memuai sehingga permukaan laut naik.'],
                ['Langkah yang membantu mengurangi emisi karbon adalah…', 'Menebang hutan', 'Membakar sampah', 'Beralih ke energi terbarukan', 'Menyalakan lampu seharian', 'C', 'Energi terbarukan menghasilkan emisi karbon jauh lebih rendah.'],
            ]],
        ];
        foreach ($quizzes as [$material, $title, $questions]) {
            $quiz = Quiz::create(['material_id' => $material->id, 'title' => $title, 'is_active' => true,
                'description' => 'Uji pemahamanmu dengan 5 pertanyaan pilihan ganda.']);
            foreach ($questions as $i => [$q, $a, $b, $c, $d, $correct, $expl]) {
                $quiz->questions()->create([
                    'question' => $q, 'option_a' => $a, 'option_b' => $b, 'option_c' => $c, 'option_d' => $d,
                    'correct_option' => $correct, 'explanation' => $expl, 'sort_order' => $i + 1,
                ]);
            }
        }
    }
}
