<?php

namespace Database\Seeders;

use App\Models\CarMake;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Reference data that powers the query-form dropdowns and the
     * auto-fill engine. Kept deliberately broad, not just what's in stock.
     */
    private array $catalog = [
        'Acura' => ['ILX' => 'Sedan', 'TLX' => 'Sedan', 'MDX' => 'SUV', 'RDX' => 'SUV'],
        'Audi' => ['A4' => 'Sedan', 'A5' => 'Coupe', 'A6' => 'Sedan', 'Q3' => 'SUV', 'Q5' => 'SUV', 'Q7' => 'SUV', 'Q6 e-tron' => 'SUV', 'e-tron GT' => 'Sedan'],
        'BMW' => ['2 Series' => 'Coupe', '3 Series' => 'Sedan', '5 Series' => 'Sedan', 'M4 Coupe' => 'Coupe', 'M5' => 'Sedan', 'X3' => 'SUV', 'X5' => 'SUV', 'X6' => 'SUV', 'G30' => 'Sedan'],
        'Chevrolet' => ['Malibu' => 'Sedan', 'Camaro' => 'Coupe', 'Equinox' => 'SUV', 'Tahoe' => 'SUV', 'Suburban' => 'SUV', 'Colorado' => 'Truck', 'Silverado 1500' => 'Truck'],
        'Dodge' => ['Charger' => 'Sedan', 'Challenger' => 'Coupe', 'Durango' => 'SUV'],
        'Ford' => ['Focus' => 'Hatchback', 'Fusion' => 'Sedan', 'Mustang' => 'Coupe', 'Escape' => 'SUV', 'Explorer' => 'SUV', 'Bronco' => 'SUV', 'F-150' => 'Truck', 'Ranger' => 'Truck'],
        'GMC' => ['Sierra 1500' => 'Truck', 'Acadia' => 'SUV', 'Yukon' => 'SUV'],
        'Honda' => ['Civic' => 'Sedan', 'Civic Type R' => 'Hatchback', 'Accord' => 'Sedan', 'CR-V' => 'SUV', 'Pilot' => 'SUV', 'Odyssey' => 'Minivan'],
        'Hyundai' => ['Elantra' => 'Sedan', 'Sonata' => 'Sedan', 'Tucson' => 'SUV', 'Santa Fe' => 'SUV', 'Palisade' => 'SUV'],
        'Jeep' => ['Wrangler' => 'SUV', 'Grand Cherokee' => 'SUV', 'Compass' => 'SUV', 'Gladiator' => 'Truck'],
        'Kia' => ['Forte' => 'Sedan', 'K5' => 'Sedan', 'K5 GT' => 'Sedan', 'Seltos' => 'SUV', 'Sportage' => 'SUV', 'Telluride' => 'SUV', 'Carnival' => 'Minivan'],
        'Land Rover' => ['Discovery' => 'SUV', 'Defender 130' => 'SUV', 'Range Rover' => 'SUV', 'Range Rover Sport' => 'SUV'],
        'Lexus' => ['IS' => 'Sedan', 'ES' => 'Sedan', 'NX' => 'SUV', 'RX' => 'SUV', 'GX' => 'SUV'],
        'Maserati' => ['Ghibli' => 'Sedan', 'GranTurismo' => 'Coupe', 'Grecale' => 'SUV', 'Levante' => 'SUV', 'MC20' => 'Coupe'],
        'Mazda' => ['Mazda3' => 'Sedan', 'CX-5' => 'SUV', 'CX-9' => 'SUV', 'MX-5 Miata' => 'Convertible'],
        'Mercedes-Benz' => ['CLA-Class' => 'Sedan', 'C-Class' => 'Sedan', 'E-Class' => 'Sedan', 'S-Class' => 'Sedan', 'AMG SL 43' => 'Convertible', 'GLC' => 'SUV', 'GLE' => 'SUV', 'G-Class' => 'SUV', 'EQS' => 'Sedan'],
        'Mitsubishi' => ['Outlander' => 'SUV', 'Outlander Sport' => 'SUV', 'Eclipse Cross' => 'SUV'],
        'Nissan' => ['Sentra' => 'Sedan', 'Altima' => 'Sedan', 'Maxima' => 'Sedan', '350Z' => 'Coupe', 'Skyline GT-R' => 'Coupe', 'Rogue' => 'SUV', 'Pathfinder' => 'SUV'],
        'Porsche' => ['911' => 'Coupe', 'Panamera' => 'Sedan', 'Macan' => 'SUV', 'Cayenne' => 'SUV', 'Taycan' => 'Sedan'],
        'Subaru' => ['Impreza' => 'Hatchback', 'Legacy' => 'Sedan', 'Crosstrek' => 'SUV', 'Forester' => 'SUV', 'Outback' => 'Wagon', 'Ascent' => 'SUV'],
        'Tesla' => ['Model 3' => 'Sedan', 'Model Y' => 'SUV', 'Model S' => 'Sedan'],
        'Toyota' => ['Corolla' => 'Sedan', 'Camry' => 'Sedan', 'Prius' => 'Hatchback', 'RAV4' => 'SUV', 'Highlander' => 'SUV', '4Runner' => 'SUV', 'Tacoma' => 'Truck', 'Tundra' => 'Truck'],
        'Volkswagen' => ['Jetta' => 'Sedan', 'Golf' => 'Hatchback', 'Golf R' => 'Hatchback', 'Taos' => 'SUV', 'Tiguan' => 'SUV', 'Atlas' => 'SUV'],
        'Volvo' => ['S60' => 'Sedan', 'V60 Cross Country' => 'Wagon', 'XC40' => 'SUV', 'XC60' => 'SUV', 'XC90' => 'SUV', 'EX30' => 'SUV'],
    ];

    private array $categories = [
        ['Sedans', 'Comfortable, efficient daily drivers.', 'car'],
        ['SUVs & Crossovers', 'Space, height and all-weather capability.', 'shield'],
        ['Trucks', 'Work-ready pickups, half-ton and up.', 'road'],
        ['Coupes & Sports', 'Two doors, more attitude.', 'spark'],
        ['Electric & Hybrid', 'Plug-in and electrified drivetrains.', 'fuel'],
        ['Luxury', 'Premium brands and flagship trims.', 'star'],
        ['Family & 7-Seaters', 'Three rows for the whole crew.', 'gauge'],
    ];

    public function run(): void
    {
        foreach ($this->catalog as $makeName => $models) {
            $make = CarMake::updateOrCreate(
                ['slug' => Str::slug($makeName)],
                ['name' => $makeName, 'is_popular' => in_array($makeName, ['Toyota', 'Honda', 'Ford', 'Chevrolet', 'Nissan', 'Hyundai', 'Kia', 'BMW'], true)]
            );

            foreach ($models as $modelName => $body) {
                $make->models()->updateOrCreate(
                    ['slug' => Str::slug($modelName)],
                    ['name' => $modelName, 'body_type' => $body]
                );
            }
        }

        foreach ($this->categories as $i => [$name, $desc, $icon]) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => $desc, 'icon' => $icon, 'sort' => $i, 'is_active' => true, 'show_on_home' => true]
            );
        }
    }
}
