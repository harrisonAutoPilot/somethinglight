<?php

namespace Database\Seeders;

use App\Models\Allergen;
use App\Models\BlogPost;
use App\Models\Discount;
use App\Models\Faq;
use App\Models\Ingredient;
use App\Models\Location;
use App\Models\Meal;
use App\Models\Plan;
use App\Models\Schedule;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['Maitama', 3500], ['Wuse 2', 4000], ['Asokoro', 4500],
            ['Jabi', 3000], ['Gwarinpa', 5500], ['Garki', 5000], ['Wuye', 5000], ['Kubwa', 5500],
        ];
        foreach ($areas as [$name, $price]) {
            Location::query()->create([
                'name' => $name,
                'slug' => Str::slug($name),
                'delivery_price' => $price,
            ]);
        }

        $allergenNames = [
            'Eggs' => 'In omelettes, binders, and some sauces.',
            'Fish' => 'Tilapia, smoked fish, and prawns.',
            'Milk' => 'Yogurt, cheese, and cream.',
            'Gluten' => 'Wraps, oats if not certified, and some sauces.',
            'Peanuts' => 'Peanut sauces and some snacks.',
            'Soy' => 'Some marinades.',
            'Tree nuts' => 'Almonds and cashews.',
            'Sesame' => 'Tahini and seed toppings.',
        ];
        $allergens = collect($allergenNames)->map(fn ($description, $name) => Allergen::query()->create([
            'name' => $name,
            'description' => $description,
        ]));

        $stock = [
            ['Chicken breast', 'g', 20000, 4000, 4.5],
            ['Turkey', 'g', 15000, 3000, 5],
            ['Tilapia', 'g', 12000, 2500, 6],
            ['Prawns', 'g', 8000, 1500, 9],
            ['Plantain', 'g', 18000, 4000, 1.2],
            ['Quinoa', 'g', 10000, 2000, 3],
            ['Rice', 'g', 20000, 4000, 1],
            ['Spinach', 'g', 8000, 2000, 1.5],
            ['Eggs', 'pcs', 400, 80, 150],
            ['Avocado', 'pcs', 200, 40, 500],
            ['Oats', 'g', 8000, 1500, 1.4],
            ['Yogurt', 'g', 10000, 2000, 2],
            ['Beans', 'g', 12000, 2500, 0.8],
            ['Melon seed', 'g', 6000, 1200, 3.5],
            ['Olive oil', 'ml', 8000, 1500, 2.2],
            ['Berries', 'g', 4000, 800, 6],
        ];
        $ingredients = [];
        $inventory = app(InventoryService::class);
        foreach ($stock as [$name, $unit, $onHand, $reorder, $cost]) {
            $ingredient = Ingredient::query()->create([
                'name' => $name,
                'sku' => strtoupper(Str::slug($name)),
                'unit' => $unit,
                'on_hand' => 0,
                'reorder_point' => $reorder,
                'cost_per_unit' => $cost,
            ]);
            $inventory->receive($ingredient, $onHand, null, 'Opening stock');
            $ingredients[$name] = $ingredient->fresh();
        }

        $meals = [
            ['Citrus herb chicken, jollof quinoa', 'lunch', 'Grilled chicken over tomato quinoa with a citrus herb dressing.', 'High protein, familiar jollof flavour, without the usual oil load.', 'Keep chilled up to 3 days. Reheat the quinoa and chicken until steaming.', ['weight_loss', 'muscle', 'favourites'], [8200, 9100, 10400], [520, 640, 760], [42, 52, 61], true, true, ['Chicken breast' => 160, 'Quinoa' => 140, 'Spinach' => 40, 'Olive oil' => 8]],
            ['Peppered turkey and plantain mash', 'lunch', 'Smoky peppered turkey with a soft plantain mash and greens.', 'An Abuja plate rebuilt around protein and a measured starch.', 'Chill up to 3 days. Reheat gently so the mash stays soft.', ['african', 'muscle', 'favourites'], [8800, 9700, 11200], [610, 740, 860], [38, 46, 54], true, false, ['Turkey' => 170, 'Plantain' => 180, 'Spinach' => 40, 'Olive oil' => 10]],
            ['Garden egg tilapia bowl', 'dinner', 'Grilled tilapia, garden eggs, and a light pepper sauce.', 'Fish protein with a smaller evening starch.', 'Best eaten within 2 days. The fish can be warmed or eaten cool.', ['heart', 'weight_loss', 'african'], [9600, 10800, 12200], [430, 540, 640], [36, 44, 52], false, true, ['Tilapia' => 180, 'Spinach' => 60, 'Olive oil' => 10]],
            ['Coconut chia breakfast jar', 'breakfast', 'Chia set in coconut yogurt with berries and a little honey.', 'A cold breakfast that does not need reheating.', 'Keep chilled up to 4 days. Do not reheat.', ['heart', 'on_the_go', 'weight_loss'], [4500, 5200, 6100], [340, 420, 510], [14, 18, 22], false, true, ['Yogurt' => 180, 'Berries' => 60, 'Oats' => 20]],
            ['Bean cake stack with avocado', 'breakfast', 'Crisp bean cakes, avocado, and a tomato salsa.', 'Plant protein for a savoury morning.', 'Eat the cakes within 2 days. Avocado is best the day it arrives.', ['african', 'heart', 'gain'], [5200, 6100, 7200], [480, 590, 700], [18, 22, 27], false, false, ['Beans' => 150, 'Avocado' => 0.5, 'Olive oil' => 8]],
            ['Smoked fish and greens', 'dinner', 'Flaked smoked fish, sautéed greens, and a small rice side.', 'Evening plate with a clear protein count.', 'Chill up to 3 days.', ['african', 'weight_loss'], [7900, 8900, 10200], [460, 560, 670], [34, 41, 48], false, false, ['Fish' => 0, 'Rice' => 90, 'Spinach' => 80, 'Olive oil' => 8]],
            ['Ginger beef rice', 'lunch', 'Lean beef strips, ginger, vegetables, and rice.', 'Built for training days when lunch has to carry you.', 'Chill up to 3 days and reheat until hot.', ['muscle', 'gain'], [9400, 10600, 12400], [680, 820, 960], [40, 49, 58], true, false, ['Rice' => 150, 'Spinach' => 40, 'Olive oil' => 10]],
            ['Yogurt berry oat cup', 'snack', 'Thick yogurt, oats, and berries.', 'A bridge between meals, not a second dinner.', 'Keep chilled. Eat within 3 days.', ['on_the_go', 'favourites'], [3200, 3800, 4500], [280, 340, 410], [16, 20, 24], false, true, ['Yogurt' => 150, 'Oats' => 30, 'Berries' => 40]],
            ['Grilled prawn cucumber plate', 'dinner', 'Prawns, cucumber, herbs, and a yogurt dressing.', 'Light enough for a late plate.', 'Eat within 2 days. Do not reheat the cucumber.', ['heart', 'weight_loss'], [11000, 12400, 13900], [390, 480, 570], [32, 39, 46], false, true, ['Prawns' => 160, 'Yogurt' => 40, 'Olive oil' => 8]],
            ['Turkey slaw wrap', 'breakfast', 'Warm turkey, crunchy slaw, and a soft wrap.', 'Made to be eaten at a desk.', 'Best the same day or next. The wrap softens in the fridge.', ['on_the_go', 'muscle'], [6900, 7800, 9000], [510, 620, 740], [36, 44, 52], true, true, ['Turkey' => 140, 'Spinach' => 30]],
            ['Melon seed stew, plantain rounds', 'lunch', 'A measured melon-seed stew with roasted plantain instead of a large swallow.', 'The flavour of a Sunday stew, portioned on purpose.', 'Chill up to 3 days. Reheat the stew, not until it dries.', ['african', 'favourites', 'gain'], [8600, 9800, 11400], [640, 780, 910], [28, 34, 41], true, false, ['Melon seed' => 70, 'Plantain' => 160, 'Spinach' => 50, 'Olive oil' => 12]],
            ['Lemon herb fish and vegetables', 'dinner', 'Baked white fish, lemon, and a tray of vegetables.', 'Simple, high protein, easy to reheat.', 'Chill up to 2 days.', ['heart', 'diabetes', 'weight_loss'], [9200, 10400, 11800], [410, 500, 600], [38, 46, 54], false, false, ['Tilapia' => 190, 'Olive oil' => 10, 'Spinach' => 70]],
            ['Spiced chicken bites', 'snack', 'Oven chicken bites with a pepper rub.', 'A protein snack when the gap between meals is long.', 'Chill up to 3 days.', ['muscle', 'on_the_go'], [4800, 5600, 6500], [320, 390, 470], [28, 34, 40], false, false, ['Chicken breast' => 140, 'Olive oil' => 6]],
            ['Millet porridge with fruit', 'breakfast', 'Warm millet porridge and stewed fruit.', 'A gentle start that still has staying power.', 'Chill up to 3 days. Add a splash of water when reheating.', ['heart', 'diabetes'], [4100, 4900, 5800], [360, 450, 540], [12, 15, 18], false, false, ['Oats' => 40, 'Berries' => 50]],
        ];

        // Fix smoked fish recipe - I used Fish key that doesn't exist. Use Tilapia.
        foreach ($meals as $row) {
            [$name, $type, $description, $why, $storage, $categories, $prices, $kcal, $protein, $spotlight, $sameDay, $recipe] = $row;
            if (isset($recipe['Fish'])) {
                $recipe['Tilapia'] = 150;
                unset($recipe['Fish']);
            }
            $nutrition = [];
            foreach (['cut', 'maintain', 'bulk'] as $i => $goal) {
                $scale = [0.86, 1, 1.16][$i];
                $nutrition[$goal] = [
                    'kcal' => round($kcal[$i], 1),
                    'protein' => round($protein[$i], 1),
                    'carb' => round(40 * $scale, 1),
                    'fat' => round(16 * $scale, 1),
                    'fiber' => round(7 * $scale, 1),
                ];
            }
            $meal = Meal::query()->create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => $description,
                'why_special' => $why,
                'storage_instructions' => $storage,
                'meal_type' => $type,
                'categories' => $categories,
                'prices' => ['cut' => $prices[0], 'maintain' => $prices[1], 'bulk' => $prices[2]],
                'nutrition' => $nutrition,
                'spotlight' => $spotlight,
                'is_best_seller' => $spotlight,
                'is_substitutable' => true,
                'preorder_enabled' => true,
                'same_day_enabled' => $sameDay,
                'prepared_qty' => $sameDay ? 12 : 0,
                'is_new' => $type === 'breakfast',
            ]);
            $sync = [];
            foreach ($recipe as $ingredientName => $qty) {
                if (! isset($ingredients[$ingredientName])) {
                    continue;
                }
                $sync[$ingredients[$ingredientName]->id] = ['quantity' => $qty];
            }
            $meal->ingredients()->sync($sync);
            $allergenIds = [];
            if (isset($recipe['Eggs'])) {
                $allergenIds[] = $allergens['Eggs']->id;
            }
            if (isset($recipe['Tilapia']) || isset($recipe['Prawns']) || $name === 'Smoked fish and greens') {
                $allergenIds[] = $allergens['Fish']->id;
            }
            if (isset($recipe['Yogurt'])) {
                $allergenIds[] = $allergens['Milk']->id;
            }
            if ($type === 'breakfast' && str_contains($name, 'wrap')) {
                $allergenIds[] = $allergens['Gluten']->id;
            }
            if (isset($recipe['Oats'])) {
                $allergenIds[] = $allergens['Gluten']->id;
            }
            $meal->allergens()->sync(array_unique($allergenIds));
        }

        $shapes = [
            'midday-plate' => ['Midday Plate', ['Lunch'], 'One proper lunch, so the rest of the day is yours.', 14000, ['cut' => ['min' => 500, 'max' => 750], 'maintain' => ['min' => 700, 'max' => 950], 'bulk' => ['min' => 900, 'max' => 1200]]],
            'two-plate' => ['Two Plate', ['Breakfast', 'Dinner'], 'Morning and evening covered. Lunch stays yours.', 24000, ['cut' => ['min' => 900, 'max' => 1400], 'maintain' => ['min' => 1200, 'max' => 1700], 'bulk' => ['min' => 1500, 'max' => 2100]]],
            'full-day' => ['Full Day', ['Breakfast', 'Lunch', 'Dinner'], 'The whole day, portioned to the goal you picked.', 34000, ['cut' => ['min' => 1400, 'max' => 1900], 'maintain' => ['min' => 1800, 'max' => 2400], 'bulk' => ['min' => 2200, 'max' => 3100]]],
        ];
        foreach ($shapes as $slug => [$name, $mealNames, $description, $dayCut, $ranges]) {
            foreach (['weekday' => [5, 20], 'everyday' => [7, 28]] as $scope => [$weekDays, $monthDays]) {
                $prices = [];
                foreach (['cut' => 1, 'maintain' => 1.12, 'bulk' => 1.24] as $goal => $factor) {
                    $perDay = $dayCut * $factor;
                    $week = round($perDay * $weekDays);
                    $month = round($perDay * $monthDays * 0.94);
                    $prices[$goal] = ['week' => $week, 'month' => $month];
                }
                Plan::query()->create([
                    'name' => $name,
                    'slug' => $slug,
                    'schedule_scope' => $scope,
                    'meals' => $mealNames,
                    'days_weekly' => $weekDays,
                    'days_monthly' => $monthDays,
                    'calorie_ranges' => $ranges,
                    'prices' => $prices,
                    'description' => $description,
                    'active' => true,
                ]);
            }
        }

        $byName = Meal::query()->get()->keyBy('name');
        $pack = Schedule::query()->create([
            'name' => 'Something Light',
            'slug' => '1500-light-day',
            'description' => 'Get the food you love for less calories, under 500 kcal per portion. We serve you healthier versions of familiar foods with calculated calories.',
            'goal' => 'cut',
            'is_public' => true,
            'is_spotlight' => true,
            'spotlight_category' => 'calorie',
            'target_calories' => ['min' => 1500, 'max' => 1600],
        ]);
        $week = [
            'monday' => ['breakfast' => 'Coconut chia breakfast jar', 'lunch' => 'Citrus herb chicken, jollof quinoa', 'dinner' => 'Garden egg tilapia bowl'],
            'tuesday' => ['breakfast' => 'Turkey slaw wrap', 'lunch' => 'Peppered turkey and plantain mash', 'dinner' => 'Lemon herb fish and vegetables'],
            'wednesday' => ['breakfast' => 'Coconut chia breakfast jar', 'lunch' => 'Melon seed stew, plantain rounds', 'dinner' => 'Grilled prawn cucumber plate'],
            'thursday' => ['breakfast' => 'Bean cake stack with avocado', 'lunch' => 'Citrus herb chicken, jollof quinoa', 'dinner' => 'Smoked fish and greens'],
            'friday' => ['breakfast' => 'Millet porridge with fruit', 'lunch' => 'Peppered turkey and plantain mash', 'dinner' => 'Garden egg tilapia bowl', 'snack' => 'Yogurt berry oat cup'],
        ];
        $order = 0;
        foreach ($week as $day => $slots) {
            $dayModel = $pack->days()->create(['day' => $day, 'sort' => $order++]);
            $sort = 0;
            foreach ($slots as $type => $mealName) {
                $dayModel->items()->create([
                    'meal_id' => $byName[$mealName]->id,
                    'meal_type' => $type,
                    'sort' => $sort++,
                ]);
            }
        }

        $office = Schedule::query()->create([
            'name' => 'Something Just Right',
            'slug' => 'office-lunch-set',
            'description' => 'You get the same food you love with more healthy calories calculated, 550-750 kcal per portion. We serve portioned meals just right for your goals.',
            'goal' => 'maintain',
            'is_public' => true,
            'is_spotlight' => true,
            'spotlight_category' => 'convenience',
            'target_calories' => ['min' => 600, 'max' => 800],
        ]);
        $lunches = [
            'monday' => 'Citrus herb chicken, jollof quinoa',
            'tuesday' => 'Peppered turkey and plantain mash',
            'wednesday' => 'Melon seed stew, plantain rounds',
            'thursday' => 'Ginger beef rice',
            'friday' => 'Peppered turkey and plantain mash',
        ];
        $order = 0;
        foreach ($lunches as $day => $mealName) {
            $dayModel = $office->days()->create(['day' => $day, 'sort' => $order++]);
            $dayModel->items()->create(['meal_id' => $byName[$mealName]->id, 'meal_type' => 'lunch', 'sort' => 0]);
        }

        $admin = User::query()->create([
            'name' => 'Adaeze Okonkwo',
            'email' => 'admin@somethinglight.test',
            'password' => 'password',
            'role' => 'admin',
            'onboarded_at' => now(),
            'allergens_prompted_at' => now(),
        ]);
        User::query()->create([
            'name' => 'Tomi Adebayo',
            'email' => 'tomi@somethinglight.test',
            'password' => 'password',
            'role' => 'customer',
            'goal' => 'cut',
            'location_id' => Location::query()->where('slug', 'maitama')->value('id'),
            'address' => '14 Gana Street, Maitama',
            'phone' => '08030000001',
            'onboarded_at' => now(),
            'allergens_prompted_at' => now(),
        ]);
        $partner = User::query()->create([
            'name' => 'Ife Daniels',
            'email' => 'ife@somethinglight.test',
            'password' => 'password',
            'role' => 'partner',
            'partner_type' => 'creator',
            'partner_status' => 'approved',
            'bank_name' => 'Example Bank',
            'bank_account' => '0123456789',
            'onboarded_at' => now(),
            'allergens_prompted_at' => now(),
        ]);
        Discount::query()->create([
            'code' => $partner->referral_code,
            'type' => 'percent',
            'value' => 10,
            'user_id' => $partner->id,
            'active' => true,
        ]);
        Discount::query()->create([
            'code' => 'WELCOME',
            'type' => 'fixed',
            'value' => 2000,
            'active' => true,
            'usage_limit' => 100,
        ]);

        BlogPost::query()->create([
            'user_id' => $admin->id,
            'title' => 'Why the same stew can be three different meals',
            'slug' => 'same-stew-three-plates',
            'category' => 'kitchen',
            'excerpt' => 'Something Light and Something Just Right are not different recipes. They are different amounts of the same plate, priced and labelled so you can see the difference.',
            'body' => "Most meal plans hide the portion. You get a box, a calorie number printed small, and a hope that it matches the week you are having.\n\nSomething Light cooks one recipe and plates it two ways. Something Light is the smaller serving. Something Just Right is the steady one. The menu shows calories, protein, and price for the size you picked, so the box matches the number.\n\nIf a plate does not suit you, swap it. The kitchen would rather cook a different dish than watch a good one go in the bin.",
            'featured' => true,
            'published_at' => now()->subDays(6),
        ]);
        BlogPost::query()->create([
            'user_id' => $admin->id,
            'title' => 'What same-day actually means in our kitchen',
            'slug' => 'what-same-day-means',
            'category' => 'delivery',
            'excerpt' => 'Same-day is a finished-portion count, not a promise pasted on every dish. If the pass is closed, preorder is still open.',
            'body' => "Same-day plates are cooked ahead in a counted batch. When that count hits zero, the dish stays on the menu as a preorder and drops off the same-day pass.\n\nThe pass itself can be closed from the office, for a public holiday or a short kitchen day. The banner on the site is that switch, in plain language.\n\nWeekend food leaves on Friday. If you are building a week, Saturday and Sunday slots are packed into the Friday drop.",
            'featured' => false,
            'published_at' => now()->subDays(2),
        ]);

     
$faqs = [
    // ['Plans & Calories', 'What do Something Light and Something Just Right mean?', 'They are two portion sizes of the same meal. Something Light is a smaller serving, while Something Just Right offers a more satisfying portion. Pricing and nutritional information (macros) vary based on the portion size.'],

    ['Ordering', 'How do I place an order?', 'You can place an order directly through our website by browsing the menu, selecting your preferred meals, and completing checkout. You can also order through our official social media platforms.'],

    ['Delivery', 'Where do you deliver?', 'We deliver your Something Light meals across Abuja. You can also pick up your order from our stall at The Axis. For added convenience, you can subscribe to our I Don’t Like Stress delivery plan and enjoy hassle-free meal deliveries.'],

    ['Ordering', 'Can I order a meal for same-day delivery?', 'Absolutely! You do not have to calculate calories or follow a specific meal plan every time you order. If you know what you want, simply place your order. We are always happy to serve you!'],

    // ['Subscriptions', 'Can I pause my subscription?', 'Yes! You can pause your subscription by notifying us before 10:00 PM on the day before your next scheduled delivery. Simply let us know when you would like your deliveries to resume.'],

    // ['Subscriptions', 'Can I exclude certain meals from my subscription?', 'Absolutely! You can blacklist meals you do not want. Any meal on your blacklist will be excluded from your subscription assignments. We respect your preferences and will never assign a blacklisted meal to you.'],

    // ['Pricing & Payments', 'How do partner codes work?', 'An approved partner code gives you a 10% discount on your meal subtotal. Your referring partner also earns a 10% commission on the amount you pay for meals. Commissions are subject to a 7-day holding period and are paid every Friday.'],

    // ['Food Storage & Quality', 'How long can I keep my meals?', 'Most meals can be safely stored in the refrigerator for 2–3 days. Any meals that require special storage or should be eaten cold will have clear instructions on their respective menu pages. Please follow the storage and reheating instructions provided for each meal.'],

    // ['Health & Nutrition', 'Do you cater to food allergies?', 'Yes! Each meal includes information about its known allergens. You can specify your allergies using the prompt on the homepage or update your preferences later from your profile. Please review the allergen information carefully before ordering. Our meal information is intended to guide your food choices and is not a substitute for professional medical or dietary advice.'],

    // ['Customer Support', 'How can I contact you?', 'For assistance with an order or subscription, visit the account page after placing your order. You can also contact our kitchen office using the contact details provided on your order receipt. We will be happy to assist you.'],
];
        foreach ($faqs as $i => [$category, $question, $answer]) {
            Faq::query()->create(compact('category', 'question', 'answer') + ['sort' => $i]);
        }

        SiteSetting::put('same_day_open', '1');
        SiteSetting::put('banner', 'Same-day pass is open. Prepared plates leave within about 90 minutes.');
    }
}
