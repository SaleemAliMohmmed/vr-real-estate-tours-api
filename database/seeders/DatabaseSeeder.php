<?php

namespace Database\Seeders;

use App\Models\Hotspot;
use App\Models\Property;
use App\Models\Scene;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 0. Create the admin user
        $this->call(AdminSeeder::class);

        // 1. Create the primary sample property
        $property = Property::create([
            'title' => 'مكتب فاخر للإيجار - حي العليا',
            'slug' => 'luxury-office-olaya',
            'location' => 'حي العليا، الرياض',
            'area' => 250.00,
            'price' => 120000.00,
            'whatsapp_number' => '966501234567',
        ]);

        // 2. Create the 2 scenes for this property
        $receptionScene = Scene::create([
            'property_id' => $property->id,
            'name' => 'صالة الاستقبال',
            'image_path' => 'https://pannellum.org/images/alma.jpg',
            'is_initial' => true,
        ]);

        $managerOfficeScene = Scene::create([
            'property_id' => $property->id,
            'name' => 'مكتب المدير',
            'image_path' => 'https://pannellum.org/images/jfk.jpg',
            'is_initial' => false,
        ]);

        // 3. Create bidirectional hotspots connecting the two scenes
        // Hotspot 1: Reception -> Manager Office
        Hotspot::create([
            'source_scene_id' => $receptionScene->id,
            'target_scene_id' => $managerOfficeScene->id,
            'pitch' => -2.5,
            'yaw' => 110.0,
            'title' => 'الانتقال إلى مكتب المدير',
        ]);

        // Hotspot 2: Manager Office -> Reception
        Hotspot::create([
            'source_scene_id' => $managerOfficeScene->id,
            'target_scene_id' => $receptionScene->id,
            'pitch' => 0.0,
            'yaw' => -85.0,
            'title' => 'العودة إلى صالة الاستقبال',
        ]);

        // Create an additional property to demonstrate multi-property capability
        $villa = Property::create([
            'title' => 'فيلا مودرن للبيع - حي النرجس',
            'slug' => 'modern-villa-narjis',
            'location' => 'حي النرجس، الرياض',
            'area' => 450.00,
            'price' => 3850000.00,
            'whatsapp_number' => '966559876543',
        ]);

        $villaLiving = Scene::create([
            'property_id' => $villa->id,
            'name' => 'مجلس الضيوف الرئيسي',
            'image_path' => 'https://pannellum.org/images/bma-0.jpg',
            'is_initial' => true,
        ]);

        $villaGarden = Scene::create([
            'property_id' => $villa->id,
            'name' => 'الحديقة والمسار الخارجي',
            'image_path' => 'https://pannellum.org/images/bma-1.jpg',
            'is_initial' => false,
        ]);

        Hotspot::create([
            'source_scene_id' => $villaLiving->id,
            'target_scene_id' => $villaGarden->id,
            'pitch' => -5.0,
            'yaw' => 140.0,
            'title' => 'الخروج إلى الحديقة والمسار الخارجي',
        ]);

        Hotspot::create([
            'source_scene_id' => $villaGarden->id,
            'target_scene_id' => $villaLiving->id,
            'pitch' => 2.0,
            'yaw' => -40.0,
            'title' => 'الدخول إلى مجلس الضيوف',
        ]);
    }
}
