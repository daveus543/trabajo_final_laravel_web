<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Perfume;
use App\Models\Brand;
use App\Models\OlfactoryCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class PerfumeApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function la_api_no_permite_el_acceso_a_usuarios_anonimos()
    {
        $response = $this->getJson('/api/perfumes');
        $response->assertStatus(401);
    }

    #[Test]
    public function la_api_retorna_el_listado_de_perfumes_correctamente_cuando_esta_autenticado()
    {
        $user = User::factory()->create();
        
        $brand = Brand::create(['name' => 'Dior']);
        $category = OlfactoryCategory::create(['name' => 'Amaderado']);

        Perfume::create([
            'name' => 'Sauvage',
            'description' => 'Fragancia fresca y especiada.',
            'image' => 'images/perfumes/sauvage.jpg',
            'brand_id' => $brand->id,
            'olfactory_category_id' => $category->id
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/perfumes');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['nombre', 'descripcion', 'marca', 'familia olfativa', 'duracion', 'proyeccion']
                 ]);
    }

    #[Test]
    public function la_api_puede_filtrar_perfumes_mediante_el_parametro_search()
    {
        $user = User::factory()->create();
        
        $brand = Brand::create(['name' => 'Generica']);
        $category = OlfactoryCategory::create(['name' => 'Aromatica']);

        Perfume::create([
            'name' => 'Sauvage',
            'description' => 'Fragancia de prueba uno',
            'image' => 'default.jpg',
            'brand_id' => $brand->id,
            'olfactory_category_id' => $category->id
        ]);

        Perfume::create([
            'name' => 'Eros',
            'description' => 'Fragancia de prueba dos',
            'image' => 'default.jpg',
            'brand_id' => $brand->id,
            'olfactory_category_id' => $category->id
        ]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/perfumes?search=Sauvage');

        $response->assertStatus(200)
                 ->assertJsonCount(1)
                 ->assertJsonFragment(['nombre' => 'Sauvage']);
    }

    #[Test]
    public function la_api_permite_login_y_obtener_token()
    {
        $user = User::factory()->create(['password' => bcrypt('password123')]);

        $response = $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token']);
    }
}