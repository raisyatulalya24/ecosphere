<?php

namespace Database\Seeders;

use App\Models\Ecosystem;
use Illuminate\Database\Seeder;

/** Satu baris pada kolom teks = satu butir daftar di halaman detail. Silakan perkaya/ubah. */
class EcosystemSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            // GANTI LINK GAMBAR DI PALING BAWAH TIAP EKOSISTEM
            ['Hutan Hujan Tropis', 'hutan-hujan-tropis', 'Amazon, Kongo, Asia Tenggara (termasuk Sumatra dan Kalimantan)', 'Tropis, lembap, hujan sepanjang tahun', '24–28 °C',
"Hutan hujan tropis adalah hutan lebat di sekitar garis khatulistiwa yang menerima hujan hampir setiap bulan. Hutan ini hanya menutupi sekitar 6% daratan bumi, tetapi menjadi rumah bagi lebih dari separuh jenis tumbuhan dan hewan darat yang diketahui.
Kunci kekayaannya adalah kombinasi cahaya matahari, suhu hangat, dan air yang melimpah sepanjang tahun. Ketiganya memungkinkan tumbuhan tumbuh sepanjang waktu sehingga makanan dan tempat berlindung selalu tersedia bagi hewan.
Hutan hujan juga berperan sebagai paru-paru dan penyejuk bumi: menyerap karbon dioksida, melepas uap air yang membentuk awan, dan menjaga kestabilan pola hujan hingga ke wilayah yang jauh.",
"Hutan tersusun dalam lapisan: emergent, kanopi, understory, dan lantai hutan.
Kanopi yang rapat menahan hingga 95% cahaya sehingga lantai hutan gelap dan lembap.
Daun gugur cepat terurai; hara langsung diserap kembali oleh akar dangkal (siklus hara tertutup).
Keanekaragaman hayati sangat tinggi; satu hektare dapat memuat ratusan jenis pohon.
Banyak hubungan saling bergantung, misalnya penyerbukan oleh burung dan kelelawar.
Tanah relatif miskin hara sehingga hutan sangat sensitif terhadap penebangan.",
"Meranti dan keruing — pohon raksasa penyusun kanopi dan sumber kayu bernilai tinggi.
Anggrek epifit — menempel di batang pohon tanpa merugikan inangnya.
Rotan dan liana — tumbuhan memanjat yang menghubungkan pohon satu dengan yang lain.
Pakis dan paku-pakuan — tumbuh subur di lantai hutan yang teduh dan lembap.
Rafflesia — bunga terbesar di dunia yang tumbuh di hutan Sumatra dan Kalimantan.",
"Orangutan — kera besar penyebar biji yang hidup di kanopi Sumatra dan Kalimantan.
Harimau sumatra — pemangsa puncak yang menjaga keseimbangan jumlah mangsa.
Burung enggang — pemakan buah yang berperan menyebarkan biji pohon besar.
Katak berwarna cerah — penanda kesehatan lingkungan karena kulitnya sangat peka.
Serangga dan jamur — pengurai dan penyerbuk yang jumlah jenisnya mencapai jutaan.",
"Suhu rata-rata 24–28 °C dengan perbedaan musim yang kecil.
Curah hujan lebih dari 2.000 mm per tahun.
Kelembapan udara umumnya di atas 80%.
Cahaya di lantai hutan sangat sedikit karena tertahan kanopi.
Tanah asam dengan lapisan serasah tipis yang cepat terurai.",
"https://i.pinimg.com/1200x/9a/3d/7d/9a3d7d8330a218e1149a2abb24c32089.jpg"], // <--- GANTI LINK GAMBAR HUTAN DI SINI

            ['Terumbu Karang', 'terumbu-karang', 'Perairan tropis Indo-Pasifik, Karibia, Laut Merah (Segitiga Karang termasuk Indonesia)', 'Laut tropis, jernih, dan hangat', '23–29 °C',
"Terumbu karang adalah struktur kapur di dasar laut dangkal yang dibangun oleh jutaan hewan kecil bernama polip karang selama ribuan tahun. Walau hanya menempati kurang dari 1% dasar laut, terumbu menjadi rumah bagi sekitar 25% kehidupan laut sehingga dijuluki hutan hujan lautan.
Karang bersimbiosis dengan alga mikroskopis zooxanthellae. Alga memberi makanan hasil fotosintesis dan warna cerah, sedangkan karang memberi tempat berlindung. Karena alga butuh cahaya, terumbu hanya tumbuh di perairan jernih dan dangkal.
Terumbu melindungi garis pantai dari gelombang, menyediakan ikan bagi jutaan orang, dan menarik wisata. Namun ia sangat peka: kenaikan suhu laut beberapa derajat saja dapat memicu pemutihan massal.",
"Dibangun oleh hewan karang pembentuk kerangka kapur (kalsium karbonat).
Membutuhkan air jernih, hangat, bersalinitas stabil, dan cahaya matahari.
Tumbuh sangat lambat, hanya beberapa milimeter hingga sentimeter per tahun.
Membentuk habitat tiga dimensi: celah, gua, dan lorong tempat berlindung.
Terdiri dari tipe karang tepi, penghalang, dan atol.
Sangat sensitif terhadap pemanasan, pengasaman laut, dan pencemaran.",
"Karang keras dan lunak — penyusun utama struktur terumbu.
Zooxanthellae — alga simbion yang memberi warna dan energi bagi karang.
Lamun — padang rumput laut di dekat terumbu, penyaring sedimen dan tempat ikan muda.
Rumput laut — makanan ikan herbivora yang jumlahnya dijaga oleh penggembala alga.
Alga koralin — pengikat kerangka karang sehingga terumbu lebih kokoh.",
"Ikan badut — hidup berlindung di antara tentakel anemon laut.
Penyu hijau — memakan lamun dan menjaga padang lamun tetap sehat.
Hiu karang — pemangsa yang menjaga keseimbangan populasi ikan.
Ikan kakatua — pemakan alga yang membersihkan karang dan menghasilkan pasir putih.
Bintang laut, bulu babi, dan kerang raksasa — penghuni dasar terumbu.",
"Suhu air ideal 23–29 °C; di atas sekitar 30 °C karang mulai memutih.
Kedalaman umumnya kurang dari 50 m agar cahaya cukup.
Salinitas stabil sekitar 33–36 ppt.
pH laut sekitar 8,1; pengasaman menghambat pembentukan kerangka.
Air harus jernih, tanpa sedimen dan limbah berlebih.",
"https://i.pinimg.com/736x/54/75/02/547502c8e83a0248be94cd9d957dd658.jpg"], // <--- GANTI LINK GAMBAR KARANG DI SINI

            ['Gurun', 'gurun', 'Sahara, Arab, Gobi, Atacama, Gurun Sonora', 'Kering, curah hujan sangat rendah', 'Siang 30–45 °C, malam bisa di bawah 10 °C',
"Gurun adalah wilayah dengan curah hujan kurang dari sekitar 250 mm per tahun. Gurun bukan selalu berpasir: banyak yang berbatu atau bertanah keras, dan ada pula gurun dingin seperti Gobi. Ciri utamanya adalah kekurangan air, bukan suhu panas.
Kehidupan di gurun penuh siasat menghemat air. Tumbuhan menyimpan air di batang, daun dikecilkan menjadi duri, dan akar menyebar luas. Hewan menghindari panas siang dengan bersembunyi di liang dan baru aktif pada malam hari.
Gurun rapuh meski tampak tangguh. Penggembalaan berlebih dan penebangan semak memicu desertifikasi, yaitu meluasnya lahan gersang yang sulit dipulihkan.",
"Curah hujan rendah dan tidak menentu; penguapan jauh melebihi hujan.
Selisih suhu siang dan malam sangat besar.
Tanah miskin bahan organik, berpasir atau berbatu, sering bergaram.
Vegetasi jarang; tumbuhan tumbuh cepat setelah hujan singkat.
Angin kencang membentuk bukit pasir (dune) dan memicu badai debu.
Air tanah dan oasis menjadi pusat kehidupan.",
"Kaktus — menyimpan air di batang tebal dan berduri untuk mengurangi penguapan.
Pohon kurma — tumbuh di oasis dan menjadi sumber pangan.
Semak berduri dan akasia gurun — berakar dalam menjangkau air tanah.
Tanaman sukulen — menyimpan air di daun yang berdaging.
Tanaman efemeral — berbunga singkat dan serentak setelah hujan.",
"Unta — menyimpan lemak di punuk dan tahan lama tanpa minum.
Rubah fennec — bertelinga besar untuk melepas panas tubuh.
Kadal dan ular pasir — bergerak cepat di atas pasir panas atau menyelam di dalamnya.
Tikus gurun — mengambil air dari biji-bijian dan hampir tidak perlu minum.
Kalajengking dan serangga — aktif malam hari dan menjadi mangsa banyak hewan.",
"Suhu siang 30–45 °C; malam bisa turun drastis.
Ketersediaan air sangat rendah; kelembapan udara sering di bawah 25%.
Sinar matahari terik hampir sepanjang tahun.
Tanah berpasir atau berbatu dengan kadar garam tinggi di beberapa tempat.
Angin kencang dan badai pasir pada musim tertentu.",
"https://i.pinimg.com/736x/f7/fa/7f/f7fa7f9a367c61c924284ea29b1e2c3a.jpg"], // <--- GANTI LINK GAMBAR GURUN DI SINI

            ['Tundra', 'tundra', 'Arktik (Siberia, Alaska, Kanada Utara, Greenland) dan puncak pegunungan tinggi', 'Sangat dingin, kering, musim panas singkat', '−30 hingga 10 °C',
"Tundra adalah dataran dingin tanpa pohon di dekat kutub atau di puncak gunung tinggi. Di bawah permukaannya terdapat permafrost, yaitu tanah yang membeku sepanjang tahun, sehingga akar pohon besar tidak dapat menembus.
Musim tumbuh hanya sekitar 50–60 hari. Karena itu tumbuhan tundra pendek, tumbuh rapat ke tanah, dan berbunga cepat. Hewannya memiliki bulu tebal, lapisan lemak, atau bermigrasi menjauh saat musim dingin.
Permafrost menyimpan karbon dalam jumlah raksasa. Pemanasan global yang mencairkannya dapat melepaskan karbon dioksida dan metana sehingga mempercepat perubahan iklim, menjadikan tundra penting bagi seluruh bumi.",
"Permafrost menghalangi akar menembus dalam dan menahan air di permukaan.
Musim dingin panjang dengan malam kutub; musim panas singkat dengan siang panjang.
Curah hujan rendah, mirip gurun, tetapi air tidak menguap karena dingin.
Tumbuhan rendah: lumut, lumut kerak, rumput, dan semak kerdil.
Rantai makanan sederhana sehingga mudah terganggu bila satu jenis hilang.
Pencairan permafrost melepaskan gas rumah kaca.",
"Lumut dan lumut kerak (lichen) — makanan utama rusa kutub, tumbuh sangat lambat.
Rumput dan sedges — tumbuh cepat pada musim panas yang singkat.
Semak kerdil seperti willow dan birch katai — terlindung dari angin dengan tumbuh rendah.
Bunga arktik — mekar serentak untuk memanfaatkan musim tumbuh yang pendek.
Tumbuhan berbulu halus — bulu menahan panas di sekitar jaringan tumbuhan.",
"Rusa kutub (karibu) — bermigrasi jauh mengikuti ketersediaan makanan.
Rubah arktik — bulunya berganti putih di musim dingin sebagai kamuflase.
Beruang kutub — pemangsa puncak yang berburu di tepi es laut.
Lemming — pengerat kecil yang menjadi dasar makanan banyak pemangsa.
Burung migran — datang saat musim panas untuk berkembang biak.",
"Suhu rata-rata tahunan di bawah 0 °C; musim dingin bisa mencapai −30 °C.
Curah hujan rendah, sebagian besar berupa salju.
Angin kencang tanpa pohon yang menghalangi.
Lapisan aktif tanah hanya mencair beberapa puluh sentimeter di musim panas.
Tanah miskin hara dan tergenang saat mencair.",
"https://i.pinimg.com/736x/45/b7/43/45b7436ff00c31a389da36c28d7d62a7.jpg"], // <--- GANTI LINK GAMBAR TUNDRA DI SINI

            ['Hutan Bakau (Mangrove)', 'hutan-bakau', 'Pesisir tropis dan subtropis, termasuk Indonesia yang memiliki bakau terluas di dunia', 'Tropis, pesisir, dipengaruhi pasang surut', '25–32 °C',
"Hutan bakau tumbuh di pertemuan darat dan laut, tempat air tawar dari sungai bercampur dengan air asin. Pohon bakau beradaptasi dengan lumpur yang minim oksigen dan genangan pasang surut yang berubah dua kali sehari.
Akarnya yang rumit menahan gelombang, menjebak lumpur, dan menjadi tempat berlindung bagi ikan muda, udang, dan kepiting. Karena itu bakau sering disebut taman pembesaran lautan.
Bakau juga menyimpan karbon jauh lebih banyak per hektare dibanding banyak hutan lain, disebut karbon biru. Ketika bakau ditebang untuk tambak atau permukiman, karbon tersebut terlepas dan pantai kehilangan pelindung alaminya dari abrasi dan tsunami kecil.",
"Tumbuh di tanah berlumpur yang tergenang pasang surut.
Berakar napas (pneumatofor) dan akar tunjang untuk bernapas dan berdiri kokoh.
Daun dapat mengeluarkan kelebihan garam.
Buah berkecambah di pohon (vivipar) dan jatuh sebagai propagul yang siap tumbuh.
Menjebak sedimen sehingga membangun daratan dan menahan abrasi.
Menjadi tempat pemijahan dan pembesaran banyak biota laut.",
"Rhizophora (bakau merah) — akar tunjang kokoh di tepi paling luar.
Avicennia (api-api) — akar napas mencuat dan toleran garam tinggi.
Sonneratia (pedada) — pionir di lumpur lunak; bunganya diserbuki kelelawar.
Nipah — palem air payau yang daunnya dimanfaatkan warga.
Paku laut (Acrostichum) — tumbuh di bagian belakang yang lebih kering.",
"Kepiting bakau — menggali liang dan membantu aerasi tanah.
Ikan gelodok (mudskipper) — ikan yang dapat berjalan di lumpur.
Burung bangau dan pecuk — mencari ikan dan kepiting di sela akar.
Udang dan ikan juvenil — memanfaatkan akar sebagai pelindung dari pemangsa.
Bekantan dan lutung — primata yang memakan daun bakau di Kalimantan.",
"Salinitas bervariasi dari payau hingga hampir setara air laut (sekitar 10–30 ppt).
Suhu hangat sepanjang tahun, sekitar 25–32 °C.
Pasang surut menggenangi dan mengeringkan lumpur secara berkala.
Lumpur kaya bahan organik namun minim oksigen.
Butuh perlindungan dari gelombang besar dan pencemaran minyak.",
"https://i.pinimg.com/736x/2b/b9/10/2bb91013bfd9359d92e49169e136281a.jpg"], // <--- GANTI LINK GAMBAR BAKAU DI SINI
        ];

                foreach ($rows as [$name, $slug, $loc, $climate, $temp, $desc, $char, $flora, $fauna, $env, $image]) {
            Ecosystem::create([
                'name' => $name, 
                'slug' => $slug, 
                'location' => $loc, 
                'climate' => $climate, 
                'temperature_range' => $temp,
                'description' => $desc, 
                'characteristics' => $char, 
                'flora' => $flora, 
                'fauna' => $fauna,
                'environment_conditions' => $env, 
                'image_path' => $image, // <--- UBAH BAGIAN INI SAJA
                'is_active' => true,
            ]);
        }
 }
    }
