<?php

use App\Database\Seeds\CatalogSeeder;
use App\Models\Catalog;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class CatalogTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $seed = CatalogSeeder::class;

    public function testCatalogAndFilters(): void
    {
        $this->get('/')->assertSee('Anak Kos Seminggu');
        $this->get('api/kategori')->assertJSONFragment(['data'=>[['slug'=>'mahasiswa']]]);
        $this->get('api/paket/1')->assertJSONFragment(['data'=>['items'=>[['name'=>'Beras', 'quantity'=>2]]]]);
        $this->get('api/paket/999')->assertStatus(404);
        $found = json_decode($this->get('api/paket?q=anak')->getJSON(), true)['data'];
        $this->assertSame(1, $found[0]['id']);
        $this->assertSame(1, $found[0]['category_id']);
        $result = $this->get('api/paket?kategori=mahasiswa');
        $this->assertCount(3, json_decode($result->getJSON(), true)['data']);
    }

    public function testCatalogPhotosAndFilteredViews(): void
    {
        $home = $this->get('/');
        $this->assertStringContainsString('assets/photos/kos-lebar.webp', $home->getBody());
        $this->assertStringContainsString('assets/photos/kos.webp', $home->getBody());
        $this->assertStringContainsString('assets/photos/kos-lebar.webp', $this->get('paket/1')->getBody());
        $this->get('/?simpan=1')->assertDontSee('Paket pilihan');
        $this->get('/?q=kopi')->assertDontSee('Paket pilihan');
        $this->get('/?kategori=donasi')->assertDontSee('Anak Kos Seminggu');
    }

    public function testStoreOfflineStillReturnsPackage(): void
    {
        $old = getenv('TOKO_TOKEN');
        putenv('TOKO_TOKEN=');
        try {
            $result = $this->get('api/paket/1/estimasi');
            $result->assertStatus(503);
            $result->assertJSONFragment(['data'=>['name'=>'Anak Kos Seminggu']]);
            $this->get('api/paket/1')->assertStatus(200);
        } finally {
            putenv($old === false ? 'TOKO_TOKEN' : 'TOKO_TOKEN=' . $old);
        }
    }

    private function submit(string $path, array $values = [])
    {
        $_COOKIE['paket_csrf'] = csrf_hash();
        return $this->post($path, [csrf_token() => csrf_hash()] + $values);
    }

    public function testAdminAndCascade(): void
    {
        $catalog = new Catalog();
        $this->submit('admin/hapus/1')->assertRedirect();
        $this->assertNotNull($catalog->find(1));
        $old = getenv('ADMIN_PASSWORD_HASH');
        $hash = password_hash('test-only', PASSWORD_DEFAULT);
        putenv('ADMIN_PASSWORD_HASH=' . $hash);
        $auth = ['admin'=>hash('sha256', $hash)];
        try {
            $this->submit('admin/login', ['password'=>'test-only'])->assertSessionHas('admin', $auth['admin']);
            $data = ['id'=>'', 'name'=>'Uji', 'description'=>'Demo', 'category_id'=>'1', 'items'=>"Beras | 1\nberas | 1"];
            $this->withSession($auth)->submit('admin/simpan', $data)->assertRedirect();
            $this->assertCount(12, $catalog->packages());
            $data['items'] = "Beras | 2\nMinyak Goreng | 3";
            $this->withSession($auth)->submit('admin/simpan', $data)->assertRedirect();
            $this->assertCount(13, $catalog->packages());
            $id = $catalog->packages(query: 'Uji')[0]['id'];
            $data['id'] = (string) $id;
            $data['items'] = 'Garam Dapur | 5';
            $this->withSession($auth)->submit('admin/simpan', $data)->assertRedirect();
            $this->assertSame([['name'=>'Garam Dapur','quantity'=>5]], $catalog->find($id)['items']);
            $this->withSession($auth)->submit('admin/hapus/' . $id)->assertRedirect();
            $this->assertNull($catalog->find($id));
            $this->dontSeeInDatabase('package_items', ['package_id'=>$id]);
        } finally {
            putenv($old === false ? 'ADMIN_PASSWORD_HASH' : 'ADMIN_PASSWORD_HASH=' . $old);
        }
    }
}
