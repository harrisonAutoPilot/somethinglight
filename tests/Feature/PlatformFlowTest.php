<?php

namespace Tests\Feature;

use App\Models\Allergen;
use App\Models\BodyQuiz;
use App\Models\Ingredient;
use App\Models\Location;
use App\Models\Meal;
use App\Models\Order;
use App\Models\Plan;
use App\Models\User;
use App\Services\CalorieCalculator;
use App\Services\CloudinaryMedia;
use Database\Seeders\PlatformSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Mockery\MockInterface;
use Tests\TestCase;

class PlatformFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_meal_photo_uploads_through_cloudinary(): void
    {
        $this->seed(PlatformSeeder::class);

        $this->mock(CloudinaryMedia::class, function (MockInterface $mock) {
            $mock->shouldReceive('upload')
                ->once()
                ->andReturn('https://res.cloudinary.com/zswus8w0/image/upload/v1/somethinglight/meals/citrus.jpg');
            $mock->shouldReceive('url')->andReturnUsing(fn (?string $path) => $path);
        });

        $admin = User::query()->where('email', 'admin@somethinglight.test')->firstOrFail();
        $meal = Meal::query()->where('slug', 'citrus-herb-chicken-jollof-quinoa')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.meals.update', $meal), [
            'name' => $meal->name,
            'meal_type' => $meal->meal_type,
            'description' => $meal->description,
            'prices' => $meal->prices,
            'nutrition' => $meal->nutrition,
            'categories' => $meal->categories ?? [],
            'prepared_qty' => $meal->prepared_qty,
            'image' => UploadedFile::fake()->image('citrus.jpg', 640, 480),
        ])->assertRedirect();

        $this->assertSame(
            'https://res.cloudinary.com/zswus8w0/image/upload/v1/somethinglight/meals/citrus.jpg',
            $meal->fresh()->image
        );
    }

    public function test_about_menu_opens_the_four_pages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('About Us')
            ->assertSee('Why "Something Light?"', false)
            ->assertSee('About the Founder')
            ->assertSee('I Don\'t Like Stress Subscription', false)
            ->assertSee('The Calorie Calculator');

        $this->get(route('about.show', 'why'))->assertOk()->assertSee('Why "Something Light?"', false);
        $this->get(route('about.show', 'founder'))->assertOk()->assertSee('About the Founder');
        $this->get(route('about.show', 'subscription'))->assertOk()->assertSee('I Don\'t Like Stress Subscription', false);
        $this->get(route('about.show', 'missing'))->assertNotFound();
    }

    public function test_quiz_uses_mifflin_st_jeor_and_a_cut_target(): void
    {
        $this->seed(PlatformSeeder::class);

        $estimate = app(CalorieCalculator::class)->estimate([
            'goals' => ['lose'],
            'weight_kg' => 80,
            'height_ft' => 5,
            'height_in' => 10,
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'activity_level' => 'sedentary',
        ]);

        $this->assertSame(1736, $estimate['bmr']);
        $this->assertSame(2083, $estimate['tdee']);
        $this->assertSame(1633, $estimate['calorie_target']);
        $this->assertSame('cut', $estimate['recommended_goal']);

        $this->post('/quiz', [
            'goals' => ['lose'],
            'weight_kg' => 80,
            'height_ft' => 5,
            'height_in' => 10,
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'activity_level' => 'sedentary',
            'intent' => 'view',
        ])->assertRedirect();

        $quiz = BodyQuiz::query()->latest('id')->firstOrFail();
        $this->assertNull($quiz->email);
        $this->get(route('quiz.show', $quiz))
            ->assertOk()
            ->assertSee('1,633')
            ->assertSee('Breakfast')
            ->assertSee('544')
            ->assertSee('545')
            ->assertSee('Download PDF')
            ->assertSee('How this number was made');
    }

    public function test_quiz_accepts_weight_in_pounds(): void
    {
        $this->seed(PlatformSeeder::class);

        $this->post('/quiz', [
            'goals' => ['lose'],
            'weight' => 176.37,
            'weight_unit' => 'lb',
            'height_ft' => 5,
            'height_in' => 10,
            'date_of_birth' => '1990-01-01',
            'gender' => 'male',
            'activity_level' => 'sedentary',
            'intent' => 'view',
        ])->assertRedirect();

        $quiz = BodyQuiz::query()->latest('id')->firstOrFail();
        $this->assertEquals(80, (float) $quiz->weight_kg);
        $this->assertSame(1633, $quiz->calorie_target);
    }

    public function test_quiz_menu_keeps_plates_at_or_under_each_meal_share(): void
    {
        $this->seed(PlatformSeeder::class);

        $quiz = BodyQuiz::query()->create([
            'email' => null,
            'goals' => ['lose'],
            'weight_kg' => 70,
            'height_ft' => 5,
            'height_in' => 4,
            'date_of_birth' => '1992-04-01',
            'gender' => 'female',
            'activity_level' => 'sedentary',
            'bmr' => 1106,
            'tdee' => 1327,
            'calorie_target' => 1200,
            'recommended_goal' => 'cut',
        ]);

        $this->get(route('quiz.show', $quiz))
            ->assertOk()
            ->assertSee(route('quiz.menu', $quiz), false);

        $this->get(route('quiz.menu', $quiz))
            ->assertOk()
            ->assertSee('Up to 400 kcal')
            ->assertSeeInOrder([
                'Coconut chia breakfast jar',
                'Millet porridge with fruit',
            ])
            ->assertSee('Grilled prawn cucumber plate')
            ->assertSee('No lunch plate is 400 kcal or under.')
            ->assertDontSee('Bean cake stack with avocado')
            ->assertDontSee('Citrus herb chicken, jollof quinoa')
            ->assertDontSee('Yogurt berry oat cup');
    }

    public function test_registration_stores_phone_and_area(): void
    {
        $this->seed(PlatformSeeder::class);
        $location = Location::query()->where('slug', 'maitama')->firstOrFail();

        $this->post('/register', [
            'name' => 'Ada Musa',
            'email' => 'ada@example.test',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'phone' => '08031234567',
            'location_id' => $location->id,
        ])->assertRedirect(route('home'));

        $user = User::query()->where('email', 'ada@example.test')->firstOrFail();
        $this->assertSame('08031234567', $user->phone);
        $this->assertSame($location->id, $user->location_id);
        $this->assertNull($user->allergens_prompted_at);

        $this->actingAs($user)->get(route('home'))
            ->assertOk()
            ->assertSee('Any allergens to avoid?')
            ->assertSee(route('account.allergens'), false);
        $this->actingAs($user)->get('/onboarding')->assertNotFound();
    }

    public function test_allergen_prompt_saves_a_no_and_a_yes(): void
    {
        $this->seed(PlatformSeeder::class);
        $this->get(route('home'))->assertOk()->assertDontSee('Any allergens to avoid?');
        $tomi = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();
        $this->actingAs($tomi)->get(route('home'))->assertDontSee('Any allergens to avoid?');

        $user = User::factory()->create(['allergens_prompted_at' => null, 'onboarded_at' => null]);
        $peanuts = Allergen::query()->where('name', 'Peanuts')->firstOrFail();

        $this->actingAs($user)->post(route('account.allergens.skip'))
            ->assertRedirect(route('home'));
        $user->refresh();
        $this->assertNotNull($user->allergens_prompted_at);
        $this->actingAs($user)->get(route('home'))->assertDontSee('Any allergens to avoid?');

        $again = User::factory()->create(['allergens_prompted_at' => null, 'onboarded_at' => null]);
        $this->actingAs($again)->get(route('account.allergens'))
            ->assertOk()
            ->assertSee('Allergens to avoid')
            ->assertSee('Peanuts')
            ->assertDontSee('name="phone"', false);
        $this->actingAs($again)->post(route('account.allergens.save'), [
            'allergens' => [$peanuts->id],
        ])->assertRedirect(route('home'));
        $this->assertTrue($again->fresh()->allergies->contains($peanuts));
        $this->actingAs($again)->get(route('home'))->assertDontSee('Any allergens to avoid?');
    }

    public function test_menu_suggests_plates_as_the_query_is_typed(): void
    {
        $this->seed(PlatformSeeder::class);

        $this->get('/menu/suggest?q=chicken&goal=cut')
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Citrus herb chicken, jollof quinoa',
                'detail' => 'Lunch',
            ]);

        $this->get('/menu/suggest?q=zzzz')->assertOk()->assertExactJson([]);
        $this->get('/menu')->assertOk()->assertSee('data-lookup', false);
        $this->get('/menu/citrus-herb-chicken-jollof-quinoa?goal=cut')
            ->assertOk()
            ->assertSee('In this plate')
            ->assertSee('Chicken breast')
            ->assertSee('136 g');
        $this->get('/blog/suggest?q=stew')->assertOk()->assertJsonFragment(['name' => 'Why the same stew can be three different meals']);
        $this->get('/faqs/suggest?q=pause')->assertOk()->assertJsonFragment(['detail' => 'Subscriptions']);
        $this->get('/packs/suggest?q=office')->assertOk()->assertJsonFragment(['name' => 'Office Lunch Set']);

        $admin = User::query()->where('email', 'admin@somethinglight.test')->firstOrFail();
        $this->actingAs($admin)->get('/admin/suggest/meals?q=chicken')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Citrus herb chicken, jollof quinoa']);
        $this->actingAs($admin)->get('/admin/suggest/unknown?q=chicken')->assertNotFound();
    }

    public function test_menu_size_buttons_color_the_page(): void
    {
        $this->seed(PlatformSeeder::class);

        $this->get(route('menu.index', ['goal' => 'cut']))
            ->assertOk()
            ->assertSee('tone-cut', false)
            ->assertSee('goal-cut', false)
            ->assertSee('Just Right')
            ->assertDontSee('Something Just Right')
            ->assertDontSee('Breads & bakes');

        $this->get(route('menu.index', ['goal' => 'maintain']))
            ->assertOk()
            ->assertSee('tone-maintain', false);

        $this->get(route('menu.show', ['meal' => 'citrus-herb-chicken-jollof-quinoa', 'goal' => 'maintain']))
            ->assertOk()
            ->assertSee('tone-maintain', false)
            ->assertSee('goal-maintain', false);
    }

    public function test_menu_calorie_count_keeps_plates_at_or_under_it(): void
    {
        $this->seed(PlatformSeeder::class);

        $this->get(route('menu.index', ['goal' => 'cut', 'kcal' => 400]))
            ->assertOk()
            ->assertSee('value="400" checked', false)
            ->assertSeeInOrder([
                'Coconut chia breakfast jar',
                'Millet porridge with fruit',
                'Grilled prawn cucumber plate',
            ])
            ->assertDontSee('Bean cake stack with avocado')
            ->assertDontSee('Citrus herb chicken, jollof quinoa');
    }

    public function test_empty_cart_shows_a_basket_and_a_way_to_the_menu(): void
    {
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Nothing in the cart yet')
            ->assertSee('See the menu')
            ->assertSee('images/empty-cart.jpg', false);
    }

    public function test_orders_page_shows_an_empty_plate_when_there_are_none(): void
    {
        $this->seed(PlatformSeeder::class);
        $customer = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();

        $this->actingAs($customer)->get(route('account.orders'))
            ->assertOk()
            ->assertSee('Nothing on the table yet')
            ->assertSee('See the menu')
            ->assertSee('images/empty-orders.jpg', false);
    }

    public function test_customer_cannot_open_the_office(): void
    {
        $this->seed(PlatformSeeder::class);
        $customer = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }

    public function test_paid_tray_order_draws_recipe_stock_and_cancel_puts_it_back(): void
    {
        $this->seed(PlatformSeeder::class);
        $customer = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@somethinglight.test')->firstOrFail();
        $meal = Meal::query()->where('slug', 'garden-egg-tilapia-bowl')->firstOrFail();
        $tilapia = Ingredient::query()->where('name', 'Tilapia')->firstOrFail();
        $before = (float) $tilapia->on_hand;
        $location = Location::query()->where('slug', 'maitama')->firstOrFail();

        $this->actingAs($customer)
            ->post(route('menu.add', $meal), ['goal' => 'maintain', 'same_day' => 0, 'qty' => 2])
            ->assertRedirect();

        $this->actingAs($customer)->post(route('checkout.start'), [
            'source' => 'cart',
            'goal' => 'maintain',
        ])->assertRedirect(route('checkout.show'));

        $this->actingAs($customer)->post(route('checkout.store'), [
            'fulfillment' => 'delivery',
            'location_id' => $location->id,
            'address' => '14 Gana Street',
            'payment_method' => 'card',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertTrue($order->stock_committed);
        $this->assertSame('paid', $order->status);
        $tilapia->refresh();
        $this->assertEqualsWithDelta($before - (180 * 2), (float) $tilapia->on_hand, 0.01);

        $this->actingAs($admin)->post(route('admin.orders.update', $order), [
            'status' => 'cancelled',
        ])->assertRedirect();

        $tilapia->refresh();
        $order->refresh();
        $this->assertFalse($order->stock_committed);
        $this->assertEqualsWithDelta($before, (float) $tilapia->on_hand, 0.01);
    }

    public function test_same_day_is_refused_when_no_portions_are_prepared(): void
    {
        $this->seed(PlatformSeeder::class);
        $customer = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();
        $meal = Meal::query()->where('same_day_enabled', true)->firstOrFail();
        $meal->update(['prepared_qty' => 0]);

        $this->actingAs($customer)
            ->from(route('menu.show', $meal))
            ->post(route('menu.add', $meal), ['goal' => 'cut', 'same_day' => 1])
            ->assertRedirect(route('menu.show', $meal))
            ->assertSessionHasErrors('stock');
    }

    public function test_plan_checkout_does_not_draw_ingredients(): void
    {
        $this->seed(PlatformSeeder::class);
        $customer = User::query()->where('email', 'tomi@somethinglight.test')->firstOrFail();
        $plan = Plan::query()->where('slug', 'midday-plate')->where('schedule_scope', 'weekday')->firstOrFail();
        $location = Location::query()->where('slug', 'maitama')->firstOrFail();
        $stock = Ingredient::query()->sum('on_hand');

        $this->actingAs($customer)->post(route('checkout.start'), [
            'source' => 'plan',
            'plan_id' => $plan->id,
            'goal' => 'cut',
            'duration' => 'week',
        ]);

        $this->actingAs($customer)->post(route('checkout.store'), [
            'fulfillment' => 'pickup',
            'payment_method' => 'delivery',
        ])->assertRedirect();

        $order = Order::query()->latest('id')->firstOrFail();
        $this->assertSame('plan', $order->source);
        $this->assertSame('pending', $order->status);
        $this->assertFalse($order->stock_committed);
        $this->assertEquals($stock, Ingredient::query()->sum('on_hand'));
        $this->assertNotNull($customer->fresh()->activeSubscription());
    }
}
