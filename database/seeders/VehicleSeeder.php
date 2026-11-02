<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dealer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Builds the starter inventory from the images that ship in /public/cars.
 * Folder name = brand, file name = model. Everything else is inferred.
 */
class VehicleSeeder extends Seeder
{
    private array $brandMap = [
        'kia' => 'Kia',
        'volkswagen' => 'Volkswagen',
        'g-wagon' => 'Mercedes-Benz',
        'mercedes' => 'Mercedes-Benz',
        'mercedes-benz eq' => 'Mercedes-Benz',
    ];

    private array $luxuryBrands = ['Audi', 'BMW', 'Mercedes-Benz', 'Porsche', 'Maserati', 'Land Rover', 'Lexus', 'Volvo'];

    public function run(): void
    {
        $carsDir = public_path('cars');
        if (! File::isDirectory($carsDir)) {
            $this->command->warn('No public/cars directory. Skipping vehicle seed.');

            return;
        }

        $admin = User::where('role', 'admin')->first();
        $dealers = Dealer::where('status', 'approved')->get();
        $categories = Category::all()->keyBy('slug');
        $colors = ['Black', 'White', 'Silver', 'Gunmetal Grey', 'Deep Blue', 'Red', 'Beige'];
        $trims = ['Base', 'Sport', 'Premium', 'Limited', 'Touring', 'SE', 'SEL'];

        $i = 0;

        foreach (File::directories($carsDir) as $brandDir) {
            $folder = basename($brandDir);
            $brand = $this->brandMap[Str::lower($folder)] ?? $folder;

            foreach (File::files($brandDir) as $file) {
                if (! in_array(Str::lower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }

                $model = $this->cleanModel($file->getFilenameWithoutExtension(), $brand);
                $body = $this->bodyType($model);
                $fuel = $this->fuelType($model);
                $year = random_int(2018, 2025);
                $isLux = in_array($brand, $this->luxuryBrands, true);
                $basePrice = $isLux ? random_int(38, 120) : random_int(9, 46);
                $price = $basePrice * 1000 - random_int(1, 9) * 100 + ($year - 2018) * 900;

                // ~60% to dealers, ~40% platform-owned (admin).
                $dealer = ($i % 5 < 3 && $dealers->isNotEmpty()) ? $dealers[$i % $dealers->count()] : null;

                $relPath = 'cars/'.$folder.'/'.$file->getFilename();

                $vehicle = Vehicle::create([
                    'dealer_id' => $dealer?->id,
                    'created_by_user_id' => $dealer?->user_id ?? $admin?->id,
                    'make' => $brand,
                    'model' => $model,
                    'trim' => $trims[array_rand($trims)],
                    'year' => $year,
                    'body_type' => $body,
                    'condition' => $year >= 2024 ? 'new' : (random_int(0, 4) === 0 ? 'certified' : 'used'),
                    'mileage' => $year >= 2025 ? random_int(10, 3500) : random_int(8000, 92000),
                    'transmission' => $fuel === 'Electric' ? 'Automatic' : (random_int(0, 6) === 0 ? 'Manual' : 'Automatic'),
                    'fuel_type' => $fuel,
                    'drivetrain' => $body === 'Truck' || $body === 'SUV' ? (random_int(0, 1) ? 'AWD' : '4WD') : (random_int(0, 1) ? 'FWD' : 'RWD'),
                    'engine' => $fuel === 'Electric' ? 'Dual motor' : (random_int(0, 1) ? '2.0L Turbo I4' : '3.5L V6'),
                    'exterior_color' => $colors[array_rand($colors)],
                    'interior_color' => random_int(0, 1) ? 'Black' : 'Beige',
                    'doors' => in_array($body, ['Coupe', 'Convertible'], true) ? 2 : 4,
                    'seats' => in_array($body, ['Minivan', 'Van'], true) ? 7 : (in_array($body, ['Coupe', 'Convertible'], true) ? 4 : 5),
                    'stock_number' => strtoupper(Str::substr($brand, 0, 3)).'-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'price' => $price,
                    'price_public' => random_int(0, 100) < 55,
                    'description' => "{$year} {$brand} {$model} in {$body} configuration. Inspected and available now through Tampa Auto Broker. Financing, leasing and trade-in options available. Submit a query for numbers.",
                    'features' => collect(['Bluetooth', 'Backup camera', 'Apple CarPlay', 'Android Auto', 'Lane assist', 'Adaptive cruise', 'Heated seats', 'Keyless entry', 'Blind-spot monitor'])
                        ->shuffle()->take(random_int(4, 7))->values()->all(),
                    'status' => 'published',
                    'is_featured' => $i % 9 === 0,
                    'published_at' => now()->subDays(random_int(0, 40)),
                ]);

                $vehicle->images()->create([
                    'path' => $relPath,
                    'disk' => 'raw',
                    'alt' => $vehicle->title(),
                    'is_primary' => true,
                    'sort' => 0,
                ]);

                $this->attachCategories($vehicle, $categories, $body, $fuel, $isLux);

                $i++;
            }
        }

        $this->command->info("Seeded {$i} vehicles from public/cars.");
    }

    private function cleanModel(string $name, string $brand): string
    {
        $name = preg_replace('/\b(19|20)\d{2}\b/', '', $name); // strip years
        // strip leading brand words (and common brand aliases)
        foreach ([$brand, 'Mercedes-Benz', 'Mercedes', 'VOLKSWAGEN', 'Volkswagen', 'KIA', 'Kia', 'Land Rover'] as $b) {
            $name = preg_replace('/^\s*'.preg_quote($b, '/').'\s+/i', '', $name);
        }
        $name = trim(preg_replace('/\s+/', ' ', $name));

        return $name !== '' ? $name : 'Model';
    }

    private function bodyType(string $model): string
    {
        $m = Str::lower($model);

        return match (true) {
            Str::contains($m, ['f-150', 'silverado', 'sierra', 'tacoma', 'tundra', 'colorado', 'ranger', 'gladiator']) => 'Truck',
            Str::contains($m, ['carnival', 'odyssey', 'sienna']) => 'Minivan',
            Str::contains($m, ['911', 'm4', 'mc20', 'gt-r', '350z', 'granturismo', 'mustang', 'camaro', 'challenger', 'type r', 'coupe']) => 'Coupe',
            Str::contains($m, ['sl 43', 'miata', 'convertible', 'cabriolet']) => 'Convertible',
            Str::contains($m, ['golf', 'focus', 'impreza', 'prius']) => 'Hatchback',
            Str::contains($m, ['outback', 'v60', 'cross country']) => 'Wagon',
            Str::contains($m, ['q3', 'q5', 'q6', 'q7', 'x3', 'x5', 'x6', 'tahoe', 'suburban', 'equinox', 'explorer', 'bronco', 'escape',
                'cr-v', 'crv', 'pilot', 'tucson', 'santa fe', 'palisade', 'seltos', 'sportage', 'telluride', 'discovery', 'defender',
                'range rover', 'rx', 'nx', 'gx', 'grecale', 'levante', 'cx-5', 'cx-9', 'outlander', 'eclipse cross', 'rogue',
                'pathfinder', 'macan', 'cayenne', 'crosstrek', 'forester', 'ascent', 'rav4', 'highlander', '4runner', 'runner',
                'taos', 'tiguan', 'atlas', 'xc40', 'xc60', 'xc90', 'ex30', 'model y', 'glc', 'gle', 'g-class', 'g-wagon', 'x294',
                'wrangler', 'grand cherokee', 'compass', 'durango', 'acadia', 'yukon', 'mdx', 'rdx']) => 'SUV',
            default => 'Sedan',
        };
    }

    private function fuelType(string $model): string
    {
        $m = Str::lower($model);

        return match (true) {
            Str::contains($m, ['e-tron', 'taycan', 'ex30', 'x294', 'model 3', 'model y', 'model s', 'eqs', 'eq ']) => 'Electric',
            Str::contains($m, ['prius', 'hybrid']) => 'Hybrid',
            default => 'Gasoline',
        };
    }

    private function attachCategories(Vehicle $vehicle, $categories, string $body, string $fuel, bool $isLux): void
    {
        $ids = [];
        $map = [
            'Sedan' => 'sedans', 'SUV' => 'suvs-crossovers', 'Truck' => 'trucks',
            'Coupe' => 'coupes-sports', 'Convertible' => 'coupes-sports',
        ];
        if (isset($map[$body], $categories[$map[$body]])) {
            $ids[] = $categories[$map[$body]]->id;
        }
        if (in_array($fuel, ['Electric', 'Hybrid'], true) && isset($categories['electric-hybrid'])) {
            $ids[] = $categories['electric-hybrid']->id;
        }
        if ($isLux && isset($categories['luxury'])) {
            $ids[] = $categories['luxury']->id;
        }
        if ($vehicle->seats >= 7 && isset($categories['family-7-seaters'])) {
            $ids[] = $categories['family-7-seaters']->id;
        }
        $vehicle->categories()->sync(array_unique($ids));
    }
}
