<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function message(Request $request)
    {
        $message = strtolower($request->input('message', ''));
        
        if (empty($message)) {
            return response()->json([
                'reply' => 'Ada yang bisa saya bantu untuk mencari kafe?'
            ]);
        }

        // Keywords mapping
        $facilitiesQuery = [];
        $vibesQuery = [];
        $city = null;
        $priceRange = null;

        // Check city
        if (str_contains($message, 'purwokerto')) {
            $city = 'Purwokerto';
        } elseif (str_contains($message, 'purbalingga')) {
            $city = 'Purbalingga';
        }

        // Check facilities
        if (str_contains($message, 'wifi') || str_contains($message, 'internet')) {
            $facilitiesQuery[] = 'WiFi Cepat';
        }
        if (str_contains($message, 'colokan') || str_contains($message, 'charger') || str_contains($message, 'listrik') || str_contains($message, 'power outlet') || str_contains($message, 'stopkontak') || str_contains($message, 'stop kontak')) {
            $facilitiesQuery[] = 'Power Outlet';
        }
        if (str_contains($message, 'outdoor') || str_contains($message, 'luar') || str_contains($message, 'terbuka')) {
            $facilitiesQuery[] = 'Outdoor Seating';
        }
        if (str_contains($message, 'smoking') || str_contains($message, 'rokok')) {
            $facilitiesQuery[] = 'Smoking Area';
        }
        if (str_contains($message, 'parkir') || str_contains($message, 'mobil') || str_contains($message, 'motor') || str_contains($message, 'luas')) {
            $facilitiesQuery[] = 'Parkir Luas';
        }
        if (str_contains($message, 'ac') || str_contains($message, 'dingin') || str_contains($message, 'adem')) {
            $facilitiesQuery[] = 'AC';
        }
        if (str_contains($message, 'musik') || str_contains($message, 'live music') || str_contains($message, 'nyanyi') || str_contains($message, 'lagu')) {
            $facilitiesQuery[] = 'Live Music';
        }
        if (str_contains($message, 'meeting') || str_contains($message, 'rapat') || str_contains($message, 'privat') || str_contains($message, 'private')) {
            $facilitiesQuery[] = 'Meeting Room';
        }
        if (str_contains($message, 'pet') || str_contains($message, 'hewan') || str_contains($message, 'kucing') || str_contains($message, 'anjing')) {
            $facilitiesQuery[] = 'Pet Friendly';
        }

        // Check vibes
        if (str_contains($message, 'aesthetic') || str_contains($message, 'estetik') || str_contains($message, 'foto') || str_contains($message, 'bagus') || str_contains($message, 'instagram')) {
            $vibesQuery[] = 'Aesthetic';
        }
        if (str_contains($message, 'cozy') || str_contains($message, 'nyaman') || str_contains($message, 'santai') || str_contains($message, 'adem') || str_contains($message, 'hangat')) {
            $vibesQuery[] = 'Cozy';
        }
        if (str_contains($message, 'work') || str_contains($message, 'nugas') || str_contains($message, 'kerja') || str_contains($message, 'laptop') || str_contains($message, 'belajar')) {
            $vibesQuery[] = 'Work-friendly';
        }
        if (str_contains($message, 'minimalis') || str_contains($message, 'minimalist') || str_contains($message, 'simpel') || str_contains($message, 'modern')) {
            $vibesQuery[] = 'Minimalist';
        }

        // Check budget/price
        if (str_contains($message, 'murah') || str_contains($message, 'terjangkau') || str_contains($message, 'hemat') || str_contains($message, 'kantong mahasiswa') || str_contains($message, 'pelajar')) {
            $priceRange = ['<Rp25.000', 'Rp25.000-Rp50.000'];
        } elseif (str_contains($message, 'mahal') || str_contains($message, 'premium') || str_contains($message, 'mewah') || str_contains($message, 'eksklusif')) {
            $priceRange = ['Rp50.000-Rp100.000', '>Rp100.000'];
        }

        // Build query
        $query = Cafe::where('status', 'active');

        if ($city) {
            $query->where('city', $city);
        }

        if (!empty($facilitiesQuery)) {
            foreach ($facilitiesQuery as $facName) {
                $query->whereHas('facilities', function($q) use ($facName) {
                    $q->where('name', $facName);
                });
            }
        }

        if (!empty($vibesQuery)) {
            $query->where(function($q) use ($vibesQuery) {
                foreach ($vibesQuery as $v) {
                    $q->orWhere('vibe', 'like', '%' . $v . '%');
                }
            });
        }

        if ($priceRange) {
            $query->whereIn('price_range', $priceRange);
        }

        $cafes = $query->with('facilities')
            ->orderByDesc('average_rating')
            ->orderByDesc('review_count')
            ->take(5)
            ->get();

        if ($cafes->isEmpty()) {
            // General responses or default recommendations
            if (str_contains($message, 'halo') || str_contains($message, 'hai') || str_contains($message, 'pagi') || str_contains($message, 'siang') || str_contains($message, 'sore') || str_contains($message, 'malam') || str_contains($message, 'tanya')) {
                return response()->json([
                    'reply' => "Halo! Saya adalah Asisten virtual CafeFinder. ☕\n\nSaya bisa membantu Anda mencari kafe terbaik di Purwokerto dan Purbalingga.\n\nCoba tanyakan seperti:\n• *\"Rekomendasi kafe buat nugas di Purwokerto\"*\n• *\"Kafe aesthetic dengan WiFi cepat\"*\n• *\"Kafe murah pet friendly\"*"
                ]);
            }
            
            // Fallback: recommend top cafes
            $topCafes = Cafe::where('status', 'active')
                ->orderByDesc('average_rating')
                ->take(3)
                ->get();

            $reply = "Maaf, saya tidak menemukan kafe yang spesifik cocok dengan kriteria tersebut. 😅\n\nNamun, berikut adalah beberapa kafe terpopuler yang sangat direkomendasikan:\n\n";
            foreach ($topCafes as $cafe) {
                $reply .= "☕ **[{$cafe->name}](" . route('cafes.show', $cafe) . ")** di {$cafe->city} (Rating: ⭐" . number_format($cafe->average_rating, 1) . ")\n";
            }
            return response()->json([
                'reply' => trim($reply)
            ]);
        }

        // Build response text
        $reply = "Berikut adalah beberapa rekomendasi kafe yang cocok untuk Anda: 🌟\n\n";
        foreach ($cafes as $cafe) {
            $facs = $cafe->facilities->take(3)->pluck('name')->implode(', ');
            $reply .= "☕ **[{$cafe->name}](" . route('cafes.show', $cafe) . ")**\n";
            $reply .= "📍 {$cafe->address}, {$cafe->city}\n";
            $reply .= "⭐ Rating: " . number_format($cafe->average_rating, 1) . " ({$cafe->review_count} Ulasan) | Budget: **{$cafe->price_range}**\n";
            if ($facs) {
                $reply .= "✨ Fasilitas: {$facs}\n";
            }
            $reply .= "🎨 Vibe: {$cafe->vibe}\n\n";
        }
        
        return response()->json([
            'reply' => trim($reply)
        ]);
    }
}
