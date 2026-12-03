<?php

namespace Tests\Feature;

use App\Models\Hotspot;
use App\Models\Property;
use App\Models\Scene;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TourApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $user = User::factory()->create();
        Sanctum::actingAs($user);
    }

    public function test_can_list_properties(): void
    {
        $property = Property::create([
            'title' => 'مكتب فاخر للإيجار',
            'slug' => 'luxury-office',
            'location' => 'الرياض',
            'area' => 200,
            'price' => 100000,
            'whatsapp_number' => '966500000000',
        ]);

        $response = $this->getJson('/api/properties');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ])
            ->assertJsonFragment([
                'title' => 'مكتب فاخر للإيجار',
                'slug' => 'luxury-office',
            ]);
    }

    public function test_can_fetch_single_property_with_eager_loaded_scenes_and_hotspots(): void
    {
        $property = Property::create([
            'title' => 'مكتب فاخر للإيجار',
            'slug' => 'luxury-office',
            'location' => 'الرياض',
            'area' => 200,
            'price' => 100000,
            'whatsapp_number' => '966500000000',
        ]);

        $scene1 = Scene::create([
            'property_id' => $property->id,
            'name' => 'صالة الاستقبال',
            'image_path' => 'https://example.com/scene1.jpg',
            'is_initial' => true,
        ]);

        $scene2 = Scene::create([
            'property_id' => $property->id,
            'name' => 'مكتب المدير',
            'image_path' => 'https://example.com/scene2.jpg',
            'is_initial' => false,
        ]);

        $hotspot = Hotspot::create([
            'source_scene_id' => $scene1->id,
            'target_scene_id' => $scene2->id,
            'pitch' => -2.5,
            'yaw' => 110.0,
            'title' => 'الانتقال إلى مكتب المدير',
        ]);

        $response = $this->getJson('/api/properties/luxury-office');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'id' => $property->id,
                    'title' => 'مكتب فاخر للإيجار',
                    'slug' => 'luxury-office',
                    'scenes' => [
                        [
                            'id' => $scene1->id,
                            'name' => 'صالة الاستقبال',
                            'is_initial' => true,
                            'hotspots' => [
                                [
                                    'id' => $hotspot->id,
                                    'source_scene_id' => $scene1->id,
                                    'target_scene_id' => $scene2->id,
                                    'title' => 'الانتقال إلى مكتب المدير',
                                    'target_scene' => [
                                        'id' => $scene2->id,
                                        'name' => 'مكتب المدير',
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ]);
    }

    public function test_can_create_property(): void
    {
        $payload = [
            'title' => 'فيلا مودرن في الملقا',
            'location' => 'حي الملقا، الرياض',
            'area' => 350.5,
            'price' => 2500000,
            'whatsapp_number' => '966512345678',
        ];

        $response = $this->postJson('/api/properties', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'title' => 'فيلا مودرن في الملقا',
                    'location' => 'حي الملقا، الرياض',
                ],
            ]);

        $this->assertDatabaseHas('properties', [
            'title' => 'فيلا مودرن في الملقا',
        ]);
    }

    public function test_can_create_scene_with_url_or_upload(): void
    {
        Storage::fake('public');

        $property = Property::create([
            'title' => 'مكتب تجاري',
            'slug' => 'commercial-office',
            'location' => 'الرياض',
            'area' => 150,
            'price' => 80000,
            'whatsapp_number' => '966500000000',
        ]);

        // Test with image_path URL
        $response1 = $this->postJson('/api/scenes', [
            'property_id' => $property->id,
            'name' => 'الغرفة الرئيسية',
            'image_path' => 'https://example.com/pano.jpg',
            'is_initial' => true,
        ]);

        $response1->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'name' => 'الغرفة الرئيسية',
                    'is_initial' => true,
                ],
            ]);

        // Test with uploaded file
        $file = UploadedFile::fake()->image('scene2.jpg', 2000, 1000);
        $response2 = $this->postJson('/api/scenes', [
            'property_id' => $property->id,
            'name' => 'غرفة الاجتماعات',
            'image' => $file,
            'is_initial' => false,
        ]);

        $response2->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'name' => 'غرفة الاجتماعات',
                    'is_initial' => false,
                ],
            ]);
    }

    public function test_can_create_and_delete_hotspot(): void
    {
        $property = Property::create([
            'title' => 'شقة فاخرة',
            'slug' => 'luxury-apartment',
            'location' => 'جدة',
            'area' => 180,
            'price' => 750000,
            'whatsapp_number' => '966500000000',
        ]);

        $sceneA = Scene::create([
            'property_id' => $property->id,
            'name' => 'الصالة',
            'image_path' => 'https://example.com/sceneA.jpg',
            'is_initial' => true,
        ]);

        $sceneB = Scene::create([
            'property_id' => $property->id,
            'name' => 'المطبخ',
            'image_path' => 'https://example.com/sceneB.jpg',
            'is_initial' => false,
        ]);

        // Create hotspot
        $response = $this->postJson('/api/hotspots', [
            'source_scene_id' => $sceneA->id,
            'target_scene_id' => $sceneB->id,
            'pitch' => 10.5,
            'yaw' => -45.2,
            'title' => 'الانتقال إلى المطبخ',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'source_scene_id' => $sceneA->id,
                    'target_scene_id' => $sceneB->id,
                    'pitch' => 10.5,
                    'yaw' => -45.2,
                ],
            ]);

        $hotspotId = $response->json('data.id');

        // Delete hotspot
        $deleteResponse = $this->deleteJson("/api/hotspots/{$hotspotId}");
        $deleteResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseMissing('hotspots', [
            'id' => $hotspotId,
        ]);
    }

    public function test_can_delete_property(): void
    {
        $property = Property::create([
            'title' => 'عقار للحذف',
            'slug' => 'property-to-delete',
            'location' => 'الرياض',
            'area' => 100,
            'price' => 50000,
            'whatsapp_number' => '966500000000',
        ]);

        $scene = Scene::create([
            'property_id' => $property->id,
            'name' => 'مشهد',
            'image_path' => 'https://example.com/scene.jpg',
        ]);

        $response = $this->deleteJson("/api/properties/{$property->id}");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        $this->assertDatabaseMissing('scenes', ['id' => $scene->id]);
    }

    public function test_can_share_tour_opengraph_view(): void
    {
        $property = Property::create([
            'title' => 'مكتب فاخر للمشاركة',
            'slug' => 'luxury-share-office',
            'location' => 'حي العليا، الرياض',
            'area' => 300,
            'price' => 150000,
            'whatsapp_number' => '966501112233',
        ]);

        Scene::create([
            'property_id' => $property->id,
            'name' => 'الاستقبال',
            'image_path' => 'https://example.com/reception.webp',
            'thumbnail_path' => 'https://example.com/thumb_reception.webp',
            'is_initial' => true,
        ]);

        $response = $this->get('/share/tour/luxury-share-office');

        $response->assertStatus(200)
            ->assertSee('og:title', false)
            ->assertSee('مكتب فاخر للمشاركة', false)
            ->assertSee('og:image', false)
            ->assertSee('https://example.com/thumb_reception.webp', false);
    }

    public function test_auto_fits_non_equirectangular_image_to_2_to_1(): void
    {
        $property = Property::create([
            'title' => 'مكتب لاختبار الأبعاد',
            'slug' => 'test-aspect-ratio',
            'location' => 'الرياض',
            'area' => 100,
            'price' => 50000,
            'whatsapp_number' => '966500000000',
        ]);

        // Create a square image (aspect ratio 1:1 instead of 2:1)
        $squareFile = UploadedFile::fake()->image('square.jpg', 500, 500);

        $response = $this->postJson('/api/scenes', [
            'property_id' => $property->id,
            'name' => 'صورة مربعة غير صالحة',
            'image' => $squareFile,
        ]);

        // The controller crops/resizes any upload to the 2:1 equirectangular
        // ratio instead of rejecting it, so a square image is accepted.
        $response->assertStatus(201);

        $scene = Scene::where('property_id', $property->id)->firstOrFail();
        [$width, $height] = getimagesize(public_path('uploads/scenes/' . basename($scene->image_path)));
        $this->assertSame(2.0, round($width / $height, 2));
    }
}
