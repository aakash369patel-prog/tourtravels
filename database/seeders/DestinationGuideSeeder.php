<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DestinationGuideSeeder extends Seeder
{
    public function run(): void
    {
        $guides = [
            'himachal-pradesh' => [
                'guide_title' => 'Himachal Pradesh travel guide',
                'meta_title' => 'Himachal Pradesh Tour Packages & Travel Guide',
                'meta_description' => 'Plan Manali, Shimla, and Dharamshala trips — best seasons, road routes, and customized Himachal tour packages.',
                'guide_content' => "Himachal Pradesh is India's quintessential mountain escape — snow peaks, pine valleys, and colonial hill towns linked by scenic highways.\n\nBest season: March to June for pleasant weather; December to February for snow in Manali and Solang. October–November offers crisp views after monsoon.\n\nHighlights: Mall Road Shimla, Solang Valley adventures, Rohtang/Atal Tunnel access from Manali, and Buddhist culture in Dharamshala–McLeod Ganj.\n\nHow we help: JP Tours builds fully customizable itineraries with hotels, Volvo or private cab transfers, and local sightseeing — ideal for families, honeymoons, and group tours ex-Delhi or Chandigarh.",
            ],
            'rajasthan' => [
                'guide_title' => 'Rajasthan heritage travel guide',
                'meta_title' => 'Rajasthan Tour Packages — Golden Triangle & Desert',
                'meta_description' => 'Explore Jaipur, Udaipur, Jodhpur and desert camps. Rajasthan heritage tours with expert guides and best-price packages.',
                'guide_content' => "Rajasthan blends royal forts, desert sunsets, and vibrant bazaars across the Golden Triangle and beyond.\n\nBest season: October to March when days are warm and nights are cool — perfect for fort hopping and desert camps.\n\nHighlights: Amber Fort & Hawa Mahal in Jaipur, Taj Mahal day trips from Agra, blue-city lanes of Jodhpur, and lake palaces in Udaipur.\n\nOur Rajasthan packages include heritage hotels, AC transport, breakfast, and guided sightseeing — fully customizable for your pace and budget.",
            ],
            'ladakh' => [
                'guide_title' => 'Ladakh high-altitude guide',
                'meta_title' => 'Ladakh Tour Packages — Leh, Nubra, Pangong',
                'meta_description' => 'Ladakh itineraries for Leh, Nubra Valley, and Pangong Lake. Permits, acclimatization tips, and curated adventure packages.',
                'guide_content' => "Ladakh offers stark landscapes, high passes, and turquoise lakes at the roof of India.\n\nBest season: June to September when roads and passes are open; winter is for specialized snow/leh flights only.\n\nHighlights: Leh acclimatization, Khardung La, Nubra sand dunes, Pangong Lake sunsets, and monasteries at Thiksey and Hemis.\n\nTravel tip: Plan rest days for altitude, carry permits for protected areas, and book inner-line permits through your tour operator.",
            ],
            'kashmir' => [
                'guide_title' => 'Kashmir valley travel guide',
                'meta_title' => 'Kashmir Tour Packages — Srinagar & Gulmarg',
                'meta_description' => 'Houseboats, meadows, and snow peaks — customized Kashmir holiday packages with local expertise.',
                'guide_content' => "Kashmir is lush valleys, dal lake houseboats, and meadow drives to Gulmarg and Pahalgam.\n\nBest season: April to June for flowers and pleasant days; December to February for snow sports in Gulmarg.\n\nHighlights: Shikara rides on Dal Lake, Mughal gardens, Gulmarg gondola, and saffron fields in Pampore.\n\nWe arrange verified houseboats, cab transfers, and valley sightseeing with flexible durations for families and couples.",
            ],
            'kerala' => [
                'guide_title' => 'Kerala backwaters & beaches guide',
                'meta_title' => 'Kerala Tour Packages — Backwaters & Hill Stations',
                'meta_description' => 'Alleppey houseboats, Munnar tea hills, and Kerala beach holidays — customized South India packages.',
                'guide_content' => "Kerala pairs tropical coastlines with misty Western Ghats and slow houseboat cruises.\n\nBest season: September to March for backwaters and beaches; monsoon is popular for Ayurveda retreats.\n\nHighlights: Alleppey houseboats, Munnar tea estates, Periyar wildlife, and cliff beaches in Varkala/Kovalam.\n\nOur Kerala tours blend boutique stays, private transfers, and curated experiences for honeymoons and family getaways.",
            ],
            'uttarakhand' => [
                'guide_title' => 'Uttarakhand hills & rivers guide',
                'meta_title' => 'Uttarakhand Tours — Rishikesh, Mussoorie & more',
                'meta_description' => 'Spiritual Rishikesh, Mussoorie hill breaks, and Himalayan escapes — Uttarakhand packages from Delhi.',
                'guide_content' => "Uttarakhand spans yoga banks on the Ganges, colonial Mussoorie, and gateway treks to the Garhwal Himalaya.\n\nBest season: March to June and September to November for hill stations; avoid peak monsoon landslides on mountain roads.\n\nHighlights: Ganga Aarti in Rishikesh, adventure rafting, Camel's Back Road Mussoorie, and Chopta/Tungnath for trekkers.\n\nCombine rail to Haridwar or road ex-Delhi with our bundled hotel and sightseeing packages.",
            ],
        ];

        foreach ($guides as $slug => $data) {
            Category::query()->where('slug', $slug)->update($data);
        }
    }
}