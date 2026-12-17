<?php

namespace Database\Seeders;

use App\Models\AgeGroup;
use App\Models\EventCategory;
use App\Models\Gift;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $occasions = [
            'ulang-tahun' => 'Ulang tahun',
            'wisuda' => 'Wisuda',
            'terima-kasih' => 'Terima kasih',
            'anniversary' => 'Anniversary',
        ];
        foreach ($occasions as $slug => $name) {
            EventCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'is_active' => true]);
        }

        $ages = ['anak' => ['Anak-anak', 0, 12], 'remaja' => ['Remaja', 13, 17], 'dewasa' => ['Dewasa', 18, 59], 'senior' => ['Orang tua', 60, null]];
        foreach ($ages as $slug => [$name, $min, $max]) {
            AgeGroup::updateOrCreate(['slug' => $slug], ['name' => $name, 'min_age' => $min, 'max_age' => $max, 'is_active' => true]);
        }

        $partner = Partner::query()->where('slug', 'infinity-flowers')->first()
            ?? Partner::query()->where('slug', 'toko-contoh')->first()
            ?? new Partner;
        $partner->fill([
            'name' => 'Infinity Flowers',
            'slug' => 'infinity-flowers',
            'whatsapp_number' => '62882010488288',
            'is_active' => true,
        ])->save();

        Gift::query()->where('partner_id', $partner->id)->update(['is_active' => false]);

        $gifts = [
            'buket-snack-pink-surprise' => ['Buket Snack Pink Surprise', 135000, 'Buket camilan beragam dengan wrapping pink, cocok untuk kejutan ulang tahun atau wisuda.', 'bucket_bunga_1.jpeg', ['ulang-tahun', 'wisuda'], ['remaja', 'dewasa']],
            'buket-mochi-snack-ceria' => ['Buket Mochi & Snack Ceria', 125000, 'Perpaduan mochi dan camilan favorit dalam buket bernuansa pastel.', 'bucket_bunga_2.jpeg', ['ulang-tahun', 'terima-kasih'], ['anak', 'remaja', 'dewasa']],
            'buket-cokelat-biru-mini' => ['Buket Cokelat Biru Mini', 65000, 'Buket mini berisi cokelat dengan wrapping biru muda untuk hadiah sederhana yang manis.', 'bucket_bunga_3.jpeg', ['ulang-tahun', 'terima-kasih'], ['anak', 'remaja']],
            'buket-beng-beng-midnight' => ['Buket Beng-Beng Midnight', 75000, 'Buket cokelat berbalut wrapping hitam perak dengan gaya yang lebih berani.', 'bucket_bunga_4.jpeg', ['ulang-tahun', 'wisuda'], ['remaja', 'dewasa']],
            'buket-mawar-pastel-premium' => ['Buket Mawar Pastel Premium', 65000, 'Buket mawar pink pastel dengan pita dan wrapping premium. Harga mengikuti foto katalog.', 'bucket_bunga_5.jpeg', ['ulang-tahun', 'anniversary', 'terima-kasih'], ['remaja', 'dewasa', 'senior']],
            'buket-mawar-pink-elegan' => ['Buket Mawar Pink Elegan', 65000, 'Rangkaian mawar pink yang manis untuk ucapan ulang tahun, wisuda, atau terima kasih.', 'bucket_bunga_6.jpeg', ['ulang-tahun', 'wisuda', 'terima-kasih'], ['remaja', 'dewasa']],
            'buket-chenille-pearl' => ['Buket Bunga Chenille Pearl', 85000, 'Buket bunga kerajinan chenille dengan aksen mutiara, dapat disimpan sebagai kenang-kenangan.', 'bucket_bunga_7.jpeg', ['ulang-tahun', 'wisuda'], ['remaja', 'dewasa']],
            'buket-mawar-merah-velvet' => ['Buket Mawar Merah Velvet', 125000, 'Rangkaian mawar merah dengan wrapping putih dan aksen biru untuk momen spesial.', 'bucket_bunga_8.jpeg', ['anniversary', 'ulang-tahun'], ['dewasa', 'senior']],
            'buket-uang-pink' => ['Buket Uang Pink', 175000, 'Buket mawar dengan dekorasi uang. Harga referensi rangkaian; nominal uang disepakati saat pemesanan.', 'bucket_bunga_9.jpeg', ['wisuda', 'ulang-tahun'], ['remaja', 'dewasa']],
        ];
        foreach ($gifts as $slug => [$name, $price, $description, $image, $eventSlugs, $ageSlugs]) {
            $gift = Gift::updateOrCreate(['slug' => $slug], [
                'partner_id' => $partner->id,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'image_path' => 'images/'.$image,
                'stock_status' => 'available',
                'is_active' => true,
            ]);
            $gift->eventCategories()->sync(EventCategory::whereIn('slug', $eventSlugs)->pluck('id'));
            $gift->ageGroups()->sync(AgeGroup::whereIn('slug', $ageSlugs)->pluck('id'));
        }
    }
}
